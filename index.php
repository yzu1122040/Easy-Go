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

    /* 響應式縮放 */
    @media (max-width: 768px) {
      .content {
        transform: scale(0.85);
      }
    }

    @media (max-width: 480px) {
      .content {
        transform: scale(0.7);
      }
    }

    .search-container {
      background-color: white;
      width: 100%;
      height: 12vh;
      display: flex;
      align-items: center;
      position: fixed;
      top: 0;
      z-index: 3;
      gap: 60px 30px;
    }

    .search-container img {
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
      background-color: white;
      border: none;
    }

    .settingBtn img {
      height: 7vh;
      width: auto;
    }

    .slogan {
      color: #678d87;
    }

    .introBtn {
      color: #678d87;
      background-color: white;
      border: none;
    }

    .logo {
      width: 200px;
      max-width: 80vw;
      height: auto;
    }

    h2 {
      color: #1d5f70;
      text-align: center;
      font-size: clamp(1.2rem, 2.5vw, 2rem);
      margin-top: 1vh;
    }

    /* 底部固定 logo bar */
    .logo-container {
      position: fixed;
      bottom: 0;
      background-color: #7e9c97;
      width: 100vw;
      height: 12vh;
      display: flex;
      justify-content: space-around;
      align-items: center;
      z-index: 2;
    }

    .logo-container img {
      width: 8%;
      height: auto;
    }
  </style>
</head>

<body>
  <div id="map"></div>
  <header>
    <div class="search-container">
      <img src="./photo/Easy Go(小).png" style="margin-left: 3vh;">
      <div class="search-box">
        <input type="text" class="search-input" placeholder="搜尋地點或地址" />
        <button class="searchBtn">
          <img src="./icon/search.png">
        </button>
      </div>
      <button class="settingBtn">
        <img src="./icon/settingbar.png">
      </button>
      <h4 class="slogan">無障礙生活，從 Easy go 開始 !</h4>
      <button class="introBtn">About us</button>
    </div>
  </header>



  <script>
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
    });
  </script>

  <div class="logo-container">
    <img src="./photo/1.png">
    <img src="./photo/2.png">
    <img src="./photo/3.png">
    <img src="./photo/4.png">
  </div>

</body>

</html>