<?php
header('Content-Type: application/json');

$dbFile = 'reports.db';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 從資料表讀取資料（假設資料表叫 locations）
    $stmt = $pdo->query("SELECT id, name, latitude, longitude, address FROM locations");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 將資料轉成 GeoJSON 格式（mapbox.js 常用格式）
    $features = [];
    foreach ($rows as $row) {
        $features[] = [
            "type" => "Feature",
            "geometry" => [
                "type" => "Point",
                "coordinates" => [(float)$row['longitude'], (float)$row['latitude']]
            ],
            "properties" => [
                "id" => $row['id'],
                "name" => $row['name'],
                "address" => $row['address']
            ]
        ];
    }

    $geojson = [
        "type" => "FeatureCollection",
        "features" => $features
    ];

    echo json_encode($geojson);

} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
