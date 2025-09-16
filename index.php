<?php
session_start();
include 'db.php';
// fetch posts
$posts = $conn->query("SELECT p.*, u.username FROM posts p LEFT JOIN users u ON u.id=p.user_id ORDER BY p.created_at DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Social Media Mini</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body{background:#f4f6f9}
  .post-card{transition:box-shadow .15s}
  .post-card:hover{box-shadow:0 8px 30px rgba(2,6,23,0.08)}
</style>
</head><body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center">
    <h3>Mini Social</h3>
    <div>
      <?php if(isset($_SESSION['user'])): ?>
        <span class="me-2">Hi, <?=htmlspecialchars($_SESSION['user']['username'])?></span>
        <a href="logout.php" class="btn btn-sm btn-outline-secondary">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-sm btn-primary">Login</a>
        <a href="register.php" class="btn btn-sm btn-outline-primary">Register</a>
      <?php endif; ?>
    </div>
  </div>

  <?php if(isset($_SESSION['user'])): ?>
    <div class="card my-3 p-3">
      <form action="create_post.php" method="post" enctype="multipart/form-data">
        <div class="mb-2"><textarea name="content" class="form-control" placeholder="What's happening?" required></textarea></div>
        <div class="d-flex gap-2">
          <input type="file" name="image" accept="image/*" class="form-control form-control-sm" style="max-width:260px">
          <button class="btn btn-primary btn-sm">Post</button>
        </div>
      </form>
    </div>
  <?php endif; ?>

  <?php while($p = $posts->fetch_assoc()): ?>
    <div class="card post-card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div><strong><?=htmlspecialchars($p['username']?:'Unknown')?></strong><div class="text-muted small"><?= $p['created_at'] ?></div></div>
          <div>
            <a href="#" class="btn btn-sm btn-outline-secondary like-btn" data-id="<?= $p['id'] ?>">Like (<span class="like-count"><?= $p['likes'] ?></span>)</a>
          </div>
        </div>
        <p class="mt-2"><?=nl2br(htmlspecialchars($p['content']))?></p>
        <?php if($p['image_path']): ?>
          <img src="uploads/<?=htmlspecialchars($p['image_path'])?>" style="max-width:100%;border-radius:6px" alt="">
        <?php endif; ?>

        <div class="mt-2">
          <form class="comment-form" data-id="<?= $p['id'] ?>">
            <input name="comment" class="form-control form-control-sm" placeholder="Add a comment" required>
          </form>
          <div class="mt-2 comments" data-id="<?= $p['id'] ?>">
            <?php
            $cRes = $conn->query("SELECT c.*, u.username FROM comments c LEFT JOIN users u ON u.id=c.user_id WHERE c.post_id={$p['id']} ORDER BY c.created_at ASC");
            while($c = $cRes->fetch_assoc()):
            ?>
              <div class="small"><strong><?=htmlspecialchars($c['username'])?></strong>: <?=htmlspecialchars($c['comment'])?></div>
            <?php endwhile; ?>
          </div>
        </div>

      </div>
    </div>
  <?php endwhile; ?>

</div>

<script>
// AJAX for like and comment
document.querySelectorAll('.like-btn').forEach(btn=>{
  btn.addEventListener('click', async (e)=>{
    e.preventDefault();
    const id = btn.dataset.id;
    const res = await fetch('like.php', {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'id='+id});
    const j = await res.json();
    if(j.ok){
      btn.querySelector('.like-count').textContent = j.likes;
    } else alert(j.error || 'Failed');
  });
});

document.querySelectorAll('.comment-form').forEach(form=>{
  form.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const id = form.dataset.id;
    const input = form.querySelector('input[name=comment]');
    const body = 'post_id='+id+'&comment='+encodeURIComponent(input.value);
    const res = await fetch('comment.php', {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body});
    const j = await res.json();
    if(j.ok){
      const list = document.querySelector('.comments[data-id="'+id+'"]');
      const div = document.createElement('div');
      div.className='small';
      div.innerHTML = '<strong>'+j.username+'</strong>: '+j.comment;
      list.appendChild(div);
      input.value='';
    } else alert(j.error || 'Failed');
  });
});
</script>
</body></html>
