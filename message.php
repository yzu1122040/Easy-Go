<?php
header('Content-Type: application/json; charset=utf-8');

// 開啟資料庫
$db = new SQLite3('reports.db');

// 新增留言
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 新增留言
    if (isset($_POST['text']) && isset($_POST['name'])) {
        $stmt = $db->prepare("INSERT INTO saysomething (text, name) VALUES (:text, :name)");
        $stmt->bindValue(':text', $_POST['text'], SQLITE3_TEXT);
        $stmt->bindValue(':name', $_POST['name'], SQLITE3_TEXT);
        $stmt->execute();
        echo json_encode(['success' => true]);
        exit;
    }

    // 刪除留言
    if (isset($_POST['delete_id'])) {
        $id = intval($_POST['delete_id']);
        // 原本是 DELETE，現在改成 UPDATE
        $stmt = $db->prepare("UPDATE saysomething SET is_deleted = 1 WHERE id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->execute();

        // 同時軟刪除對應回覆（如果你也想保留回覆的話，也可以這樣做）


        // 同時刪掉對應回覆
        $stmt2 = $db->prepare("DELETE FROM replies WHERE saysomething_id = :id");
        $stmt2->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt2->execute();

        echo json_encode(['success' => true]);
        exit;
    }

    // 新增回覆
    if (isset($_POST['reply_text']) && isset($_POST['message_id'])) {
        $stmt = $db->prepare("INSERT INTO replies (reply_text, replier_name, saysomething_id) VALUES (:text, :name, :sid)");
        $stmt->bindValue(':text', $_POST['reply_text'], SQLITE3_TEXT);
        $stmt->bindValue(':name', '匿名', SQLITE3_TEXT);  // 如需前端傳入名字可調整
        $stmt->bindValue(':sid', intval($_POST['message_id']), SQLITE3_INTEGER);
        $stmt->execute();

        echo json_encode(['success' => true]);
        exit;
    }

}

// 取得留言 + 回覆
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

    // 查詢對應的回覆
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