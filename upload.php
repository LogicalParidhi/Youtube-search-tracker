<?php
require_once __DIR__ . '/_bootstrap.php'; // loads db.php, helpers.php, current_user()
$u = current_user();

$errors = [];
$okMsg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') $errors[] = 'Title is required.';
    if (!isset($_FILES['video']) || $_FILES['video']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Please choose a video file.';
    }

    if (!$errors && isset($_FILES['video'])) {
        $f = $_FILES['video'];

        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload failed with error code: ' . (int)$f['error'];
        } elseif ($f['size'] > MAX_UPLOAD_BYTES) {
            $errors[] = 'File is too large. Max ' . round(MAX_UPLOAD_BYTES / (1024*1024)) . 'MB.';
        } else {
            // Validate MIME type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($f['tmp_name']) ?: 'application/octet-stream';
            $allowed = allowed_video_mimes();
            if (!array_key_exists($mime, $allowed)) {
                $errors[] = 'Unsupported video format: ' . h($mime);
            } else {
                ensure_upload_dir();
                $ext = $allowed[$mime];
                $safeName = bin2hex(random_bytes(16)) . '.' . $ext;
                $dest = UPLOAD_DIR . '/' . $safeName;

                if (!move_uploaded_file($f['tmp_name'], $dest)) {
                    $errors[] = 'Failed to store uploaded file.';
                } else {
                    $stmt = db()->prepare('INSERT INTO videos (title, description, filename, original_name, mime) VALUES (:title, :description, :filename, :original_name, :mime)');
                    $stmt->execute([
                        ':title' => $title,
                        ':description' => $description,
                        ':filename' => $safeName,
                        ':original_name' => $f['name'],
                        ':mime' => $mime,
                    ]);
                    $okMsg = 'Upload successful! <a class="btn btn-sm btn-primary" href="watch.php?id=' . (int)db()->lastInsertId() . '">View video</a>';
                }
            }
        }
    }
}

include __DIR__ . '/header.php';
?>

<div class="container py-4" style="max-width:600px;">
    <h1 class="mb-3">Upload a video</h1>

    <?php if ($errors): ?>
        <div class="card p-3 mb-3 border-start border-danger">
            <strong>There were problems:</strong>
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo h($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($okMsg): ?>
        <div class="card p-3 mb-3 border-start border-success">
            <?php echo $okMsg; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input id="title" name="title" type="text" class="form-control" maxlength="255" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description (optional)</label>
            <textarea id="description" name="description" rows="4" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label for="video" class="form-label">Video file (MP4/WebM/OGG/MOV, max <?php echo round(MAX_UPLOAD_BYTES / (1024*1024*1024)); ?>GB)</label>
            <input id="video" name="video" type="file" class="form-control" accept="video/mp4,video/webm,video/ogg,video/quicktime" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>

<?php include __DIR__ . '/footer.php'; ?>
