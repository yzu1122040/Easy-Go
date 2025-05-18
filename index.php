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

    header {
      min-height: 90vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .content {
      display: flex;
      flex-direction: column;
      align-items: center;
      transform-origin: top center;

    }

    .logo {
      width: 200px;
      max-width: 80vw;
      height: auto;
      margin-bottom: 10px;
      z-index: 2;
    }

    h2 {
      color: #1d5f70;
      text-align: center;
      font-size: clamp(1.2rem, 2.5vw, 2rem);
    }

    header .search-container {
      position: fixed;
      top: 0;
      background-color: white;
      width: 100vw;
      height: 12%;
      display: flex;
      align-items: center;
      padding: 0;
      z-index: 1;
    }

    header .logo-container {
      position: fixed;
      bottom: 0;
      background-color: #7e9c97;
      width: 100vw;
      height: 12%;
      display: flex;
      justify-content: space-around;
      align-items: center;
      padding: 0;
      z-index: 1;
    }

    .logo-container img {
      width: 8%;
      height: auto;
    }

    /* 響應式縮放內容（圖片 + 文字） */
    @media (max-width: 768px) {
      .content {
        transform: scale(0.8);
      }
    }

    @media (max-width: 480px) {
      .content {
        transform: scale(0.6);
      }
    }

    #map {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      z-index: 0;
    }
  </style>
</head>

<body>
  <header>
    <div class="content">
      <div class="search-container">
        <img src="./photo/Easy Go(小).png">
      </div>

    </div>

    <div id="map"></div>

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
                  const icon =
                    ["restaurant", "fast_food", "cafe", "food_court"].includes(t.amenity) ? "restaurant" :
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
                  .filter(f => allowedIcons.includes(f.properties.icon));  // ✅ 這行加強限制只留下那四類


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

    
      async defer></script>

    <div class="logo-container">
      <img src="./photo/1.png">
      <img src="./photo/2.png">
      <img src="./photo/3.png">
      <img src="./photo/4.png">
    </div>
  </header>

</body>

</html>