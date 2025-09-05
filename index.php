<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
include __DIR__ . '/header.php';

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$total = db()->query('SELECT COUNT(*) AS c FROM videos')->fetch()['c'] ?? 0;

$stmt = db()->prepare('SELECT * FROM videos ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$videos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YouTube Clone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- Header --> 
  <main class="d-flex">
    <!-- Sidebar -->
    <aside class="sidebar p-3 border-end">
      <ul class="nav flex-column">
        <li><a class="nav-link" href="#">🏠 Home</a></li>
        <li><a class="nav-link" href="#">🔥 Trending</a></li>
        <li><a class="nav-link" href="#">🎬 Shorts</a></li>
        <li><a class="nav-link" href="#">📺 Subscriptions</a></li>
        <li><a class="nav-link" href="#">⏱️ History</a></li>
      </ul>
    </aside>

    <!-- Main Content -->
    <div class="flex-grow-1 p-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4">Latest Videos</h1>
        <span class="badge bg-dark"><?php echo (int)$total; ?> total</span>
      </div>

      <!-- Video Grid -->
 <div class="row g-3">
  <?php foreach ($videos as $v): ?>
    <div class="col-md-3 col-sm-6" style="display:flex;">
      <a href="watch.php?id=<?php echo (int)$v['id']; ?>" 
         style="text-decoration:none; color:#000; width:100%; display:flex; flex-direction:column; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.1); transition: transform 0.2s ease;">
        
        <video preload="metadata" muted 
               src="<?php echo 'uploads/' . rawurlencode($v['filename']); ?>#t=0.1" 
               style="width:100%; height:160px; object-fit:cover; flex-shrink:0;"></video>
        
        <div style="padding:10px; flex-grow:1; display:flex; flex-direction:column; justify-content:space-between;">
          <h6 style="font-size:16px; margin:0 0 5px; line-height:1.3em; max-height:2.6em; overflow:hidden; text-overflow:ellipsis;">
            <?php echo h($v['title']); ?>
          </h6>
          <p style="margin:0; font-size:13px; color:#666;">
            <?php echo (int)$v['views']; ?> views • <?php echo date('M j, Y', strtotime($v['created_at'])); ?>
          </p>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>


      <!-- Pagination -->
      <?php
      $totalPages = max(1, (int)ceil($total / $perPage));
      if ($totalPages > 1): ?>
        <nav class="mt-4">
          <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
              <li class="page-item"><a class="page-link" href="?page=<?php echo $page - 1; ?>">&larr; Prev</a></li>
            <?php endif; ?>
            <li class="page-item disabled"><span class="page-link">Page <?php echo $page; ?> of <?php echo $totalPages; ?></span></li>
            <?php if ($page < $totalPages): ?>
              <li class="page-item"><a class="page-link" href="?page=<?php echo $page + 1; ?>">Next &rarr;</a></li>
            <?php endif; ?>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>

<?php include __DIR__ . '/footer.php'; ?>
