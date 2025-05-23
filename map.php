<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>自訂灰色 icon 測試地圖</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://api.mapbox.com/mapbox-gl-js/v2.14.1/mapbox-gl.js"></script>
    <link href="https://api.mapbox.com/mapbox-gl-js/v2.14.1/mapbox-gl.css" rel="stylesheet" />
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

        /* 頂部 header 固定 + 內容可縮放 */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            z-index: 2;
        }

        .container {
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

        .container img {
            width: 20vw;
            /* 根據螢幕寬度調整大小 */
            max-width: 200px;
            /* 限制最大寬度，避免太大 */
            height: auto;
            object-fit: contain;
        }

        .slogan {
            color: #678d87;
            margin-right: 20vh;
        }

        #map {
            width: 100vw;
            height: 100vh;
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
        <div class="container">
            <a href="./index.php">
                <img src="./photo/Easy Go(小).png">
            </a>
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
            center: [121.5, 25.04],
            zoom: 13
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




                            console.log("✅ 地圖中所有 symbol 圖層（含 icon）：");
                            map.getStyle().layers
                                .filter(layer => layer.type === 'symbol')
                                .forEach(layer => console.log(layer.id));


                            map.on('click', 'icon-background-dots', (e) => {
                                const p = e.features[0].properties;
                                new mapboxgl.Popup()
                                    .setLngLat(e.lngLat)
                                    .setHTML(`<strong>${p.name}</strong><br>類別：${p.category}`)
                                    .addTo(map);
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
        }); // 👈這一行你原本漏掉的 `})`，是最關鍵的結束符號
    </script>
</body>

</html>