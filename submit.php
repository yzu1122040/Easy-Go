<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $address = htmlspecialchars($_POST["address"]);
    $experience = htmlspecialchars($_POST["experience"]);
    $facilityCodes = isset($_POST["circleChoice"]) ? explode(",", $_POST["circleChoice"]) : [];
    $is_anonymous = isset($_POST["anonymous"]) ? 1 : 0;

    // 設施代碼對應名稱
    $facilityMap = [
        "1" => "坡道",
        "2" => "自動門",
        "3" => "電梯",
        "4" => "扶手",
        "5" => "無障礙廁所",
        "6" => "無障礙停車場"
    ];

    // 轉換代碼為名稱
    $facilityNames = array_map(function ($code) use ($facilityMap) {
        $code = trim($code);
        return $facilityMap[$code] ?? "未知設施($code)";
    }, $facilityCodes);
    $facilityCodeString = implode(",", $facilityCodes);

    // 檔案上傳處理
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

    // 使用 SQLite 儲存資料
    $dbFile = "reports.db";
    try {
        $db = new PDO("sqlite:reports.db");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 建立表格（如果不存在）
        $db->exec("CREATE TABLE IF NOT EXISTS reports (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            address TEXT NOT NULL,
            facilities TEXT,
            experience TEXT,
            media_path TEXT,
            is_anonymous INTEGER,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");

        // 插入資料
        $stmt = $db->prepare("INSERT INTO reports (address, facilities, experience, media_path, is_anonymous) VALUES (:address, :facilities, :experience, :media_path, :is_anonymous)");
        $stmt->execute([
            ':address' => $address,
            ':facilities' => $facilityCodeString,
            ':experience' => $experience,
            ':media_path' => $uploadedFilePath,
            ':is_anonymous' => $is_anonymous
        ]);
    } catch (PDOException $e) {
        die("❌ 資料寫入失敗：" . $e->getMessage());
    }

    $jsonFile = __DIR__ . "/reports.json";

if (file_exists($jsonFile)) {
    $jsonData = json_decode(file_get_contents($jsonFile), true);
    if (!is_array($jsonData)) {
        $jsonData = [];
    }
} else {
    $jsonData = [];
}

$newEntry = [
    'address' => $address,
    'facilities' => $facilityCodes,
    'experience' => $experience,
    'media_path' => $uploadedFilePath,
    'is_anonymous' => $is_anonymous,
    'created_at' => date('Y-m-d H:i:s')
];

$jsonData[] = $newEntry;

$result = file_put_contents($jsonFile, json_encode($jsonData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
if ($result === false) {
    die("❌ 無法寫入 reports.json");
}

    // 寫回 JSON 檔案（格式化輸出）
    file_put_contents($jsonFile, json_encode($jsonData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));


    // 顯示確認畫面
    echo "<h3>✅ 資料已提交並儲存到資料庫及 JSON 檔：</h3>";
    echo "📍 地址：$address<br>";
    echo "🏗️ 設施：" . implode(", ", $facilityNames) . "<br>";
    echo "💬 留言：<pre>$experience</pre><br>";
    echo $is_anonymous ? "🙈 匿名投稿：是<br>" : "🧑 投稿者：已顯示<br>";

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

    echo "<br><a href='index.php'>🔙 返回回報頁</a>";
    exit;
}
?>
