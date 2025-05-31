<?php
date_default_timezone_set('Asia/Taipei');
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $address = htmlspecialchars($_POST["address"]);
    $comment = htmlspecialchars($_POST["comment"]);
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

    $placeName = "未知地點";
    $geojsonFile = __DIR__ . "/data/taipei-taoyuan-points.geojson";

    if (file_exists($geojsonFile)) {
        $geojson = json_decode(file_get_contents($geojsonFile), true);
        if (isset($geojson['features']) && is_array($geojson['features'])) {
            $maxSimilarity = 0;
            foreach ($geojson['features'] as $feature) {
                $properties = $feature['properties'];
                $featureAddress = $properties['addr:full'] ?? $properties['addr:full:zh'] ?? $properties['address'] ?? $properties['addr'] ?? '';
                similar_text($address, $featureAddress, $percent);
                if ($percent > $maxSimilarity && $percent > 40) {
                    $maxSimilarity = $percent;
                    $placeName = $properties['name'] ?? "未知地點";
                }
            }
        }
    }

    // 使用 PDO 寫入 SQLite
    $dbFile = __DIR__ . "/reports.db";
    try {
        $db = new PDO("sqlite:$dbFile");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        try {
            $db->exec("ALTER TABLE reports ADD COLUMN name TEXT");
        } catch (PDOException $e) {
            // 欄位已存在，忽略
        }
        $db->exec("CREATE TABLE IF NOT EXISTS reports (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            address TEXT NOT NULL,
            facilities TEXT,
            comment TEXT,
            media_path TEXT,
            is_anonymous INTEGER,
            name TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
        $stmt = $db->prepare("INSERT INTO reports (address, facilities, comment, media_path, is_anonymous, name) 
                              VALUES (:address, :facilities, :comment, :media_path, :is_anonymous, :name)");
        $stmt->execute([
            ':address' => $address,
            ':facilities' => $facilityCodeString,
            ':comment' => $comment,
            ':media_path' => $uploadedFilePath,
            ':is_anonymous' => $is_anonymous,
            ':name' => $placeName
        ]);
    } catch (PDOException $e) {
        die("❌ 資料寫入失敗：" . $e->getMessage());
    }

    // 寫入 JSON 檔案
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
        'name' => $placeName,
        'facilities' => $facilityCodes,
        'comment' => $comment,
        'media_path' => $uploadedFilePath,
        'is_anonymous' => $is_anonymous,
        'created_at' => date('Y-m-d H:i:s')
    ];

    $jsonData[] = $newEntry;
    $result = file_put_contents($jsonFile, json_encode($jsonData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    if ($result === false) {
        die("❌ 無法寫入 reports.json");
    }

    // 用 session 儲存提示訊息，然後跳轉回 index.php
    $_SESSION['msg'] = "✅ 資料提交成功！地址：$address，地點：$placeName，設施：" . implode(", ", $facilityNames);
    header("Location: map.php?highlight=" . urlencode($placeName));
    exit;
}
