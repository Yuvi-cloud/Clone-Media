<?php
session_start();
include 'db.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u = $conn->real_escape_string($_POST['username']);
  $res = $conn->query("SELECT * FROM users WHERE username='{$u}' LIMIT 1");
  if($res->num_rows){
    $row = $res->fetch_assoc();
    if(password_verify($_POST['password'],$row['password'])){
      $_SESSION['user'] = ['id'=>$row['id'],'username'=>$row['username']];
      header('Location: index.php'); exit;
    } else $msg='Invalid credentials';
  } else $msg='Invalid credentials';
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container py-4"><h3>Login</h3><?php if($msg) echo '<div class="alert alert-danger">'.$msg.'</div>'; ?>
<form method="post">
  <div class="mb-3"><input name="username" class="form-control" required placeholder="Username"></div>
  <div class="mb-3"><input name="password" type="password" class="form-control" required placeholder="Password"></div>
  <button class="btn btn-primary">Login</button>
</form></div></body></html>
