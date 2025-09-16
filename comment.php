<?php
session_start();
include 'db.php';
header('Content-Type: application/json');
if(!isset($_SESSION['user'])) { echo json_encode(['ok'=>false,'error'=>'Login required']); exit; }
$uid = $_SESSION['user']['id'];
$post_id = intval($_POST['post_id'] ?? 0);
$comment = $conn->real_escape_string($_POST['comment'] ?? '');
if(!$post_id || !$comment) { echo json_encode(['ok'=>false,'error'=>'Invalid']); exit; }
$stmt = $conn->prepare("INSERT INTO comments (post_id,user_id,comment,created_at) VALUES (?,?,?,NOW())");
$stmt->bind_param('iis',$post_id,$uid,$comment);
$stmt->execute();
echo json_encode(['ok'=>true,'username'=>$_SESSION['user']['username'],'comment'=>$comment]);
?>