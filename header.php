<?php
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>YouTube Clone (PHP)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root { --bg:#0f0f0f; --fg:#f5f5f5; --muted:#c7c7c7; --card:#1a1a1a; --primary:#e11d48; }
    * { box-sizing: border-box; }
    body { margin:0; background:var(--bg); color:var(--fg); font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
    a { color: inherit; text-decoration: none; }
    header { background:#111; border-bottom:1px solid #222; }
    .container { width: 100%; max-width: 1100px; margin: 0 auto; padding: 16px; }
    .brand { display:flex; align-items:center; gap:10px; font-weight:700; }
    .brand .dot { width:10px; height:10px; border-radius:9999px; background:var(--primary); display:inline-block; }
    nav a { margin-right:16px; color: var(--muted); }
    nav a.active, nav a:hover { color: var(--fg); }
    .grid { display:grid; gap:16px; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); }
    .card { background:var(--card); border:1px solid #222; border-radius:10px; overflow:hidden; }
    .thumb { aspect-ratio: 16/9; background:#000; display:block; width:100%; }
    .meta { padding:12px; }
    .title { font-weight:600; line-height:1.3; margin:0 0 6px; }
    .muted { color:var(--muted); font-size:14px; }
    .stack { display:flex; align-items:center; justify-content:space-between; gap:16px; }
    .btn { display:inline-block; background:var(--primary); color:white; padding:10px 14px; border-radius:8px; font-weight:600; }
    .btn:hover { filter: brightness(1.05); }
    form .field { display:flex; flex-direction:column; gap:6px; margin-bottom:12px; }
    input[type="text"], textarea, input[type="file"] {
      background:#121212; color:var(--fg); border:1px solid #333; border-radius:8px; padding:10px;
    }
    .video { width:100%; max-height:70vh; background:#000; border-radius:10px; }
    .pill { display:inline-block; padding:4px 8px; background:#222; border:1px solid #333; border-radius:999px; font-size:12px; color:var(--muted); }
    footer { color:var(--muted); padding:24px 0; border-top:1px solid #222; margin-top:24px; }
  </style>
</head>
<body>
<header>

 <header class="header d-flex justify-content-between align-items-center p-2 border-bottom">
    <div class="d-flex align-items-center">
      <button class="btn btn-light me-2"><i class="fa fa-bars"></i></button>
      <div class="brand">
      <span class="dot"></span>
      <a href="index.php" aria-label="Home">YouTube Clone</a>
    </div>
    </div>
    <div class="search-box d-flex">
      <input type="text" class="form-control" placeholder="Search">
      <button class="btn btn-danger"><i class="fa fa-search"></i></button>
    </div>
    <div>
      <nav>
      <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='index.php'?'active':'';?>">Home</a>
      <a href="upload.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='upload.php'?'active':'';?>">Upload</a>
    </nav>
    </div>
  </header>
    
    
</header>
<main class="container" style="padding-top:16px;">