<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>地圖</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://api.mapbox.com/mapbox-gl-js/v2.14.1/mapbox-gl.js"></script>
    <link href="https://api.mapbox.com/mapbox-gl-js/v2.14.1/mapbox-gl.css" rel="stylesheet" />
    <title>Main page</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #efefef;
            overflow-x: hidden;
        }

        /* 地圖在最底層鋪滿全螢幕 */
        #map {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
        }

        /* 頂部 header 固定 + 內容可縮放 */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            z-index: 2;
        }

        .search-container {
            background-color: white;
            width: 100%;
            height: 12vh;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            z-index: 3;
            padding: 3vh;
        }

        .search-container-left {
            display: flex;
            align-items: center;
            gap: 18vh;
        }

        .search-container-left img {
            width: 20vw;
            /* 根據螢幕寬度調整大小 */
            max-width: 200px;
            /* 限制最大寬度，避免太大 */
            height: auto;
            object-fit: contain;
        }

        .search-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-input {
            width: 50vw;
            max-width: 400px;
            height: 7vh;
            padding: 8px 12px;
            font-size: 1rem;
            border: none;
            background-color: #d9d9d9;
        }

        .searchBtn {
            height: 7vh;
            width: 7vh;
            background-color: #678d87;
            border: none;
        }

        .searchBtn img {
            height: 5vh;
            width: auto;
        }

        .settingBtn {
            margin-left: 3vh;
            background-color: white;
            border: none;
        }

        .settingBtn img {
            height: 7vh;
            width: auto;
        }


        .slogan {
            color: #678d87;
            margin-right: 15vh;
        }

        .logo-container {
            position: fixed;
            bottom: 0;
            background-color: #7e9c97;
            width: 100%;
            height: 12vh;
            display: flex;
            justify-content: space-around;
            align-items: center;
            z-index: 2;
        }

        .logo-container button {
            position: relative;
            overflow: hidden;
        }

        .logo-container button::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            opacity: 0;
            transition: opacity 0.2s ease;
            pointer-events: none;
        }

        .logo-container button.active::after {
            opacity: 1;
        }

        .logo-container img {
            width: 8%;
            height: auto;

        }

        .searchPageBtn,
        .mapPageBtn,
        .reportPageBtn,
        .introPageBtn {
            background-color: #7e9c97;
            border: none;
        }

        .searchPageBtn img,
        .mapPageBtn img,
        .reportPageBtn img,
        .introPageBtn img {
            width: 30%;
            height: auto;
        }

        .container {
            max-width: 700px;
            max-height: 700px;
            overflow-y: auto;
            padding: 10px;
            box-sizing: border-box;
        }

        .information {
            display: flex;
            align-items: baseline;
            gap: 8vh;
            margin: 3vh;
        }

        .title {
            color: #1a8f76;
            font-size: 25px;
        }

        .addr {
            font-size: 12px;
            color: #898989;
        }

        .buttons {
            gap: 2vh;
            margin: 2vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .buttons button {
            width: 12vh;
            height: 12vh;
            display: flex;
            flex-direction: column;
            /* 垂直排列 */
            justify-content: center;
            align-items: center;
            background-color: #d9d9d9;
            border: none;
            border-radius: 15px;
            padding: 5px;
        }

        .buttons img {
            width: 70%;
            height: auto;
        }

        .buttons .text {
            color: #737373;
            font-size: 12px;
            font-weight: bold;
            margin-top: 1vh;
        }

        .comment-container {
            margin: 2vh;
        }

        .comment {
            color: #000000;
            font-size: 20px;
        }

        ul {
            margin: 2vh;
        }

        .addBtn-container {
            display: flex;
            justify-content: flex-end;
            margin: 2vh;
        }

        .addBtn {
            margin: 2vh;
            background-color: #f77d4f;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
        }

        #filterPanel {
            position: fixed;
            top: 15dvh;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 30px 40px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 10;
            width: 400px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hidden {
            display: none !important;
        }

        .panel-title {
            font-size: 1.5em;
            margin-bottom: 20px;
            color: #336666;
        }

        .filter-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.5px 0;
            width: 100%;
            margin-bottom: 12px;
        }

        .filter-option img {
            width: 65px;
            height: 65px;
            margin-right: 10px;
        }

        .filter-option span {
            flex: 1;
            font-size: 1.2em;
            color: #000;

        }

        .filter-option input[type="checkbox"] {
            width: 24px;
            height: 24px;
            appearance: none;
            border: 2px solid black;
            border-radius: 50%;
            position: relative;
        }

        .filter-option input[type="checkbox"]:checked::before {
            content: '';
            position: absolute;
            top: 4px;
            left: 4px;
            width: 12px;
            height: 12px;
            background: black;
            border-radius: 50%;
        }

        .confirm-btn {
            margin-top: 20px;
            background: #f2f2f2;
            border: none;
            padding: 10px 20px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }


        .confirm-btn:hover {
            background: #d9d9d9;
        }

        .close-btn {
            position: absolute;
            top: 8px;
            right: 12px;
            background: none;
            border: none;
            font-size: 24px;
            color: #999;
            cursor: pointer;
            transition: color 0.2s;
        }

        .close-btn:hover {
            color: #333;
        }

        .floating-filter label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .floating-filter {
            position: fixed;
            right: 1.5vw;
            bottom: 15vh;
            display: flex;
            flex-direction: column;
            gap: 2vh;
            z-index: 5;
            background-color: rgba(255, 255, 255, 0.82);
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 0 6px rgba(0, 0, 0, 0.2);
        }

        .filter-icon {
            width: 45px;
            height: 45px;
            padding: 6px;
            border-radius: 6px;
            background-color: rgba(162, 162, 162, 0.82);
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .filter-icon.active {
            background-color: rgb(80, 137, 102);
        }

        .filter-icon img {
            width: 300%;
            height: auto;
        }

        #searchSuggestions {

            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: white;
            border: 1px solid #ccc;
            border-top: none;
            max-height: 200px;
            overflow-y: auto;
            z-index: 999;
            list-style: none;
            padding: 0;
            margin: 0;
            display: none;
        }
    </style>
