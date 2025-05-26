<?php
try {
    $db = new PDO("sqlite:reports.db");

    // 建立 reports 資料表（如果尚未存在）
    $db->exec("CREATE TABLE IF NOT EXISTS reports (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        address TEXT NOT NULL,
        facilities TEXT,
        experience TEXT,
        media_path TEXT,
        is_anonymous INTEGER,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    echo "✅ 資料表 'reports' 已建立完成！";
} catch (PDOException $e) {
    echo "❌ 建立資料表失敗：" . $e->getMessage();
}
?>