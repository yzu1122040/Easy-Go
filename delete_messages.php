<?php
header('Content-Type: application/json');

$message_id = $_POST['id'] ?? 0;

if ($message_id <= 0) {
  echo json_encode(['success' => false, 'message' => '無效的留言 ID']);
  exit;
}

$db = new SQLite3('reports.db');

$stmt = $db->prepare("DELETE FROM saysomething WHERE id = :id");
$stmt->bindValue(':id', $message_id, SQLITE3_INTEGER);
$result = $stmt->execute();

if ($result) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'message' => '刪除留言失敗']);
}
?>
