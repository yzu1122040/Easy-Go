<?php 
if (isset($_GET['success']) && $_GET['success'] == 1): ?>
  <script>alert("✅ 資料已成功送出！");</script>
<?php endif; ?>
<?php
$db = new PDO('sqlite:reports.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 建立資料表（只建立一次）
$db->exec("CREATE TABLE IF NOT EXISTS reports (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    address TEXT NOT NULL,
    facilities TEXT,
    experience TEXT,
    media_file TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");
?>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $address = htmlspecialchars($_POST["address"]);
    $experience = htmlspecialchars($_POST["experience"]);
    $facilityCodes = isset($_POST["circleChoice"]) ? explode(",", $_POST["circleChoice"]) : [];

    $facilityMap = [
        "1" => "坡道",
        "2" => "自動門",
        "3" => "電梯",
        "4" => "扶手",
        "5" => "無障礙廁所",
        "6" => "無障礙停車場"
    ];

    $facilityNames = array_map(function ($code) use ($facilityMap) {
        $code = trim($code);
        return $facilityMap[$code] ?? "未知設施($code)";
    }, $facilityCodes);

    // 處理檔案上傳
    $fileName = "";
    $uploadedFilePath = "";
    if (isset($_FILES["media"]) && $_FILES["media"]["error"] === 0) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $originalName = basename($_FILES["media"]["name"]);
        $fileName = time() . "_" . preg_replace("/[^A-Za-z0-9\.\-_]/", "", $originalName);
        $uploadedFilePath = $uploadDir . $fileName;

        move_uploaded_file($_FILES["media"]["tmp_name"], $uploadedFilePath);
    }

    // ✅ 將資料寫入 SQLite
    try {
        $db = new PDO('sqlite:reports.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->exec("CREATE TABLE IF NOT EXISTS reports (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            address TEXT NOT NULL,
            facilities TEXT,
            experience TEXT,
            media_file TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        $stmt = $db->prepare("INSERT INTO reports (address, facilities, experience, media_file) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $address,
            implode(",", $facilityNames),
            $experience,
            $fileName
        ]);
    } catch (PDOException $e) {
        echo "<script>alert('❌ 資料儲存失敗：".$e->getMessage()."');</script>";
    }

    // ✅ 顯示結果
    echo "<h3>✅ 已收到資料：</h3>";
    echo "📍 地址：$address<br>";
    echo "🏗️ 設施：". implode(", ", $facilityNames) . "<br>";
    echo "💬 留言：<pre>$experience</pre><br>";

    if ($uploadedFilePath !== "") {
        $ext = strtolower(pathinfo($uploadedFilePath, PATHINFO_EXTENSION));
        echo "📄 檔案內容預覽：<br>";

        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            echo "<img src='$uploadedFilePath' alt='圖片預覽' style='max-width:500px;'><br>";
        } elseif (in_array($ext, ['mp4', 'webm'])) {
            echo "<video controls width='500'>
                    <source src='$uploadedFilePath' type='video/$ext'>
                    您的瀏覽器不支援影片播放。
                  </video><br>";
        } elseif (in_array($ext, ['txt', 'csv', 'log'])) {
            $content = file_get_contents($uploadedFilePath);
            echo "<pre>" . htmlspecialchars($content) . "</pre>";
        } else {
            echo "<a href='$uploadedFilePath' download>📥 下載檔案</a>";
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Report page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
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
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      z-index: 2;
      background-color: white;
    }

    .container {
      width: 100%;
      height: 12vh;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 3vh;
    }

    .container img {
      width: 20vw;
      max-width: 200px;
      height: auto;
      object-fit: contain;
    }

    .slogan {
      color: #678d87;
      margin-right: 20vh;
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

    .main-content {
      padding-top: 14vh;
      padding-bottom: 14vh;
      display: flex;
      justify-content: center;
    }

    .form-wrapper {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 3vh;
    }

    .input-group {
      position: relative;
      width: 60vw;
      max-width: 600px;
      margin-top: 1vh;
    }

    .input-group input {
      width: 100%;
      padding: 0.75rem 2.5rem 0.75rem 1rem;
      font-size: 1rem;
      border: 2px solid #ccc;
      border-radius: 20px;
    }

    .facility-groups {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 2vh;
      margin: 2vh 0;
    }

    .facility-group {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2.5vh;
    }

    .facility-btn {
      width: 12vh;
      height: 12vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background-color: #d9d9d9;
      border: none;
      border-radius: 15px;
      padding: 5px;
    }

    .facility-group img {
      width: 70%;
      height: auto;
    }

    .facility-group .text {
      color: #737373;
      font-size: 12px;
      font-weight: bold;
      margin-top: 1vh;
    }
    .facility-btn.selected {
  background-color:#ff914d;
  color: white;
}

.facility-btn.selected .text {
  color: white;
}

    .circle-btn {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: 7px solid rgb(0, 0, 0);
      background-color: white;
      cursor: pointer;
      transition: 0.2s ease;
    }

    .circle-btn.selected {
      background-color:#ff914d;
      border-color:rgb(0, 0, 0);
    }
    .note{
      width:40vw;
      height: 20vh;
      border: 2px solid #aaa;
      border-radius: 10px;
      padding: 1rem;
      font-size: 1rem;
      background-color: #fff;
    }
    .note textarea {
  width: 100%;
  height: 100%;
  border: none;
  outline: none;
  resize: none;
  font-size: 1rem;
  color: #555;
  background-color: transparent;
  font-family: inherit;
}

.report{
    width:40vw;
    height: 5vh;
    font-size:1rem;
    padding: 0.6rem; 
    background-color: #73988d; 
    color: white; 
    text-align: center; 
    cursor: pointer; 
    border-radius: 30px; 
}
   .submit { 
        background-color: #ffa366; 
        border: none; 
        padding: 0.5rem 1rem; 
        cursor: pointer; 
        font-size: 1rem; 
        color: white; 
        border-radius: 10px; 
        margin-left:auto; 
        display: block;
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
        <img src="./photo/Easy Go(小).png" alt="Easy Go logo">
      </a>
      <h4 class="slogan">無障礙生活，從 Easy go 開始 !</h4>
    </div>
  </header>

  <div class="main-content">
    <form class="form-wrapper" action="submit.php" method="post" enctype="multipart/form-data">
      <div class="input-group">
        <input type="text" name="address" placeholder="輸入地址" required>
      </div>

      <div class="facility-groups">
        <div class="facility-group">
          <button type="button" class="facility-btn">
            <img src="search-icon/29.png">
            <div class="text">坡道</div>
          </button>
          <button class="circle-btn" data-value="1"></button>
        </div>
        <div class="facility-group">
          <button type="button" class="facility-btn">
            <img src="search-icon/30.png">
            <div class="text">自動門</div>
          </button>
          <button class="circle-btn" data-value="2"></button>
        </div>
        <div class="facility-group">
          <button type="button" class="facility-btn">
            <img src="search-icon/31.png">
            <div class="text">電梯</div>
          </button>
          <button class="circle-btn" data-value="3"></button>
        </div>
        <div class="facility-group">
          <button type="button" class="facility-btn">
            <img src="search-icon/32.png">
            <div class="text">扶手</div>
          </button>
          <button class="circle-btn" data-value="4"></button>
        </div>
        <div class="facility-group">
          <button type="button" class="facility-btn">
            <img src="search-icon/33.png">
            <div class="text">無障礙廁所</div>
          </button>
          <button class="circle-btn" data-value="5"></button>
        </div>
        <div class="facility-group">
          <button type="button" class="facility-btn">
            <img src="search-icon/34.png">
            <div class="text">無障礙停車場</div>
          </button>
          <button class="circle-btn" data-value="6"></button>
        </div>
      </div>

      <input type="hidden" name="circleChoice" id="circleChoice" value="">

      <div class="note">
  <textarea name="experience" placeholder="與他人分享你的體驗" required></textarea>
</div>

<div class="report">
    <label class="upload">
      📷 新增相片或影片
      <input type="file" name="media" style="display:none" accept="image/*,video/*">
    </label>
</div>
     <button type="submit" class="submit">新增</button>

    </form>
  </div>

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

 const selectedValues = new Set(); // 儲存多個被選值

document.querySelectorAll('.circle-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const value = btn.dataset.value;
    const group = btn.closest('.facility-group');
    const facilityBtn = group.querySelector('.facility-btn');

    // 切換選取狀態
    if (btn.classList.contains('selected')) {
      btn.classList.remove('selected');
      facilityBtn.classList.remove('selected');
      selectedValues.delete(value);
    } else {
      btn.classList.add('selected');
      facilityBtn.classList.add('selected');
      selectedValues.add(value);
    }

    // 更新隱藏欄位值（用逗號分隔）
    document.getElementById('circleChoice').value = Array.from(selectedValues).join(',');
  });
});
  </script>
</body>

</html>
