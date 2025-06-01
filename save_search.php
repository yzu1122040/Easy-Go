<?php
$db = new SQLite3('db.db');
$data = json_decode(file_get_contents("php://input"), true);
$keyword = trim($data['keyword'] ?? '');

if ($keyword !== '') {
    $stmt = $db->prepare("INSERT INTO search_history (keyword) VALUES (:keyword)");
    $stmt->bindValue(':keyword', $keyword, SQLITE3_TEXT);
    $stmt->execute();
}

echo json_encode(['success' => true]);
?>
