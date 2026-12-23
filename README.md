# WPW Holiday Snow

> 輕量級 WordPress 節慶飄雪外掛 — 復刻經典 Jetpack Holiday Snow 體驗，由 [WPW Design（WPW 網頁設計工作室）](https://wpw.design/) 免費開源維護。  
> A lightweight, zero-dependency open-source WordPress plugin by **WPW Design** that recreates the classic Jetpack Holiday Snow experience with smooth HTML5 Canvas rendering.

- **授權條款**：GNU General Public License v2.0 or later（`GPL-2.0-or-later`）
- **系統需求**：WordPress 5.3+ / PHP 7.4+
- **目前版本**：`1.0.1`

---

## 特色亮點

* **還原經典 Jetpack Holiday Snow 操作體驗**：於後台 **設定 → 一般** 提供單一勾選開關，每年 **12 月 1 日至隔年 1 月 4 日**（依 WordPress 站台時區）自動飄雪，完整相容原 Jetpack 選項鍵 `jetpack_holiday_snow_enabled`（值為 `letitsnow`）與 Filter。
* **純 HTML5 Canvas 輕量渲染**：零 jQuery 依賴、無外部圖片或字型請求，僅載入約 5 KB 原生腳本，不建立大量 DOM 節點、不拖慢 Core Web Vitals。
* **跨更新率一致的柔和飄落速度**：內建 `requestAnimationFrame` Delta-Time（時間差）正規化，以 60Hz 為基準補償，在 60Hz、120Hz ProMotion 或 144Hz 螢幕上皆保持柔和一致的緩慢飄雪節奏。
* **淺色與深色背景皆清晰**：每片雪花採「淡冰藍柔光外圈＋純白核心」雙層繪製，無論白底或深色頁面皆能自然呈現。
* **快取友善**：儲存設定變更時自動觸發 LiteSpeed Cache 清除全頁快取；前端 JS 亦內建日期二次檢查，避免長效頁面快取過期後於非節慶日仍持續飄雪。
* **互動與無障礙保護**：
  * `pointer-events: none` 與 `aria-hidden="true"`，完全不阻擋頁面點擊或干擾輔助閱讀工具。
  * 支援滑鼠左右移動微風跟隨（`followMouse`）。
  * 自動尊重作業系統 `prefers-reduced-motion: reduce` 設定。
  * 瀏覽器分頁隱藏時自動暫停動畫以節省資源。
  * 自動排除後台、AJAX、RSS Feed 與 AMP 頁面。

---

## 安裝方式

### 方式一：從 GitHub Releases 下載安裝（推薦）

1. 前往本專案右側 **Releases** 頁面下載最新版本的 `wpw-holiday-snow.zip`。
2. 登入 WordPress 後台 → **外掛 → 安裝外掛 → 上傳外掛**，上傳 ZIP 檔並啟用。
3. 前往 **設定 → 一般**，勾選 **「飄雪特效 (Holiday Snow)」** 並儲存變更即可。

### 方式二：透過 GitHub CLI / WP-CLI 安裝

```bash
cd wp-content/plugins
gh repo clone 8866Jason/wpw-holiday-snow
wp plugin activate wpw-holiday-snow
```

---

## 開發者 Filter Hooks

### 1. 自訂飄雪速度、數量與外觀（`wpw_holiday_snow_config`）

```php
add_filter( 'wpw_holiday_snow_config', function ( $config ) {
	$config['desktopCount'] = 75;              // 桌面雪花數量（預設 75）
	$config['mobileCount']  = 35;              // 手機雪花數量（預設 35）
	$config['speedScale']   = 1.0;             // 速度倍率（預設 1.0，越小越慢，例如 0.7）
	$config['followMouse']  = true;            // 滑鼠微風跟隨（預設 true）
	$config['coreColor']    = '255, 255, 255'; // 雪花核心 RGB
	$config['haloColor']    = '153, 204, 255'; // 外圈柔光 RGB
	$config['zIndex']       = 9999;            // Canvas z-index
	$config['forceSeason']  = false;           // 設為 true 可略過前端日期檢查（供非節慶日測試）
	return $config;
} );
```

### 2. 非節慶期間預覽測試（相容 Jetpack Filter）

```php
add_filter( 'jetpack_is_holiday_snow_season', '__return_true' );
add_filter( 'wpw_holiday_snow_config', function ( $config ) {
	$config['forceSeason'] = true;
	return $config;
} );
```

---

## 版本紀錄

### `1.0.1`
* 調慢預設飄雪下落速度、水平漂移與滑鼠微風幅度，呈現更柔和自然的飄雪體驗。
* 加入 `requestAnimationFrame` Delta-Time（時間差）正規化，確保 60Hz / 120Hz / 144Hz 螢幕皆維持相同飄落速度。
* 於 `wpw_holiday_snow_config` 新增 `speedScale` 參數供開發者微調。

### `1.0.0`
* 初始版本：復刻經典 Jetpack Holiday Snow 後台設定與 12/1–1/4 自動排程，採純 HTML5 Canvas 輕量渲染。

---

## 開發維護與授權

* **開發維護**：[WPW Design（WPW 網頁設計工作室）](https://wpw.design/)
* **開源授權**：[GNU General Public License v2.0 or later](./LICENSE)
