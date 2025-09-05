<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

// increment views
$inc = db()->prepare('UPDATE videos SET views = views + 1 WHERE id = :id');
$inc->execute([':id' => $id]);

$stmt = db()->prepare('SELECT * FROM videos WHERE id = :id');
$stmt->execute([':id' => $id]);
$video = $stmt->fetch();
if (!$video) { header('Location: index.php'); exit; }

// related (simple: latest others)
$rel = db()->prepare('SELECT * FROM videos WHERE id <> :id ORDER BY created_at DESC LIMIT 8');
$rel->execute([':id' => $id]);
$related = $rel->fetchAll();

include __DIR__ . '/header.php';
?>

<article>
  <video class="video" controls preload="metadata" src="<?php echo 'uploads/' . rawurlencode($video['filename']); ?>"></video>
  <h1 style="margin:12px 0 6px;"><?php echo h($video['title']); ?></h1>
  <div class="muted"><?php echo (int)$video['views']; ?> views • Uploaded <?php echo date('M j, Y', strtotime($video['created_at'])); ?></div>
  <?php if (!empty($video['description'])): ?>
    <p style="white-space:pre-wrap; margin-top:10px;"><?php echo nl2br(h($video['description'])); ?></p>
  <?php endif; ?>
</article>

<section style="margin-top:24px;">
  <h2 style="margin-bottom:12px;">Up next</h2>
  <div class="grid">
    <?php foreach ($related as $v): ?>
      <a class="card" href="watch.php?id=<?php echo (int)$v['id']; ?>">
        <video class="thumb" preload="metadata" src="<?php echo 'uploads/' . rawurlencode($v['filename']); ?>#t=0.1" muted></video>
        <div class="meta">
          <h3 class="title"><?php echo h($v['title']); ?></h3>
          <div class="muted"><?php echo (int)$v['views']; ?> views</div>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
