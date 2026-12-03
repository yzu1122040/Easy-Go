# Easy Go｜無障礙地圖平台

Easy Go 是團隊開發的 Web 地圖原型，讓使用者搜尋地點、查看無障礙設施資訊並分享使用經驗。全站包含首頁、地圖搜尋、設施體驗表單與關於我們四個頁面。首頁「如何使用」尚未完成。

![Easy Go 整體網站架構圖](easy-go-site-architecture.png)

圖中的「搜尋 API」指 PHP 搜尋紀錄 API，負責儲存、讀取與刪除關鍵字。店名或地址查詢由地圖頁另外處理。

## 頁面功能

| 頁面 | 功能 |
| --- | --- |
| 首頁（`index.php`） | 提供地圖入口與留言牆。「如何使用」頁尚未完成。 |
| 地圖搜尋（`map.php`） | 可搜尋店名或地址、查看搜尋歷史、定位目前位置、篩選設施類別，並點開標記查看地點資訊。 |
| 設施體驗表單（`report.php`） | 可填寫地址與設施體驗、選擇設施類型，並附上圖片或影片。 |
| 關於我們（`aboutus.html`） | 介紹 Easy Go 專案與團隊。 |

<details>
<summary>地圖頁展示：地點資訊與設施回饋</summary>

查看地點的設施狀態 · 查看更新後的設施狀態與評論

</details>

<details>
<summary>地圖頁操作：查看設施資訊與回饋</summary>

![開啟地點資訊視窗](demo-popup-facilities.png)

![回饋後的設施狀態與評論](demo-popup-updated.png)

</details>

## 核心功能資料流

![Easy Go 系統架構](easy-go-technical-architecture.svg)
## 負責部分

我負責首頁與留言牆、地點搜尋與搜尋紀錄，以及 GeoJSON 點位顯示、設施圖示與分類篩選。

### 留言牆

讓使用者在首頁直接查看及新增留言。我在 `index.php` 開發留言側欄，用 Fetch 向 `message.php` 取得 JSON 清單。送出時，前端先檢查是否有輸入內容，再把留言文字和匿名名稱以 POST 傳給 PHP，由後端寫入 SQLite 的 `reports.db`。收到成功回應後，首頁會清空輸入框並重新讀取清單，讓使用者看到剛送出的留言。

**操作畫面**　輸入留言 → 「你好嗎」出現在清單頂端

<details>
<summary>刪除留言前後</summary>

點選該筆留言的刪除按鈕 → 更新後清單移除該筆留言

</details>

**新增留言前後**

| 輸入「你好嗎」 | 送出後顯示於清單頂端 |
| --- | --- |
| ![輸入留言](demo-message-input.png) | ![新增後的留言清單](demo-message-added.png) |

<details>
<summary>刪除留言前後</summary>

| 點選該筆留言的刪除按鈕 | 更新後移除該筆留言 |
| --- | --- |
| ![刪除前](demo-message-before-delete.png) | ![刪除後](demo-message-deleted.png) |

</details>

### 地點搜尋

讓使用者用店名或地址找到地點。我在 `map.php` 先用關鍵字比對已載入的 GeoJSON 點位名稱和地址。找到點位時，地圖會移到該位置並開啟地點資訊。若本地資料沒有匹配結果，就呼叫 Mapbox Geocoding API 查詢座標，再以 Google Maps Geocoding API 作為備援。

**操作畫面**　搜尋「相遇」後，地圖顯示地點資訊。

![搜尋「相遇」並顯示地點資訊](demo-map-search.png)

### 搜尋紀錄

讓使用者回到搜尋欄時可以直接重搜常用關鍵字。`map.php` 以 JSON 把關鍵字送給 `save_search.php`，存到 SQLite 的 `db.db`。點進搜尋欄時，`get_search.php` 會回傳最多 8 個不重複的字詞。選取一筆會重新搜尋，也可以透過 `delete_search.php` 移除該字詞。

**操作畫面**　搜尋欄下方顯示先前查過的「原燒」。

![搜尋欄下方顯示先前查過的「原燒」](demo-map-history.png)

### GeoJSON 資料來源

使用 Overpass Turbo 查詢 OpenStreetMap 點位並匯出 GeoJSON。專案載入的 `data/taipei-taoyuan-points.geojson` 有 20,152 筆原始點位，有城市標籤的資料主要位於新北與桃園。

### 設施圖示與篩選

`map.php` 依 GeoJSON 的 `amenity`、`shop` 等屬性區分餐飲、藥局與商店，顯示我另外找來並加入專案的 PNG 圖示。點擊分類按鈕時，Mapbox 按分類切換對應的圖示與底色。

**操作畫面**　右側餐飲類別關閉後，地圖更新顯示的標記。

![關閉餐飲類別後更新地圖標記](demo-map-filter.png)

### 目前位置定位

地圖頁透過瀏覽器的 Geolocation API 取得目前位置。使用者按下定位按鈕並允許存取位置後，`map.php` 呼叫 `navigator.geolocation.getCurrentPosition()`，取得經緯度，再用 Mapbox 移動地圖並顯示定位標記。地址搜尋使用 Mapbox 或 Google Maps 的地理編碼服務，兩種功能接收的資料不同。
**操作畫面**　地圖移至目前位置並顯示藍色標記。

![地圖移至目前位置並顯示藍色標記](demo-map-location.png)

## 資料庫與 API

- 留言牆 → `index.php` → `message.php` → SQLite `reports.db`
- 搜尋紀錄 → `map.php` → `save_search.php`／`get_search.php`／`delete_search.php` → SQLite `db.db`
- 地點搜尋 → 先查本地 GeoJSON → 查不到則查 Mapbox → 無結果再查 Google Maps

## 使用技術

HTML、CSS、JavaScript、Fetch API、PHP、SQLite、GeoJSON、Mapbox GL JS、Mapbox 與 Google Maps Geocoding API，以及瀏覽器 Geolocation API。