</head>

<body>
    <div id="map"></div>
    <header>
        <div class="search-container">
            <div class="search-container-left">
                <a href="./index.php">
                    <img src="./photo/Easy Go(小).png">
                </a>
                <div class="search-box">
                    <input type="text" class="search-input" id="searchInput" placeholder="搜尋地點或地址" />
                    <button class="searchBtn">
                        <img src="./icon/search.png">
                    </button>
                    <button class="settingBtn" onclick="toggleFilterPanel()">
                        <img src="./icon/settingbar.png" alt="設定">
                    </button>
                     <ul id="searchSuggestions"></ul>

                </div>
            </div>
            <h4 class="slogan">無障礙生活，從 Easy go 開始 !</h4>

        </div>


        </div>
    </header>
    <div id="filterPanel" class="hidden">
        <button class="close-btn" onclick="toggleFilterPanel()">✕</button>

        <h3 class="panel-title">設定</h3>
        <div class="filter-option">
            <img src="./icon/slope.png">
            <span>坡道</span>
            <input type="checkbox" name="filter" value="slope">
        </div>
        <div class="filter-option">
            <img src="./icon/door.png">
            <span>自動門</span>
            <input type="checkbox" name="filter" value="door">
        </div>
        <div class="filter-option">
            <img src="./icon/elevator.png">
            <span>電梯</span>
            <input type="checkbox" name="filter" value="elevator">
        </div>
        <div class="filter-option">
            <img src="./icon/handrail.png">
            <span>扶手</span>
            <input type="checkbox" name="filter" value="handrail">
        </div>
        <div class="filter-option">
            <img src="./icon/toilet.png">
            <span>無障礙廁所</span>
            <input type="checkbox" name="filter" value="toilet">
        </div>
        <div class="filter-option">
            <img src="./icon/parking_setting.png">
            <span>無障礙停車位</span>
            <input type="checkbox" name="filter" value="parking">
        </div>
        <button class="confirm-btn" onclick="confirmFilter()">確認</button>
    </div>


    <div class="logo-container">
        <button class="searchPageBtn" onclick="location.href='index.php'">
            <img src="./photo/1.png">
        </button>
        <button class="mapPageBtn">
            <img src="./photo/2.png">
        </button>
        <button class="reportPageBtn" onclick="location.href='report.php'">
            <img src="./photo/3.png">
        </button>
        <button class="introPageBtn" onclick="location.href='aboutus.html'">
            <img src="./photo/4.png">
        </button>
    </div>
    <div class="floating-filter">
        <div class="filter-icon" data-type="restaurant">
            <img src="./icon/restaurant.png" />
        </div>
        <div class="filter-icon" data-type="shop">
            <img src="./icon/shop.png" />
        </div>
        <div class="filter-icon" data-type="pharmacy">
            <img src="./icon/pharmacy.png" />
        </div>
    </div>
    <div class="addBtn-container">
        <button class="addBtn">新增回饋</button>
    </div>
    </div>





    <script>
        document.querySelectorAll('.logo-container button').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.logo-container button').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                setTimeout(() => {
                    btn.classList.remove('active');
                }, 300);
            });
        });

        mapboxgl.accessToken = 'pk.eyJ1IjoiMTEyMjA0MCIsImEiOiJjbWFtZmoyeTgwaW1xMnJxMDN5YnF6eGF5In0.sK3KTVE8nALKDgWbZJ5Alg';

        const map = new mapboxgl.Map({
            container: 'map',
            style: 'mapbox://styles/mapbox/streets-v11',
            center: [121.4, 25.04],
            zoom: 14
        });

        const icons = ['restaurant', 'shop', 'pharmacy'];
        let loadedImages = 0;
        let allFeatures = [];

        map.on('load', () => {
            map.loadImage('icon/default.png', (err, image) => {
                if (!err && image && !map.hasImage('default')) {
                    map.addImage('default', image);
                }
            });

            map.getStyle().layers.forEach((layer) => {
                if (layer.type === 'symbol' && layer.id !== 'real-icons') {
                    map.setLayoutProperty(layer.id, 'visibility', 'none');
                }
            });

            function checkAndLoadData() {
                if (loadedImages === icons.length) {
                    fetch('data/taipei-taoyuan-points.geojson')
                        .then(res => res.json())
                        .then(data => {
                            allFeatures = data.features
                                .map(f => {
                                    const t = f.properties || {};
                                    let icon;


                                    const allowedIcons = ['restaurant', 'shop', 'pharmacy', 'parking'];

                                    if (["restaurant", "fast_food", "cafe", "food_court"].includes(t.amenity)) {
                                        icon = "restaurant";
                                    } else if (t.amenity === "pharmacy" || t.shop === "chemist" || t.shop === "pharmacy") {
                                        icon = "pharmacy";
                                    } else if (t.shop && (!t.amenity || !t.amenity.includes("parking"))) {
                                        icon = "shop";
                                    } else if (t.amenity && t.amenity.includes("parking")) {
                                        return null; // 過濾掉包含 parking 的項目
                                    } else {
                                        icon = "default"; // fallback
                                    }

                                    // 組合地址
                                    const addressParts = [
                                        t['addr:country'] || '',
                                        t['addr:city'] || '',
                                        t['addr:district'] || '',
                                        t['addr:street'] || '',
                                        t['addr:housenumber'] || ''
                                    ];
                                    let address = addressParts.filter(part => part.trim()).join('');
                                    if (t.branch) address += `（${t.branch}）`;

                                    return {
                                        ...f,
                                        properties: {
                                            ...t,
                                            icon,
                                            name: t.name || "未命名",
                                            category: t.amenity || t.shop || "未知",
                                            address
                                        }
                                    };
                                })
                                .filter(f => f !== null);


                            map.addSource('real-points', {
                                type: 'geojson',
                                data: {
                                    type: 'FeatureCollection',
                                    features: allFeatures
                                },
                                cluster: true,
                                clusterRadius: 13
                            });

                            map.addLayer({
                                id: 'icon-bg',
                                type: 'circle',
                                source: 'real-points',
                                filter: ['!', ['has', 'point_count']],
                                paint: {
                                    'circle-radius': 16,
                                    'circle-color': [
                                        'match',
                                        ['get', 'icon'],
                                        'restaurant', '#708090',
                                        'shop', '#708090',
                                        'pharmacy', '#708090',
                                        '#708090'
                                    ],
                                    'circle-opacity': 1
                                }
                            });

                            map.addLayer({
                                id: 'real-icons',
                                type: 'symbol',
                                source: 'real-points',
                                filter: ['!', ['has', 'point_count']],
                                layout: {
                                    'icon-image': [
                                        'coalesce',
                                        ['image', ['get', 'icon']], // 先找指定的 icon
                                        'default' // 找不到就 fallback
                                    ],
                                    'icon-size': 0.04,
                                    'icon-allow-overlap': true,
                                    'icon-ignore-placement': true
                                }
                            });

                            const urlParams = new URLSearchParams(window.location.search);
                            const highlightName = urlParams.get('highlight');

                            if (highlightName) {
                                const matchedFeature = data.features.find(f => f.properties.name === highlightName);
                                if (matchedFeature) {
                                    const coords = matchedFeature.geometry.coordinates;
                                    const properties = matchedFeature.properties;

                                    const query = new URLSearchParams({
                                        data: JSON.stringify(properties)
                                    }).toString();

                                    fetch(`popup-content.php?${query}`)
                                        .then(res => res.text())
                                        .then(html => {
                                            new mapboxgl.Popup({
                                                maxWidth: '720px'
                                            })
                                                .setLngLat(coords)
                                                .setHTML(html)
                                                .addTo(map);

                                            map.flyTo({
                                                center: coords,
                                                zoom: 17,
                                                speed: 0.8
                                            });
                                        });
                                }
                            }

                            map.on('click', 'real-icons', (e) => {
                                const coords = e.features[0].geometry.coordinates;
                                const props = e.features[0].properties;
                                const query = 'data=' + encodeURIComponent(JSON.stringify(props));

                                fetch(`popup-content.php?${query}`)
                                    .then(res => res.text())
                                    .then(html => {
                                        new mapboxgl.Popup({
                                            maxWidth: '720px'
                                        })
                                            .setLngLat(coords)
                                            .setHTML(html)
                                            .addTo(map);
                                    });

                            });


                            // ✅ 搜尋按鈕功能保留不變（但放到資料載入完成後）
                            document.querySelector('.searchBtn').addEventListener('click', function () {
                                const searchInput = document.getElementById('searchInput');
                                searchInput.addEventListener('focus', renderSearchDropdown);
                                searchInput.addEventListener('input', renderSearchDropdown);

                                document.addEventListener('click', (e) => {
                                    if (!searchInput.contains(e.target) && !document.getElementById('searchSuggestions').contains(e.target)) {
                                        document.getElementById('searchSuggestions').style.display = 'none';
                                    }
                                });

                                const keyword = document.getElementById('searchInput').value.trim();
                                if (!keyword) return;

                                // 找出符合關鍵字的地標
                                const result = allFeatures.find(f => {
                                    const p = f.properties;
                                    return (p.name && p.name.includes(keyword)) ||
                                        (p['addr:full'] && p['addr:full'].includes(keyword)) ||
                                        (p.address && p.address.includes(keyword));
                                });saveSearchHistory(keyword);

                                if (result) {
                                    const [lng, lat] = result.geometry.coordinates;
                                    const p = result.properties;

                                    map.flyTo({
                                        center: [lng, lat],
                                        zoom: 17
                                    });

                                    // 使用 popup-content.php 動態載入內容
                                    const query = new URLSearchParams({
                                        data: JSON.stringify(p)
                                    }).toString();

                                    fetch(`popup-content.php?${query}`)
                                        .then(res => res.text())
                                        .then(html => {
                                            new mapboxgl.Popup({
                                                maxWidth: '720px'
                                            })
                                                .setLngLat([lng, lat])
                                                .setHTML(html)
                                                .addTo(map);
                                        });




                                } else {
                                    // 2. fallback → 使用 Geocoding API 搜外部地址
                                    const accessToken = mapboxgl.accessToken;
                                    const encodedKeyword = encodeURIComponent(keyword);
                                    fetch(`https://api.mapbox.com/geocoding/v5/mapbox.places/${encodedKeyword}.json?access_token=${accessToken}&language=zh-Hant`)
                                        .then(res => res.json())
                                        .then(data => {
                                            if (data.features.length > 0) {
                                                const [lng, lat] = data.features[0].geometry.coordinates;
                                                const placeName = data.features[0].place_name;

                                                map.flyTo({
                                                    center: [lng, lat],
                                                    zoom: 17
                                                });
                                                new mapboxgl.Popup()
                                                    .setLngLat([lng, lat])
                                                    .setHTML(`<strong>${placeName}</strong>`)
                                                    .addTo(map);
                                            } else {
                                                alert("❌ 找不到符合的地址");
                                            }
                                        });

                                }
                            });


                            // ✅ URL 自動定位支援
                            const getQueryParam = (param) => new URLSearchParams(window.location.search).get(param);
                            const newLat = parseFloat(getQueryParam('lat'));
                            const newLng = parseFloat(getQueryParam('lng'));
                            const newName = decodeURIComponent(getQueryParam('name') || '');
                            if (!isNaN(newLat) && !isNaN(newLng)) {
                                new mapboxgl.Marker({
                                    color: 'red'
                                }).setLngLat([newLng, newLat]).addTo(map);
                                new mapboxgl.Popup()
                                    .setLngLat([newLng, newLat])
                                    .setHTML(`<strong>${newName}</strong><br>這是你剛新增的地點`)
                                    .addTo(map);
                                map.flyTo({
                                    center: [newLng, newLat],
                                    zoom: 17
                                });


                            }
                        });
                }
            }

            icons.forEach(name => {
                map.loadImage(`icon/${name}.png`, (err, image) => {
                    if (!err && image) {
                        if (!map.hasImage(name)) {
                            map.addImage(name, image);
                        }
                    } else {
                        // 載入失敗就使用 default.png
                        map.loadImage('icon/default.png', (fallbackErr, fallbackImg) => {
                            if (!fallbackErr && fallbackImg && !map.hasImage(name)) {
                                map.addImage(name, fallbackImg);
                            }
                        });
                    }

                    loadedImages++;
                    checkAndLoadData();
                });
            });
        })
        document.querySelector('.searchBtn').addEventListener('click', function () {

        });

         function saveSearchHistory(keyword) {
    fetch('save_search.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ keyword })
    });
}


            function renderSearchDropdown() {
                const history = JSON.parse(localStorage.getItem('searchHistory')) || [];
                const suggestionBox = document.getElementById('searchSuggestions');
                suggestionBox.innerHTML = '';
                if (history.length === 0) {
                    suggestionBox.style.display = 'none';
                    return;
                }

                history.forEach(keyword => {
                    const li = document.createElement('li');
                    li.style.padding = '8px 12px';
                    li.style.display = 'flex';
                    li.style.justifyContent = 'space-between';
                    li.style.alignItems = 'center';
                    li.style.cursor = 'pointer';
                    li.style.borderBottom = '1px solid #eee';

                    const span = document.createElement('span');
                    span.textContent = keyword;
                    span.style.flex = '1';

                    const del = document.createElement('button');
                    del.textContent = 'X';
                    del.style.border = 'none';
                    del.style.background = 'transparent';
                    del.style.cursor = 'pointer';
                    del.style.color = '#7B7B7B';

                    del.onclick = (e) => {
                        e.stopPropagation(); // 避免觸發搜尋
                        const newHistory = history.filter(h => h !== keyword);
                        localStorage.setItem('searchHistory', JSON.stringify(newHistory));
                        renderSearchDropdown();
                    };

                    li.appendChild(span);
                    li.appendChild(del);

                    li.onclick = () => {
                        document.getElementById('searchInput').value = keyword;
                        document.querySelector('.searchBtn').click();
                        document.getElementById('searchSuggestions').style.display = 'none';
                    };

                    suggestionBox.appendChild(li);
                });

                suggestionBox.style.display = 'block';
            }




        function toggleFilterPanel() {
            const panel = document.getElementById('filterPanel');
            panel.classList.toggle('hidden');
        }

        function confirmFilter() {
            const checked = [...document.querySelectorAll('input[name="filter"]:checked')].map(e => e.value);
            console.log('✅ 選擇的項目：', checked);

            // ✅ 可在這裡套用你的地圖 icon 過濾邏輯
            // 範例：filterMarkersByCategory(checked);

            // 隱藏面板
            toggleFilterPanel();
        }

        const activeFilters = new Set(['restaurant', 'shop', 'pharmacy', 'default']);

        document.querySelectorAll('.filter-icon').forEach(el => {
            const type = el.dataset.type;
            el.classList.add('active');

            el.addEventListener('click', () => {
                if (activeFilters.has(type)) {
                    activeFilters.delete(type);
                    el.classList.remove('active');
                } else {
                    activeFilters.add(type);
                    el.classList.add('active');
                }

                // ✅ 更新地圖過濾
                map.setFilter('real-icons', ['in', ['get', 'icon'],
                    ['literal', Array.from(activeFilters)]
                ]);
                map.setFilter('icon-bg', ['in', ['get', 'icon'],
                    ['literal', Array.from(activeFilters)]
                ]);
            });
        });
    </script>
    <script>
        // ✅ 把定位功能放在這裡才會每次都生效
        document.querySelector('.mapPageBtn').addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('❌ 您的瀏覽器不支援地理定位');
                return;
            }

            navigator.geolocation.getCurrentPosition(position => {
                const lng = position.coords.longitude;
                const lat = position.coords.latitude;

                map.flyTo({
                    center: [lng, lat],
                    zoom: 16,
                    speed: 1.2
                });

                new mapboxgl.Marker({
                    color: 'blue'
                })
                    .setLngLat([lng, lat])
                    .setPopup(new mapboxgl.Popup().setText("📍 您現在的位置"))
                    .addTo(map);
            }, err => {
                alert('⚠️ 定位失敗：' + err.message);
            });
        });

        function renderSearchDropdown() {
            fetch('get_search.php')
                .then(res => res.json())
                .then(history => {
                    const suggestionBox = document.getElementById('searchSuggestions');
                    suggestionBox.innerHTML = '';
                    if (history.length === 0) {
                        suggestionBox.style.display = 'none';
                        return;
                    }

                    history.forEach(keyword => {
                        const li = document.createElement('li');
                        li.style.padding = '8px 12px';
                        li.style.display = 'flex';
                        li.style.justifyContent = 'space-between';
                        li.style.alignItems = 'center';
                        li.style.cursor = 'pointer';
                        li.style.borderBottom = '1px solid #eee';

                        const span = document.createElement('span');
                        span.textContent = keyword;
                        span.style.flex = '1';

                        const del = document.createElement('button');
                        del.textContent = 'X';
                        del.style.border = 'none';
                        del.style.background = 'transparent';
                        del.style.cursor = 'pointer';
                        del.style.color = '#7B7B7B';

                        del.onclick = (e) => {
                            e.stopPropagation();
                            fetch('delete_search.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ keyword })
                            }).then(renderSearchDropdown);
                        };

                        li.onclick = () => {
                            document.getElementById('searchInput').value = keyword;
                            document.querySelector('.searchBtn').click();
                            document.getElementById('searchSuggestions').style.display = 'none';
                        };

                        li.appendChild(span);
                        li.appendChild(del);
                        suggestionBox.appendChild(li);
                    });

                    suggestionBox.style.display = 'block';
                });
        }

    </script>

</body>

</html>