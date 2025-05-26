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
        <div class="buttons">
            <button><img src="search-icon/29.png">
                <div class="text">坡道</div>
            </button>
            <button><img src="search-icon/30.png">
                <div class="text">自動門</div>
            </button>
            <button><img src="search-icon/31.png">
                <div class="text">電梯</div>
            </button>
            <button><img src="search-icon/32.png">
                <div class="text">扶手</div>
            </button>
            <button><img src="search-icon/33.png">
                <div class="text">無障礙廁所</div>
            </button>
            <button><img src="search-icon/34.png">
                <div class="text">無障礙停車場</div>
            </button>
        </div>
        <div class="comment-container">
            <h4 class="comment">評論：</h4>
            <ul>
                <li>匿名1：出入方便</li>
                <li>匿名2：尚可</li>
            </ul>
            <div class="comment-photo">
                <img src="./photo/aboutus1.JPG">
                <img src="./photo/aboutus2.JPG">
                <img src="./photo/aboutus1.JPG">
            </div>
        </div>
        <div class="addBtn-container">
            <button class="addBtn">新增回饋</button>
        </div>
    </div>
</body>

</html>