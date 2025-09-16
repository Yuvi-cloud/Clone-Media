<?php
session_start();
include 'db.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u = $conn->real_escape_string($_POST['username']);
  $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $stmt = $conn->prepare("INSERT INTO users (username,password,created_at) VALUES (?,?,NOW())");
  $stmt->bind_param('ss',$u,$p);
  if($stmt->execute()){
    $_SESSION['user'] = ['id'=>$stmt->insert_id,'username'=>$u];
    header('Location: index.php'); exit;
  } else $msg='Registration failed (maybe username exists)';
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container py-4"><h3>Register</h3><?php if($msg) echo '<div class="alert alert-danger">'.$msg.'</div>'; ?>
<form method="post">
  <div class="mb-3"><input name="username" class="form-control" required placeholder="Username"></div>
  <div class="mb-3"><input name="password" type="password" class="form-control" required placeholder="Password"></div>
  <button class="btn btn-primary">Create Account</button>
</form></div></body></html>
