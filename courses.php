<?php
$active = 'courses';
$page_title = 'Courses for Kids';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <span class="blob blob--1"></span>
  <div class="container center">
    <span class="sec-kicker">📚 All courses</span>
    <h1 class="h-sec h-page">Online Courses for Kids of <em class="hl">All Age Groups</em></h1>
    <p class="lead center">Live 1:1 classes in every subject — pick one, book a free trial, and see the difference.</p>
  </div>
</section>

<!-- Category quick-nav -->
<section class="sec sec--tight">
  <div class="container">
    <div class="grid g6 cat-strip">
      <?php foreach ($course_categories as $cat): ?>
      <div class="card card--center cat-card <?php echo $cat['tint']; ?>-border">
        <div class="icon icon--round <?php echo $cat['tint']; ?>"><?php echo $cat['icon']; ?></div>
        <h3 class="h-card"><?php echo htmlspecialchars($cat['name']); ?></h3>
        <p class="muted small"><?php echo htmlspecialchars($cat['blurb']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- All courses -->
<section class="sec sec--tint">
  <div class="container">
    <div class="sec-head center">
      <h2 class="h-sec">Choose Your Child's <em class="hl">Course</em></h2>
    </div>
    <div class="grid g3">
      <?php foreach ($courses as $c): ?>
      <div class="card course-card">
        <div class="course-img <?php echo $c['tint']; ?>">
          <span><?php echo $c['icon']; ?></span>
          <?php if ($c['tag']): ?><span class="ribbon"><?php echo htmlspecialchars($c['tag']); ?></span><?php endif; ?>
        </div>
        <div class="course-meta">
          <span class="pill pill--ghost"><?php echo htmlspecialchars($c['age']); ?></span>
          <span class="price"><?php echo htmlspecialchars($c['price']); ?></span>
        </div>
        <h3 class="h-card"><?php echo htmlspecialchars($c['title']); ?></h3>
        <p class="muted"><?php echo htmlspecialchars($c['text']); ?></p>
        <ul class="check-list">
          <li>Live 1:1 classes with expert mentor</li>
          <li>Hands-on projects every level</li>
          <li>Certificate on completion</li>
        </ul>
        <div class="btn-row">
          <a href="<?php echo BASE_URL; ?>/book-trial.php?course=<?php echo urlencode($c['title']); ?>" class="btn btn--primary btn--block">Book FREE Trial</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Age paths -->
<section class="sec">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">🧭 Not sure where to start?</span>
      <h2 class="h-sec">Find the Right Path by <em class="hl">Age</em></h2>
    </div>
    <div class="grid g3">
      <?php foreach ($learning_paths as $lp): ?>
      <div class="card path-card">
        <div class="path-head <?php echo $lp['tint']; ?>">
          <span class="path-ic"><?php echo $lp['icon']; ?></span>
          <div>
            <div class="path-age"><?php echo htmlspecialchars($lp['age']); ?></div>
            <h3 class="h-card"><?php echo htmlspecialchars($lp['name']); ?></h3>
          </div>
        </div>
        <ul class="check-list">
          <?php foreach ($lp['points'] as $pt): ?><li><?php echo htmlspecialchars($pt); ?></li><?php endforeach; ?>
        </ul>
        <a href="<?php echo BASE_URL; ?>/book-trial.php" class="textlink">Book a trial for this age →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="sec sec--tint">
  <div class="container">
    <div class="sec-head center"><h2 class="h-sec">Course <em class="hl">FAQs</em></h2></div>
    <div class="faq">
      <?php foreach ($faqs as $i => $f): ?>
      <details<?php echo $i === 0 ? ' open' : ''; ?>>
        <summary><?php echo htmlspecialchars($f['q']); ?> <span class="pm">+</span></summary>
        <div class="ans"><?php echo htmlspecialchars($f['a']); ?></div>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
