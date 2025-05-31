<?php
header('Content-Type: application/json');

// 連接到 SQLite 資料庫
$db = new SQLite3('reports.db');

// 查詢所有留言
$result = $db->query("SELECT * FROM saysomething ORDER BY created_at DESC");

$messages = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
  // 查詢回覆
  $replies = [];
  $replyResult = $db->query("SELECT * FROM replies WHERE message_id = " . $row['id'] . " ORDER BY created_at DESC");
  while ($reply = $replyResult->fetchArray(SQLITE3_ASSOC)) {
    $replies[] = $reply;
  }
  
  // 將留言和回覆一起存入 $messages 陣列
  $row['replies'] = $replies;
  $messages[] = $row;
}

echo json_encode($messages);  // 回傳留言和回覆資料
?>
