(function () {
	'use strict';

	var cfg = window.wpwHolidaySnowConfig;
	if (!cfg || typeof window === 'undefined' || typeof document === 'undefined') {
		return;
	}

	// 尊重系統「減少動態效果」偏好設定
	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		return;
	}

	// 前端日期二次檢查，避免頁面快取過期後於非節慶日仍持續飄雪
	if (!cfg.forceSeason) {
		var now = new Date();
		var md = (now.getMonth() + 1) * 100 + now.getDate();
		if (md < cfg.startMd && md > cfg.endMd) {
			return;
		}
	}

	function initSnow() {
		if (!document.body || document.getElementById('wpw-holiday-snow-canvas')) {
			return;
		}

		var canvas = document.createElement('canvas');
		canvas.id = 'wpw-holiday-snow-canvas';
		canvas.setAttribute('aria-hidden', 'true');
		canvas.style.position = 'fixed';
		canvas.style.top = '0';
		canvas.style.left = '0';
		canvas.style.width = '100%';
		canvas.style.height = '100%';
		canvas.style.pointerEvents = 'none';
		canvas.style.zIndex = String(cfg.zIndex || 9999);
		document.body.appendChild(canvas);

		var ctx = canvas.getContext('2d');
		if (!ctx) {
			canvas.remove();
			return;
		}

		var width = 0;
		var height = 0;
		var flakes = [];
		var rafId = null;
		var lastTime = 0;
		var targetWind = 0;
		var currentWind = 0;
		var speedScale = typeof cfg.speedScale === 'number' && cfg.speedScale > 0 ? cfg.speedScale : 1;
		var coreColor = cfg.coreColor || '255, 255, 255';
		var haloColor = cfg.haloColor || '153, 204, 255';

		function createFlake(randomY) {
			var size = 1.6 + Math.random() * 2.6;
			return {
				x: Math.random() * (width || window.innerWidth || 1200),
				y: randomY ? Math.random() * (height || window.innerHeight || 800) : -12 - Math.random() * 24,
				r: size,
				speedY: (0.28 + (size / 4.2) * 0.38 + Math.random() * 0.16) * speedScale,
				drift: ((Math.random() - 0.5) * 0.16) * speedScale,
				swayAmp: 0.14 + Math.random() * 0.22,
				swaySpeed: (0.006 + Math.random() * 0.008) * speedScale,
				phase: Math.random() * Math.PI * 2,
				alpha: 0.55 + Math.random() * 0.4
			};
		}

		function resize() {
			var dpr = Math.min(window.devicePixelRatio || 1, 2);
			width = window.innerWidth || document.documentElement.clientWidth || 1200;
			height = window.innerHeight || document.documentElement.clientHeight || 800;
			canvas.width = Math.floor(width * dpr);
			canvas.height = Math.floor(height * dpr);
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

			var targetCount = width < 768 ? (cfg.mobileCount || 35) : (cfg.desktopCount || 75);
			if (flakes.length === 0) {
				for (var i = 0; i < targetCount; i++) {
					flakes.push(createFlake(true));
				}
			} else if (flakes.length > targetCount) {
				flakes.length = targetCount;
			} else {
				while (flakes.length < targetCount) {
					flakes.push(createFlake(true));
				}
			}
		}

		function tick(timestamp) {
			var dt = 1;
			if (lastTime > 0 && timestamp > lastTime) {
				dt = Math.min((timestamp - lastTime) / 16.6667, 2.5);
			}
			lastTime = timestamp || 0;

			ctx.clearRect(0, 0, width, height);
			currentWind += (targetWind - currentWind) * Math.min(0.04 * dt, 1);

			for (var i = 0; i < flakes.length; i++) {
				var f = flakes[i];
				f.phase += f.swaySpeed * dt;
				f.y += f.speedY * dt;
				f.x += (Math.sin(f.phase) * f.swayAmp + f.drift + currentWind * (f.r / 3)) * dt;

				if (f.y > height + 12) {
					flakes[i] = createFlake(false);
					continue;
				}
				if (f.x > width + 12) {
					f.x = -12;
				} else if (f.x < -12) {
					f.x = width + 12;
				}

				// 淡冰藍柔光外圈（白底可清晰辨識）+ 純白雪點核心（深色背景對比佳）
				ctx.beginPath();
				ctx.arc(f.x, f.y, f.r + 0.9, 0, Math.PI * 2);
				ctx.fillStyle = 'rgba(' + haloColor + ', ' + (f.alpha * 0.65).toFixed(3) + ')';
				ctx.fill();

				ctx.beginPath();
				ctx.arc(f.x, f.y, f.r * 0.72, 0, Math.PI * 2);
				ctx.fillStyle = 'rgba(' + coreColor + ', ' + f.alpha.toFixed(3) + ')';
				ctx.fill();
			}

			rafId = window.requestAnimationFrame(tick);
		}

		function start() {
			if (rafId === null) {
				lastTime = 0;
				rafId = window.requestAnimationFrame(tick);
			}
		}

		function stop() {
			if (rafId !== null) {
				window.cancelAnimationFrame(rafId);
				rafId = null;
				lastTime = 0;
			}
		}

		if (cfg.followMouse) {
			window.addEventListener(
				'mousemove',
				function (e) {
					if (!width) return;
					var ratio = (e.clientX / width) * 2 - 1;
					targetWind = Math.max(-0.75, Math.min(0.75, ratio * 0.75)) * speedScale;
				},
				{ passive: true }
			);
			window.addEventListener(
				'mouseleave',
				function () {
					targetWind = 0;
				},
				{ passive: true }
			);
		}

		var resizeTimer = null;
		window.addEventListener(
			'resize',
			function () {
				clearTimeout(resizeTimer);
				resizeTimer = setTimeout(resize, 150);
			},
			{ passive: true }
		);

		document.addEventListener('visibilitychange', function () {
			if (document.hidden) {
				stop();
			} else {
				start();
			}
		});

		resize();
		start();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initSnow);
	} else {
		initSnow();
	}
})();
