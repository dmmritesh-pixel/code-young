<?php
$active = 'about';
$page_title = 'About Us';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <span class="blob blob--1"></span>
  <div class="container center">
    <span class="sec-kicker">💙 Our story</span>
    <h1 class="h-sec h-page">We Believe Every Child Deserves <em class="hl">Real Attention</em></h1>
    <p class="lead center">Classrooms moved online, but children still got lost in the crowd. So we built learning the way it should be — one child, one mentor.</p>
  </div>
</section>

<!-- Mission -->
<section class="sec">
  <div class="container split">
    <div class="mentor-visual">
      <span class="hero-emoji">🌱</span>
      <span class="hero-sub">Helping kids grow since day one</span>
    </div>
    <div>
      <span class="sec-kicker">🎯 Our mission</span>
      <h2 class="h-sec">Unlock Every Child's <em class="hl">Full Potential</em></h2>
      <p class="muted">We started with one simple observation: kids don't fail because they can't learn — they fall behind because nobody notices <em>when</em> they stop understanding. In a 1:1 class, that moment never goes unnoticed.</p>
      <p class="muted mt16">Today, 50,000+ students across 20+ countries learn Coding, Math, Science, English and Robotics with us — each at their own pace, with their own mentor.</p>
      <div class="pill-row">
        <span class="pill">✓ Mastery over marks</span>
        <span class="pill">✓ Curiosity over cramming</span>
        <span class="pill">✓ Confidence over comparison</span>
      </div>
    </div>
  </div>
</section>

<!-- Stats -->
<section class="sec sec--tint">
  <div class="container grid g4">
    <?php foreach ($stats as $s): ?>
    <div class="card card--center stat-card">
      <span class="stat-ic"><?php echo $s['icon']; ?></span>
      <div class="stat-value"><?php echo htmlspecialchars($s['value']); ?></div>
      <p class="muted"><?php echo htmlspecialchars($s['label']); ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Mentors -->
<section class="sec">
  <div class="container split">
    <div>
      <span class="sec-kicker">🧑‍🏫 Our mentors</span>
      <h2 class="h-sec">The Top 1% Teach <em class="hl">Here</em></h2>
      <div class="feature-list">
        <?php foreach ($mentor_points as $m): ?>
        <div class="feature-item"><span class="icon icon--round t2"><?php echo $m['icon']; ?></span><span class="h-card"><?php echo htmlspecialchars($m['title']); ?></span></div>
        <?php endforeach; ?>
      </div>
      <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary mt24">Experience a Class</a>
    </div>
    <div class="mentor-visual">
      <span class="hero-emoji">👨‍🏫</span>
      <span class="hero-sub">Qualified, vetted, passionate mentors</span>
      <div class="hero-chips"><span>IIT/NIT grads</span><span>Certified teachers</span><span>Kid-friendly</span></div>
    </div>
  </div>
</section>

<!-- Why us -->
<section class="sec sec--tint">
  <div class="container">
    <div class="sec-head center"><h2 class="h-sec">What Makes Us <em class="hl">Different</em></h2></div>
    <div class="grid g3">
      <?php foreach ($why_us as $w): ?>
      <div class="card card--row">
        <span class="icon <?php echo $w['tint']; ?>"><?php echo $w['icon']; ?></span>
        <div>
          <h3 class="h-card"><?php echo htmlspecialchars($w['title']); ?></h3>
          <p class="muted"><?php echo htmlspecialchars($w['text']); ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Awards & media -->
<section class="sec">
  <div class="container">
    <div class="center"><div class="kicker">As featured in</div></div>
    <div class="press-row">
      <?php foreach ($press_logos as $p): ?><span class="press-logo"><?php echo htmlspecialchars($p); ?></span><?php endforeach; ?>
    </div>
    <div class="grid g3 mt32">
      <?php foreach ($awards as $a): ?>
      <div class="card card--center">
        <div class="icon icon--round <?php echo $a['tint']; ?>"><?php echo $a['icon']; ?></div>
        <h3 class="h-card"><?php echo htmlspecialchars($a['title']); ?></h3>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="sec sec--tint">
  <div class="container">
    <div class="sec-head center"><h2 class="h-sec">Parents <em class="hl">Trust Us</em></h2></div>
    <div class="grid g3">
      <?php foreach ($testimonials as $t): ?>
      <div class="card testi-card">
        <div class="stars">★★★★★</div>
        <p class="quote">“<?php echo htmlspecialchars($t['quote']); ?>”</p>
        <div class="testi-person">
          <span class="avatar avatar--lg"><?php echo $t['emoji']; ?></span>
          <div>
            <strong><?php echo htmlspecialchars($t['name']); ?></strong>
            <div class="muted small"><?php echo htmlspecialchars($t['meta']); ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
