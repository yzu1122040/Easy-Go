<?php
header('Content-Type: application/json');

// 取得留言 ID 和回覆內容
$message_id = $_POST['message_id'] ?? 0;
$text = $_POST['text'] ?? '';

// 檢查 ID 和回覆內容是否有效
if ($message_id <= 0 || empty($text)) {
  echo json_encode(['success' => false, 'message' => '無效的留言 ID 或回覆內容']);
  exit;
}

// 連接到 SQLite 資料庫
$db = new SQLite3('reports.db');

// 插入回覆資料
$stmt = $db->prepare("INSERT INTO replies (message_id, text) VALUES (:message_id, :text)");
$stmt->bindValue(':message_id', $message_id, SQLITE3_INTEGER);
$stmt->bindValue(':text', $text, SQLITE3_TEXT);
$result = $stmt->execute();

// 返回結果
if ($result) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'message' => '回覆儲存失敗']);
}
?>
