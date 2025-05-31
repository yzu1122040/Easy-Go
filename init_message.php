<?php
$db = new SQLite3('reports.db');
$db->exec("ALTER TABLE saysomething ADD COLUMN is_deleted INTEGER DEFAULT 0");
echo "欄位新增完成";
