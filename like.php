<?php
include 'db.php';
header('Content-Type: application/json');
$id = intval($_POST['id'] ?? 0);
if(!$id) { echo json_encode(['ok'=>false,'error'=>'Invalid id']); exit; }
$conn->query("UPDATE posts SET likes = likes + 1 WHERE id={$id}");
$res = $conn->query("SELECT likes FROM posts WHERE id={$id}");
$likes = $res->fetch_assoc()['likes'] ?? 0;
echo json_encode(['ok'=>true,'likes'=>$likes]);
?>