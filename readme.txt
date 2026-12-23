=== WPW Holiday Snow ===
Contributors: wpwdesign
Tags: snow, holiday snow, christmas, winter, jetpack
Requires at least: 5.3
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

輕量級 WordPress 節慶飄雪外掛，復刻經典 Jetpack Holiday Snow 體驗，採用純 HTML5 Canvas 渲染與跨螢幕更新率一致的柔和飄落速度。

== Description ==

WPW Holiday Snow 由 WPW Design（WPW 網頁設計工作室）開發並免費開源釋出，提供與經典 Jetpack Holiday Snow 相同的使用體驗：

* 於「設定 → 一般」提供單一勾選開關
* 每年 12 月 1 日至隔年 1 月 4 日依站台時區自動顯示飄雪
* 零 jQuery 依賴，純 HTML5 Canvas 輕量渲染
* 採用 Delta-Time 正規化，60Hz / 120Hz / 144Hz 螢幕皆維持柔和緩慢速度
* 支援滑鼠微風跟隨、`prefers-reduced-motion` 與分頁切換自動暫停
* 內建前端日期二次防護，與頁面快取（如 LiteSpeed Cache）和平共存

== Installation ==

1. 上傳 `wpw-holiday-snow` 資料夾至 `/wp-content/plugins/` 目錄，或透過後台「外掛 → 安裝外掛 → 上傳外掛」安裝 ZIP 檔。
2. 於 WordPress 後台啟用外掛。
3. 前往「設定 → 一般」，勾選「飄雪特效 (Holiday Snow)」並儲存即可。

== Changelog ==

= 1.0.1 =
* 調慢預設飄雪速度並加入 Delta-Time 正規化，確保高更新率螢幕速度一致。
* 新增 `speedScale` 設定參數至 `wpw_holiday_snow_config` Filter。

= 1.0.0 =
* 首次發布。
