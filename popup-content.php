<?php
// ✅ 修正語法錯誤
$data = json_decode($_GET['data'] ?? '{}', true);
$name = $data['name'] ?? '未命名';

// ✅ 處理地址資訊
$address = $data['addr:full'] ?? null;
if (!$address) {
    $street = $data['addr:street'] ?? '';
    $housenumber = $data['addr:housenumber'] ?? '';
    $address = ($street || $housenumber) ? $street . $housenumber : '無地址資訊';
}

// ✅ 開啟 SQLite DB
$db = new SQLite3('reports.db');

// ✅ 取得評論與圖片
$stmt = $db->prepare('SELECT comment, media_path, is_anonymous, created_at, facilities 
                      FROM reports 
                      WHERE name = :name AND address = :address 
                      ORDER BY created_at DESC');
$stmt->bindValue(':name', $name, SQLITE3_TEXT);
$stmt->bindValue(':address', $address, SQLITE3_TEXT);
$results = $stmt->execute();


// ✅ 評論、圖片、設施統計初始化
$comments = [];
$images = [];
$facilityCount = [];

// ✅ 整理資料
while ($row = $results->fetchArray(SQLITE3_ASSOC)) {
    if (!empty($row['comment'])) {
        $prefix = $row['is_anonymous'] ? '匿名' : '使用者';
        $comments[] = "$prefix ({$row['created_at']})：{$row['comment']}";
    }

    if (!empty($row['media_path'])) {
        $images[] = htmlspecialchars($row['media_path']);
    }

    // ✅ 設施欄位為 JSON 陣列或以逗號分隔字串時處理
    $facilities = $row['facilities'] ?? [];

    if (is_string($facilities)) {
        $jsonParsed = json_decode($facilities, true);

        if (is_array($jsonParsed)) {
            $facilities = $jsonParsed;
        } else {
            // fallback: 用逗號分隔並清除空白與空值
            $facilities = array_filter(array_map('trim', explode(',', $facilities)));
        }
    }

    foreach ($facilities as $code) {
        $code = (string)trim($code);
        if (!isset($facilityCount[$code])) {
            $facilityCount[$code] = 0;
        }
        $facilityCount[$code]++;
    }
}

// ✅ 地址處理邏輯

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Loading page</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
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

        .comments {
            list-style-type: none;
            padding-left: 0;
        }

        .comment-container {
            margin: 2vh;
        }

        .comment-container h4 {
            color: #000000;
            font-size: 20px;
            margin-bottom: 1vh;
        }

        .comment-scroll {
            max-height: 200px;
            overflow-y: auto;
            padding-right: 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;


        }

        .comment-scroll ul {
            margin: 0;
            padding: 15px;
            list-style-type: none;
        }

        .comment-scroll li {
            font-size: 14px;
            color: #333;
            margin-bottom: 0.5em;
        }

        .comment-item {
            padding: 5px 0;
            font-size: 15px;
            color: #333;

        }

        ul {
            margin: 2vh;
        }

        .comment-photo {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            gap: 15px;
        }

        .comment-photo img {
            width: auto;
            height: 20vh;
            flex-shrink: 0;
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

        .photo-container {
            width: 100%;
            max-height: 200px;
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            border-top: 1px solid #ccc;
            padding-top: 10px;
            margin-top: 10px;
        }

        .photo-slider {
            display: inline-flex;
            gap: 10px;
        }

        .photo-slider img {
            height: 180px;
            width: auto;
            flex-shrink: 0;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="information">
            <h3 class="title"><?= htmlspecialchars($name) ?></h3>
            <span class="addr"><?= htmlspecialchars($address) ?></span>
        </div>
        <?php
        $facilitiesList = [
            '1' => ['img' => '29', 'label' => '坡道'],
            '2' => ['img' => '30', 'label' => '自動門'],
            '3' => ['img' => '31', 'label' => '電梯'],
            '4' => ['img' => '32', 'label' => '扶手'],
            '5' => ['img' => '33', 'label' => '無障礙廁所'],
            '6' => ['img' => '34', 'label' => '無障礙停車場']
        ];
        ?>

        <div class="buttons">
            <div class="buttons">
                <?php foreach ($facilitiesList as $code => $info): ?>
                    <?php
                    $count = $facilityCount[$code] ?? 0;
                    $highlight = $count >= 1 ? 'style="background-color: #f77d4f !important;"' : '';
                    ?>
                    <button <?= $highlight ?>>
                        <img src="search-icon/<?= htmlspecialchars($info['img']) ?>.png">
                        <div class="text"><?= htmlspecialchars($info['label']) ?></div>
                    </button>
                <?php endforeach; ?>
            </div>

        </div>

        <div class="comment-container">
            <h4>評論：</h4>
            <div class="comment-scroll">
                <?php if (!empty($comments)): ?>
                    <?php foreach ($comments as $c): ?>
                        <div class="comment-item"><?= htmlspecialchars($c) ?></div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="comment-item">目前尚無評論</div>
                <?php endif; ?>
            </div>

            <div class="photo-container">
                <?php if (!empty($images)): ?>
                    <div class="photo-slider">
                        <?php foreach ($images as $img): ?>
                            <img src="<?= htmlspecialchars($img) ?>" alt="使用者上傳圖片">
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <span style="font-size: 14px; color: #888;">目前尚無圖片</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="addBtn-container">
        <form action="report.php" method="get">
            <input type="hidden" name="place" value="<?= htmlspecialchars($name) ?>">
            <input type="hidden" name="address" value="<?= htmlspecialchars($address) ?>">
            <button type="submit" class="addBtn">新增回饋</button>
        </form>
    </div>

</body>

</html>