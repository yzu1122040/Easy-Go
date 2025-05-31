<?php
$data = json_decode($_GET['data'], true);
$name = $data['name'] ?? '未命名';

$address = $data['addr:full'] ?? null;

if (!$address) {
    $street = $data['addr:street'] ?? '';
    $housenumber = $data['addr:housenumber'] ?? '';
    if ($street || $housenumber) {
        $address = $street . $housenumber;
    } else {
        $address = '無地址資訊';
    }
}

$feedbackFile = 'data/reports.json';
$feedbackData = file_exists($feedbackFile) ? json_decode(file_get_contents($feedbackFile), true) : [];

$comments = [];
$images = [];
$facilityCount = []; // 記錄每項設施的票數

foreach ($feedbackData as $entry) {
    if (($entry['name'] ?? '') === $name) {

        // 收集評論
        if (!empty($entry['comment'])) {
            $prefix = ($entry['is_anonymous'] ?? 1) ? '匿名' : '使用者';
            $time = $entry['created_at'] ?? '';
            $comments[] = "$prefix（$time）：" . $entry['comment'];
        }

        // 收集圖片
        if (!empty($entry['media_path'])) {
            $images[] = $entry['media_path'];
        }

        // 收集設施票數
        $rawFacilities = $entry['facilities'] ?? [];
        if (is_string($rawFacilities)) {
            $rawFacilities = explode(",", $rawFacilities);
        }

        foreach ($rawFacilities as $code) {
            $code = (string)$code;
            if (!isset($facilityCount[$code])) {
                $facilityCount[$code] = 0;
            }
            $facilityCount[$code]++;
        }
    }
}


$facilityCount = []; // 記錄每項設施的票數

foreach ($feedbackData as $entry) {
    if (($entry['name'] ?? '') === $name) {
        // 統計評論與圖片（保留原本的）
        if (!empty($entry['comment'])) {
            $prefix = ($entry['is_anonymous'] ?? 1) ? '匿名' : '使用者';
            $time = $entry['created_at'] ?? '';
            $comments[] = "$prefix（$time）：" . $entry['comment'];
        }

        if (!empty($entry['media_path'])) {
            $images[] = $entry['media_path'];
        }

        $rawFacilities = $entry['facilities'] ?? [];
        if (is_string($rawFacilities)) {
            $rawFacilities = explode(",", $rawFacilities);
        }

        // 統計設施出現次數
        foreach ($entry['facilities'] ?? [] as $code) {
            $code = (string)$code;
            if (!isset($facilityCount[$code])) {
                $facilityCount[$code] = 0;
            }
            $facilityCount[$code]++;
            echo "<pre>";
            print_r($facilityCount);
            echo "</pre>";
        }
    }
}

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
                    $highlight = $count >= 5 ? 'style="background-color: #f77d4f !important;"' : '';
                    ?>
                    <button <?= $highlight ?>>
                        <img src="search-icon/<?= htmlspecialchars($info['img']) ?>.png">
                        <div class="text"><?= htmlspecialchars($info['label']) ?></div>
                    </button>
                <?php endforeach; ?>
            </div>

        </div>

        <div class="comment-container">
            <h4 class="comment">評論：</h4>
            <ul>
                <?php if (!empty($comments)): ?>
                    <?php foreach ($comments as $c): ?>
                        <li><?= htmlspecialchars($c) ?></li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>目前尚無評論</li>
                <?php endif; ?>
            </ul>
            <div class="comment-photo">
                <?php if (!empty($images)): ?>
                    <?php foreach ($images as $img): ?>
                        <img src="<?= htmlspecialchars($img) ?>" alt="使用者上傳圖片">
                    <?php endforeach; ?>
                <?php else: ?>
                    <span style="font-size: 14px; color: #888;">目前尚無圖片</span>
                <?php endif; ?>
            </div>

        </div>
        <form action="report.php" method="get">
            <input type="hidden" name="place" value="<?= htmlspecialchars($name) ?>">
            <button type="submit" class="addBtn">新增回饋</button>
        </form>
    </div>
</body>

</html>