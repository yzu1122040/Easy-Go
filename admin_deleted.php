<?php
$db = new SQLite3('reports.db');

$results = $db->query("SELECT * FROM saysomething WHERE is_deleted = 1 ORDER BY created_at DESC");

echo "<h2>被刪除留言列表</h2>";
while ($row = $results->fetchArray(SQLITE3_ASSOC)) {
    echo "<p><strong>{$row['name']}</strong> 說：{$row['text']}<br>時間：{$row['created_at']}</p><hr>";
}
