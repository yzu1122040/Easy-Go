<?php
header('Content-Type: application/json');


$db = new SQLite3('reports.db');
$text = $_POST['text'] ?? ''; 
$name = $_POST['name'] ?? '匿名'; 
$is_anonymous = ($name === '匿名') ? 1 : 0;


if (trim($text) === '') {
  echo json_encode(['success' => false, 'message' => '留言不能空白']);
  exit;
}


$stmt = $db->prepare("INSERT INTO saysomething (text, name, is_anonymous) VALUES (:text, :name, :anon)");
$stmt->bindValue(':text', $text, SQLITE3_TEXT);
$stmt->bindValue(':name', $name, SQLITE3_TEXT);
$stmt->bindValue(':anon', $is_anonymous, SQLITE3_INTEGER);
$stmt->execute();


echo json_encode(['success' => true]);
?>
