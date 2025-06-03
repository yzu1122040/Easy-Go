<?php
header('Content-Type: application/json; charset=utf-8');

$db = new SQLite3('reports.db');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['text']) && isset($_POST['name'])) {
        $stmt = $db->prepare("INSERT INTO saysomething (text, name) VALUES (:text, :name)");
        $stmt->bindValue(':text', $_POST['text'], SQLITE3_TEXT);
        $stmt->bindValue(':name', $_POST['name'], SQLITE3_TEXT);
        $stmt->execute();
        echo json_encode(['success' => true]);
        exit;
    }

   
    if (isset($_POST['delete_id'])) {
        $id = intval($_POST['delete_id']);
        
        $stmt = $db->prepare("UPDATE saysomething SET is_deleted = 1 WHERE id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->execute();

       


        $stmt2 = $db->prepare("DELETE FROM replies WHERE saysomething_id = :id");
        $stmt2->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt2->execute();

        echo json_encode(['success' => true]);
        exit;
    }

   
    if (isset($_POST['reply_text']) && isset($_POST['message_id'])) {
        $stmt = $db->prepare("INSERT INTO replies (reply_text, replier_name, saysomething_id) VALUES (:text, :name, :sid)");
        $stmt->bindValue(':text', $_POST['reply_text'], SQLITE3_TEXT);
        $stmt->bindValue(':name', '匿名', SQLITE3_TEXT); 
        $stmt->bindValue(':sid', intval($_POST['message_id']), SQLITE3_INTEGER);
        $stmt->execute();

        echo json_encode(['success' => true]);
        exit;
    }

}


$messages = [];
$results = $db->query("SELECT * FROM saysomething WHERE is_deleted = 0 ORDER BY created_at DESC");

while ($row = $results->fetchArray(SQLITE3_ASSOC)) {
    $msg = [
        'id' => $row['id'],
        'text' => $row['text'],
        'name' => $row['name'],
        'created_at' => $row['created_at'],
        'replies' => []
    ];

   
    $replyStmt = $db->prepare("SELECT * FROM replies WHERE saysomething_id = :mid ORDER BY created_at ASC");
    $replyStmt->bindValue(':mid', $row['id'], SQLITE3_INTEGER);
    $replyResults = $replyStmt->execute();
    while ($reply = $replyResults->fetchArray(SQLITE3_ASSOC)) {
        $msg['replies'][] = [
            'text' => $reply['reply_text'],
            'replier_name' => $reply['replier_name'],
            'created_at' => $reply['created_at']
        ];
    }

    $messages[] = $msg;
}

echo json_encode($messages);
?>