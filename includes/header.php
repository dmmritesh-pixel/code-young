<?php
require_once __DIR__ . '/config.php';
$page_title = isset($page_title) ? $page_title . ' — ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($page_title); ?></title>
<meta name="description" content="1:1 live online classes for kids in Coding, Math, Science, English, Robotics & more. One child. One mentor. Real attention. Book a FREE trial class today.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>

<!-- Announcement bar -->
<div class="topbar">
  <span>🎓 Summer Camp 2026 is here</span><span class="dot"></span>
  <span>8 live sessions</span><span class="dot"></span>
  <span>1:1 mentor</span><span class="dot"></span>
  <span>limited-time offer</span>
  <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--outline-light btn--sm">Book Your Slot</a>
</div>

<!-- Sticky header / nav -->
<header class="nav" id="top">
  <a class="logo" href="<?php echo BASE_URL; ?>/index.php">
    <span class="logo-mark">CY</span>
    <span><?php echo SITE_NAME; ?></span>
  </a>

  <nav class="navlinks" id="navlinks">
    <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
    <div class="has-drop">
      <a href="<?php echo BASE_URL; ?>/index.php#courses">Courses <span class="caret">▾</span></a>
      <div class="dropdown">
        <?php foreach ($course_categories as $cat): ?>
          <a href="<?php echo BASE_URL; ?>/index.php#courses"><span class="drop-ic"><?php echo $cat['icon']; ?></span> <?php echo htmlspecialchars($cat['name']); ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <a href="<?php echo BASE_URL; ?>/index.php#courses">Summer Camp</a>
    <a href="<?php echo BASE_URL; ?>/index.php#why-us">About Us</a>
    <a href="<?php echo BASE_URL; ?>/index.php#blog">Blogs</a>
  </nav>

  <div class="nav-actions">
    <a href="#" class="btn btn--ghost btn--sm">Login</a>
    <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary btn--sm">Book a FREE Trial</a>
    <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false">
      <i></i><i></i><i></i>
    </button>
  </div>
</header>

<!-- Mobile menu -->
<div class="mobile-menu" id="mobile-menu">
  <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
  <a href="<?php echo BASE_URL; ?>/index.php#courses">Courses</a>
  <a href="<?php echo BASE_URL; ?>/index.php#courses">Summer Camp</a>
  <a href="<?php echo BASE_URL; ?>/index.php#why-us">About Us</a>
  <a href="<?php echo BASE_URL; ?>/index.php#blog">Blogs</a>
  <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary btn--block">Book a FREE Trial</a>
</div>
