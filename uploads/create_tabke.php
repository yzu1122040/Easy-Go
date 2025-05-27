<?php
//建立一個 SQLite 資料庫檔案 reports.db，建立reports資料表
try {
    $db = new PDO("sqlite:reports.db");

    $db->exec("CREATE TABLE IF NOT EXISTS reports (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        address TEXT NOT NULL,
        facilities TEXT,
        comment TEXT,
        media_path TEXT,
        is_anonymous INTEGER,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    echo "✅ 新的資料表 'reports' 已建立完成！";
} catch (PDOException $e) {
    echo "❌ 建立資料表失敗：" . $e->getMessage();
}
?>
