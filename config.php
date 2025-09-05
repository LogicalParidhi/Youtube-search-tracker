<?php
// Update these for your MySQL server
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'youtube_clone');
define('DB_USER', 'root');
define('DB_PASS', '');

// Where to store uploaded videos (ensure this folder is writable)
define('UPLOAD_DIR', __DIR__ . '/uploads');

// Max upload size (bytes) - ensure php.ini post_max_size/upload_max_filesize allow this
define('MAX_UPLOAD_BYTES', 1024 * 1024 * 1024); // 100MB
