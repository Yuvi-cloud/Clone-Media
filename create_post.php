<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
$uid = $_SESSION['user']['id'];
$content = $conn->real_escape_string($_POST['content']);
$imgPath = null;
if(isset($_FILES['image']) && $_FILES['image']['error']===0){
  $u = $_FILES['image'];
  $ext = pathinfo($u['name'], PATHINFO_EXTENSION);
  $destDir = 'uploads';
  if(!is_dir($destDir)) mkdir($destDir,0755,true);
  $fn = uniqid('img_').'.'.($ext?:'jpg');
  move_uploaded_file($u['tmp_name'], $destDir.'/'.$fn);
  $imgPath = $fn;
}
$stmt = $conn->prepare("INSERT INTO posts (user_id,content,image_path,created_at,likes) VALUES (?,?,?,?,0)");
$now = date('Y-m-d H:i:s');
$stmt->bind_param('isss', $uid, $content, $imgPath, $now);
$stmt->execute();
header('Location: index.php'); exit;
?>