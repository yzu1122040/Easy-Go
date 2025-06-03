<?php
header('Content-Type: application/json');

$db = new SQLite3('reports.db');
$result = $db->query("SELECT * FROM saysomething ORDER BY created_at DESC");
$messages = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
  $replies = [];
  $replyResult = $db->query("SELECT * FROM replies WHERE message_id = " . $row['id'] . " ORDER BY created_at DESC");
  while ($reply = $replyResult->fetchArray(SQLITE3_ASSOC)) {
    $replies[] = $reply;
  }
  
  $row['replies'] = $replies;
  $messages[] = $row;
}

echo json_encode($messages);  
?>
