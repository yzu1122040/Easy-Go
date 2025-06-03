<?php
header('Content-Type: application/json');

$message_id = $_POST['message_id'] ?? 0;
$text = $_POST['text'] ?? '';

if ($message_id <= 0 || empty($text)) {
  echo json_encode(['success' => false, 'message' => '無效的留言 ID 或回覆內容']);
  exit;
}


$db = new SQLite3('reports.db');


$stmt = $db->prepare("INSERT INTO replies (message_id, text) VALUES (:message_id, :text)");
$stmt->bindValue(':message_id', $message_id, SQLITE3_INTEGER);
$stmt->bindValue(':text', $text, SQLITE3_TEXT);
$result = $stmt->execute();


if ($result) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'message' => '回覆儲存失敗']);
}
?>
