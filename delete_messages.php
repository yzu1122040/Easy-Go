<?php
// 設定回傳格式為 JSON
header('Content-Type: application/json');

// 取得傳來的留言 ID
$message_id = $_POST['id'] ?? 0;

// 檢查 ID 是否有效
if ($message_id <= 0) {
  echo json_encode(['success' => false, 'message' => '無效的留言 ID']);
  exit;
}

// 連接到 SQLite 資料庫
$db = new SQLite3('reports.db');

// 刪除留言
$stmt = $db->prepare("DELETE FROM saysomething WHERE id = :id");
$stmt->bindValue(':id', $message_id, SQLITE3_INTEGER);
$result = $stmt->execute();

// 返回結果
if ($result) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'message' => '刪除留言失敗']);
}
?>
