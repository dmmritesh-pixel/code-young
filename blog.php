<?php
$active = 'blog';
$page_title = 'Blog';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <span class="blob blob--1"></span>
  <div class="container center">
    <span class="sec-kicker">✍️ For curious parents</span>
    <h1 class="h-sec h-page">Parenting & Learning <em class="hl">Insights</em></h1>
    <p class="lead center">Practical guides on raising confident, future-ready kids.</p>
  </div>
</section>

<section class="sec">
  <div class="container">
    <div class="grid g3">
      <?php foreach ($blog_posts as $b): ?>
      <article class="card blog-card">
        <div class="blog-img <?php echo $b['tint']; ?>"><span><?php echo $b['icon']; ?></span></div>
        <div class="blog-body">
          <div class="blog-meta"><span class="pill pill--ghost"><?php echo htmlspecialchars($b['category']); ?></span><span class="muted small"><?php echo htmlspecialchars($b['date']); ?></span></div>
          <h3 class="h-card"><?php echo htmlspecialchars($b['title']); ?></h3>
          <p class="muted"><?php echo htmlspecialchars($b['text']); ?></p>
          <a href="#" class="textlink">Read more →</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
