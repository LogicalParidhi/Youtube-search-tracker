# TubeLite - PHP YouTube Clone (MVP)

A minimal PHP + MySQL video site with:
- Upload page (MP4/WebM/OGG/MOV with MIME validation)
- Home page listing videos with pagination
- Watch page that increments views
- Hardened uploads folder

Requirements
- PHP 8+
- MySQL/MariaDB
- Apache or Nginx with PHP-FPM
- Writable `uploads/` directory for the web server user

Setup
1) Create a database (e.g., `youtube_clone`) and import `db.sql`.
2) Update `config.php` with your DB credentials.
3) Ensure `uploads/` is writable (e.g., `www-data`).
4) On Apache: `.htaccess` inside `uploads/` disables script execution. For Nginx, use a location block to do the same.
5) Visit `upload.php` to add a video, then `index.php` to browse.

Notes
- Make sure `upload_max_filesize` and `post_max_size` in php.ini are >= your configured `MAX_UPLOAD_BYTES`.
- This demo does not transcode; it stores the uploaded file as-is.
- Next steps: auth, search, comments, likes, thumbnails, and HLS/DASH via FFmpeg.
