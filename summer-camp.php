<?php
$active = 'camp';
$page_title = 'Summer Camp 2026';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--camp">
  <span class="blob blob--1"></span>
  <span class="doodle doodle--star">☀️</span>
  <div class="container center">
    <span class="hero-badge">⏳ Limited seats · Summer 2026</span>
    <h1 class="h-sec h-page">Summer Camp 2026 — Learn, Build & <em class="hl">Have Fun</em> ☀️</h1>
    <p class="lead center">8 live 1:1 sessions. Real projects. A certificate to show off. The most productive summer your child will ever have.</p>
    <div class="btn-row btn-row--center">
      <a href="<?php echo BASE_URL; ?>/book-trial.php?course=<?php echo urlencode('Coding for Kids'); ?>" class="btn btn--primary btn--lg">Book Your Slot</a>
      <a href="#camp-tracks" class="btn btn--ghost btn--lg">See Camp Tracks</a>
    </div>
  </div>
</section>

<!-- Highlights -->
<section class="sec">
  <div class="container">
    <div class="grid g4">
      <?php foreach ($camp_highlights as $h): ?>
      <div class="card card--center">
        <div class="icon icon--round <?php echo $h['tint']; ?>"><?php echo $h['icon']; ?></div>
        <h3 class="h-card"><?php echo htmlspecialchars($h['title']); ?></h3>
        <p class="muted small"><?php echo htmlspecialchars($h['text']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Camp tracks -->
<section class="sec sec--tint" id="camp-tracks">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">🏕️ Pick a track</span>
      <h2 class="h-sec">Three Exciting <em class="hl">Camp Tracks</em></h2>
    </div>
    <div class="grid g3">
      <?php foreach ($camp_tracks as $t): ?>
      <div class="card course-card">
        <div class="course-img <?php echo $t['tint']; ?>"><span><?php echo $t['icon']; ?></span></div>
        <span class="pill pill--ghost"><?php echo htmlspecialchars($t['age']); ?></span>
        <h3 class="h-card"><?php echo htmlspecialchars($t['name']); ?></h3>
        <p class="muted"><?php echo htmlspecialchars($t['desc']); ?></p>
        <ul class="check-list">
          <li>8 live 1:1 sessions</li>
          <li>Project demo day for parents</li>
          <li>Camp certificate</li>
        </ul>
        <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary btn--block">Reserve a Seat</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- How camp works -->
<section class="sec">
  <div class="container">
    <div class="sec-head center"><h2 class="h-sec">How the Camp <em class="hl">Works</em></h2></div>
    <div class="steps">
      <div class="step">
        <div class="step-num"><span>🎯</span><em>1</em></div>
        <h3 class="h-card">Pick a track & slot</h3>
        <p class="muted">Choose the camp that excites your child.</p>
      </div>
      <div class="step-arrow">→</div>
      <div class="step">
        <div class="step-num"><span>🎥</span><em>2</em></div>
        <h3 class="h-card">8 live 1:1 sessions</h3>
        <p class="muted">One hour a day with a personal mentor.</p>
      </div>
      <div class="step-arrow">→</div>
      <div class="step">
        <div class="step-num"><span>🏆</span><em>3</em></div>
        <h3 class="h-card">Demo day + certificate</h3>
        <p class="muted">Your child presents their project to the family.</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
