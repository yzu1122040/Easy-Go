<?php
// 連接資料庫（檔名可自行更改）
$db = new SQLite3('db.db');

// 建立 search_history 資料表
$sql = "CREATE TABLE IF NOT EXISTS search_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    keyword TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";

if ($db->exec($sql)) {
    echo "✅ 資料表建立成功";
} else {
    echo "❌ 建立失敗：" . $db->lastErrorMsg();
}
?>
