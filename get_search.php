<?php
$db = new SQLite3('db.db');
$result = $db->query("SELECT DISTINCT keyword FROM search_history ORDER BY created_at DESC LIMIT 8");
$list = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $list[] = $row['keyword'];
}
echo json_encode($list);
?>
