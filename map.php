<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
                    <input type="text" class="search-input" placeholder="搜尋地點或地址" />
                    <button class="searchBtn">
                        <img src="./icon/search.png">
                    </button>
                    <button class="settingBtn">
                        <img src="./icon/settingbar.png">
                    </button>
                </div>
            </div>
            <h4 class="slogan">無障礙生活，從 Easy go 開始 !</h4>
        </div>
    </header>

    <div class="logo-container">
        <button class="searchPageBtn" onclick="location.href='index.php'">
            <img src="./photo/1.png">
        </button>
        <button class="mapPageBtn" onclick="location.href='map.php'">
            <img src="./photo/2.png">
        </button>
        <button class="reportPageBtn" onclick="location.href='report.php'">
            <img src="./photo/3.png">
        </button>
        <button class="introPageBtn" onclick="location.href='aboutus.html'">
            <img src="./photo/4.png">
        </button>
    </div>

    <script>
        document.querySelectorAll('.logo-container button').forEach(btn => {
            btn.addEventListener('click', () => {
                // 移除其他按鈕的 active 類
                document.querySelectorAll('.logo-container button').forEach(b => b.classList.remove('active'));

                // 加入 active 類
                btn.classList.add('active');

                // 可選：延遲移除 active 效果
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

        map.on('load', () => {
            map.getStyle().layers.forEach((layer) => {
                // 隱藏 symbol 類別（大多是地名、商店 icon）
                if (layer.type === 'symbol' && layer.id !== 'real-icons') {
                    map.setLayoutProperty(layer.id, 'visibility', 'none');
                }
            });

            const icons = ['restaurant', 'shop', 'pharmacy', 'parking'];
            let loadedImages = 0;

            function checkAndLoadData() {
                if (loadedImages === icons.length) {
                    fetch('data/taipei-taoyuan-points.geojson')
                        .then(res => res.json())
                        .then(data => {

                            const allowedIcons = ['restaurant', 'shop', 'pharmacy', 'parking'];

                            data.features = data.features.map(f => {
                                    const t = f.properties || {};
                                    const icon = ["restaurant", "fast_food", "cafe", "food_court"].includes(t.amenity) ? "restaurant" :
                                        (t.amenity === "pharmacy" || t.shop === "chemist") ? "pharmacy" :
                                        (t.shop) ? "shop" :
                                        (["parking", "parking_entrance"].includes(t.amenity)) ? "parking" :
                                        null;

                                    return {
                                        ...f,
                                        properties: {
                                            ...t,
                                            icon,
                                            name: t.name || "未命名",
                                            category: t.amenity || t.shop || "未知"
                                        }
                                    };
                                })
                                .filter(f => allowedIcons.includes(f.properties.icon)); // ✅ 這行加強限制只留下那四類


                            map.addSource('real-points', {
                                type: 'geojson',
                                data,
                                cluster: true,
                                clusterRadius: 13
                            });


                            // 👇 加入灰底背景圈圈
                            // 底色：可程式控制顏色
                            // icon 背景
                            map.addLayer({
                                id: 'icon-bg',
                                type: 'circle',
                                source: 'real-points',
                                filter: ['!', ['has', 'point_count']], // ✅ 只顯示非 cluster 的點
                                paint: {
                                    'circle-radius': 16,
                                    'circle-color': [
                                        'match',
                                        ['get', 'icon'],
                                        'restaurant', '#708090',
                                        'shop', '#708090',
                                        'pharmacy', '#708090',
                                        'parking', '#708090',
                                        '#cccccc'
                                    ],
                                    'circle-opacity': 1
                                }
                            });

                            // icon
                            map.addLayer({
                                id: 'real-icons',
                                type: 'symbol',
                                source: 'real-points',
                                filter: ['!', ['has', 'point_count']], // ✅ 只顯示非 cluster 的點
                                layout: {
                                    'icon-image': ['get', 'icon'],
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

                            console.log("✅ 地圖中所有 symbol 圖層（含 icon）：");
                            map.getStyle().layers
                                .filter(layer => layer.type === 'symbol')
                                .forEach(layer => console.log(layer.id));

                            map.on('click', 'real-icons', (e) => {
                                let p = e.features[0].properties;

                                // 若 properties 是字串就解析
                                if (typeof p === 'string') {
                                    try {
                                        p = JSON.parse(p);
                                    } catch (error) {
                                        console.error('❌ 無法解析 properties:', error);
                                        return;
                                    }
                                }

                                const query = new URLSearchParams({
                                    data: JSON.stringify(p)
                                }).toString();

                                fetch(`popup-content.php?${query}`)
                                    .then(res => res.text())
                                    .then(html => {
                                        new mapboxgl.Popup({
                                                maxWidth: '720px'
                                            })
                                            .setLngLat(e.lngLat)
                                            .setHTML(html)
                                            .addTo(map);
                                    });
                            });
                        });
                }
            }

            // 確保四個 icon 都載入成功再載入 GeoJSON
            icons.forEach(name => {
                map.loadImage(`icon/${name}.png`, (err, image) => {
                    if (err) {
                        console.error(`❌ 無法載入 icon/${name}.png`, err);
                        return;
                    }
                    if (!map.hasImage(name)) {
                        map.addImage(name, image);
                    }
                    loadedImages++;
                    checkAndLoadData();
                });
            });
        });
    </script>

</body>

</html>