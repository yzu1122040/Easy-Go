<?php
// 設定回傳格式為 JSON
header('Content-Type: application/json');

// 連接到 SQLite 資料庫
$db = new SQLite3('reports.db');

// 取得來自前端的留言內容與名稱
$text = $_POST['text'] ?? ''; // 留言內容
$name = $_POST['name'] ?? '匿名'; // 留言者名稱（默認為匿名）
$is_anonymous = ($name === '匿名') ? 1 : 0;

// 如果留言內容是空的，返回錯誤
if (trim($text) === '') {
  echo json_encode(['success' => false, 'message' => '留言不能空白']);
  exit;
}

// 將留言插入資料庫
$stmt = $db->prepare("INSERT INTO saysomething (text, name, is_anonymous) VALUES (:text, :name, :anon)");
$stmt->bindValue(':text', $text, SQLITE3_TEXT);
$stmt->bindValue(':name', $name, SQLITE3_TEXT);
$stmt->bindValue(':anon', $is_anonymous, SQLITE3_INTEGER);
$stmt->execute();

// 返回成功的 JSON 回應
echo json_encode(['success' => true]);
?>
