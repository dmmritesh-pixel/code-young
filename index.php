<?php
$active = 'home';
require_once __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero">
  <span class="blob blob--1"></span>
  <span class="blob blob--2"></span>
  <span class="doodle doodle--star">✦</span>
  <span class="doodle doodle--spark">✶</span>
  <div class="container split split--wide-left hero-inner">
    <div class="hero-copy">
      <span class="hero-badge">🎉 Trusted by 50,000+ parents</span>
      <h1>1:1 Live Learning for Your Child's <em>Full Potential</em></h1>
      <p class="lead">One child. One mentor. Real attention. Clear progress — in Coding, Math, Science & more.</p>
      <div class="btn-row">
        <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary btn--lg">Book a FREE Trial Class</a>
        <a href="<?php echo BASE_URL; ?>/courses.php" class="btn btn--ghost btn--lg">Explore Courses</a>
      </div>
      <div class="trust-row">
        <div class="avatars">
          <span class="avatar">👧</span><span class="avatar">👦</span><span class="avatar">🧒</span><span class="avatar avatar--more">+</span>
        </div>
        <span><strong>4.5★</strong> rated by parents in <strong>20+ countries</strong></span>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-img">
        <span class="hero-ring"></span>
        <span class="hero-emoji">👩‍💻</span>
        <span class="hero-sub">Live 1:1 class in progress…</span>
        <div class="hero-chips">
          <span>💻 Coding</span><span>➗ Math</span><span>🔬 Science</span>
        </div>
      </div>
      <div class="floatcard floatcard--tl anim-float"><span class="float-ic t2">🎥</span> Live Mentor</div>
      <div class="floatcard floatcard--br anim-float-d1"><span class="float-ic t1">📈</span> Progress Tracking</div>
      <div class="floatcard floatcard--bl anim-float-d2"><span class="float-ic t6">🕒</span> Flexible Schedule</div>
      <div class="sticker">⭐ 4.5<small>parent rating</small></div>
    </div>
  </div>
  <div class="hero-wave"><svg viewBox="0 0 1440 70" preserveAspectRatio="none"><path d="M0,40 C240,80 480,0 720,30 C960,60 1200,10 1440,45 L1440,70 L0,70 Z" fill="#ffffff"/></svg></div>
</section>

<!-- PRESS STRIP -->
<div class="press-strip">
  <div class="container press-strip-inner">
    <span class="press-label">As featured in</span>
    <?php foreach ($press_logos as $p): ?><span class="press-logo"><?php echo htmlspecialchars($p); ?></span><?php endforeach; ?>
  </div>
</div>

<!-- COURSE CATEGORY STRIP -->
<section class="sec">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">📚 Our subjects</span>
      <h2 class="h-sec">Pick What Your Child <em class="hl">Loves</em></h2>
    </div>
    <div class="grid g6 cat-strip">
      <?php foreach ($course_categories as $cat): ?>
      <a href="<?php echo BASE_URL; ?>/courses.php" class="card card--center cat-card <?php echo $cat['tint']; ?>-border">
        <div class="icon icon--round <?php echo $cat['tint']; ?>"><?php echo $cat['icon']; ?></div>
        <h3 class="h-card"><?php echo htmlspecialchars($cat['name']); ?></h3>
        <p class="muted small"><?php echo htmlspecialchars($cat['blurb']); ?></p>
        <span class="textlink">View Course →</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- STATS / PROOF -->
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

<!-- 1:1 LEARNING ADVANTAGE -->
<section class="sec">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">🎯 The 1:1 difference</span>
      <h2 class="h-sec">The Proven Advantage of <em class="hl">1:1 Learning</em></h2>
    </div>
    <div class="split adv-split">
      <div>
        <p class="lead">Personal attention and mastery-based learning — your child never gets lost in a crowd.</p>
        <p class="muted">In a group class, one teacher splits attention across 30 students. In a 1:1 class, every minute is built around your child — their pace, their doubts, their strengths.</p>
        <div class="pill-row">
          <span class="pill">✓ Personal attention</span>
          <span class="pill">✓ Mastery-based</span>
          <span class="pill">✓ Instant doubt-solving</span>
        </div>
      </div>
      <div class="chart-card card">
        <div class="chart-title">📊 Learning outcomes: 1:1 vs group</div>
        <div class="chart">
          <div class="chart-col"><div class="chart-bar chart-bar--accent" style="height:92%"><span class="chart-pct">92%</span></div><span>1:1 class</span></div>
          <div class="chart-col"><div class="chart-bar" style="height:48%"><span class="chart-pct">48%</span></div><span>Group class</span></div>
        </div>
      </div>
    </div>
    <div class="grid g3 mt32">
      <?php foreach ($advantages as $adv): ?>
      <div class="card">
        <div class="icon <?php echo $adv['tint']; ?>"><?php echo $adv['icon']; ?></div>
        <h3 class="h-card"><?php echo htmlspecialchars($adv['title']); ?></h3>
        <p class="muted"><?php echo htmlspecialchars($adv['text']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- AGE-WISE LEARNING PATHS (new) -->
<section class="sec sec--tint">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">🧭 Age-wise paths</span>
      <h2 class="h-sec">A Clear Learning Path for <em class="hl">Every Age</em></h2>
      <p class="lead center">Curriculum that grows with your child — from first clicks to first startups.</p>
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
        <a href="<?php echo BASE_URL; ?>/courses.php" class="textlink">See courses for this age →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="sec">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">🚀 3 easy steps</span>
      <h2 class="h-sec">Getting Started is <em class="hl">Super Easy</em></h2>
    </div>
    <div class="steps">
      <?php foreach ($steps as $i => $st): ?>
        <?php if ($i > 0): ?><div class="step-arrow">→</div><?php endif; ?>
        <div class="step">
          <div class="step-num"><span><?php echo $st['icon']; ?></span><em><?php echo $st['num']; ?></em></div>
          <h3 class="h-card"><?php echo htmlspecialchars($st['title']); ?></h3>
          <p class="muted"><?php echo htmlspecialchars($st['text']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- POPULAR COURSES -->
<section class="sec sec--tint">
  <div class="container">
    <div class="sec-head sec-head--row">
      <div>
        <span class="sec-kicker">🔥 Most loved</span>
        <h2 class="h-sec">Popular Courses for <em class="hl">All Age Groups</em></h2>
      </div>
      <a href="<?php echo BASE_URL; ?>/courses.php" class="btn btn--ghost">View All Courses →</a>
    </div>
    <div class="grid g3">
      <?php foreach (array_slice($courses, 0, 6) as $c): ?>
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
        <div class="btn-row">
          <a href="<?php echo BASE_URL; ?>/courses.php" class="btn btn--ghost btn--sm">View Details</a>
          <a href="<?php echo BASE_URL; ?>/book-trial.php?course=<?php echo urlencode($c['title']); ?>" class="btn btn--primary btn--sm">Book Trial</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- COMPARISON TABLE (new) -->
<section class="sec">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">⚖️ Honest comparison</span>
      <h2 class="h-sec">Us vs Typical <em class="hl">Group Classes</em></h2>
    </div>
    <div class="compare card">
      <div class="compare-row compare-row--head">
        <div></div>
        <div class="compare-us">😍 <?php echo SITE_NAME; ?></div>
        <div class="compare-them">😐 Group classes</div>
      </div>
      <?php foreach ($comparison as $row): ?>
      <div class="compare-row">
        <div class="compare-point"><?php echo htmlspecialchars($row['point']); ?></div>
        <div class="compare-us">✅ <?php echo htmlspecialchars($row['us']); ?></div>
        <div class="compare-them">❌ <?php echo htmlspecialchars($row['them']); ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SANDBOX LEARNING PLATFORM -->
<section class="sec sec--tint">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">🧪 Hands-on platform</span>
      <h2 class="h-sec">Explore the <em class="hl">Learning Sandbox</em></h2>
      <p class="lead center">A hands-on coding workbench, whiteboard & practice space — free for 15 days.</p>
    </div>
    <div class="card sandbox">
      <div class="sandbox-bar">
        <div class="sandbox-brand"><span class="logo-mark logo-mark--sm">CY</span> Sandbox dashboard</div>
        <span class="pill">15-day free trial</span>
      </div>
      <div class="sandbox-grid">
        <div class="sandbox-side">
          <div class="eyebrow">Files</div>
          <div class="filelist"><span>📄 my_game.py</span><span>📄 quiz_app.py</span><span>📄 robot.ino</span></div>
          <div class="eyebrow mt16">Exercises</div>
          <div class="filelist"><span>✅ Loops — done</span><span>🔵 Functions — next</span></div>
        </div>
        <div class="sandbox-main">
          <div class="eyebrow">Coding workbench</div>
          <pre class="code-pane"><code>1  # welcome to the sandbox
2  name = "Aarav"
3  print("Hello, " + name + "!")</code></pre>
          <div class="eyebrow mt16">Whiteboard</div>
          <div class="whiteboard">✏️ Draw & explain together, live</div>
        </div>
        <div class="sandbox-side">
          <div class="eyebrow">Practice</div>
          <div class="practice-card"><strong>Quiz: Variables</strong><span class="muted small">5 questions · 10 min</span></div>
          <div class="practice-card"><strong>Challenge: Build a calculator</strong><span class="muted small">Project · ⭐ bonus</span></div>
        </div>
      </div>
    </div>
    <div class="center mt24"><a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary btn--lg">Try Sandbox Now</a></div>
  </div>
</section>

<!-- WHY CHOOSE US -->
<section class="sec">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">💙 Parents' favourite</span>
      <h2 class="h-sec">Why Parents <em class="hl">Choose Us</em></h2>
    </div>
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

<!-- CERTIFICATE (new) -->
<section class="sec sec--tint">
  <div class="container split">
    <div class="cert-wrap">
      <div class="cert">
        <div class="cert-seal">🏅</div>
        <div class="cert-brand"><span class="logo-mark logo-mark--sm">CY</span> <?php echo SITE_NAME; ?></div>
        <div class="cert-title">Certificate of Achievement</div>
        <div class="cert-name">Aarav Sharma</div>
        <div class="cert-line">has successfully completed</div>
        <div class="cert-course">Coding for Kids — Level 1</div>
        <div class="cert-foot"><span>★ ★ ★</span><span>Mentor signature</span></div>
      </div>
      <span class="doodle doodle--cert1">🎉</span>
      <span class="doodle doodle--cert2">✨</span>
    </div>
    <div>
      <span class="sec-kicker">📜 Recognition</span>
      <h2 class="h-sec">Every Milestone Earns a <em class="hl">Certificate</em></h2>
      <p class="lead">Kids stay motivated when their hard work is celebrated.</p>
      <ul class="check-list check-list--lg">
        <li>Shareable certificate after every course level</li>
        <li>Project showcase added to your child's portfolio</li>
        <li>Badges & stars for daily practice streaks</li>
        <li>Recognized STEM-accredited curriculum</li>
      </ul>
      <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary mt24">Start the Journey</a>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="sec">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">💬 Real stories</span>
      <h2 class="h-sec">Trusted by Parents, <em class="hl">Loved by Students</em></h2>
    </div>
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
    <div class="badge-row">
      <span class="review-badge">★ Trustpilot · 4.5</span>
      <span class="review-badge">G Google Reviews · 4.6</span>
    </div>
  </div>
</section>

<!-- MENTOR QUALITY -->
<section class="sec sec--tint">
  <div class="container split">
    <div class="mentor-visual">
      <span class="hero-emoji">👨‍🏫</span>
      <span class="hero-sub">Qualified, vetted, passionate mentors</span>
      <div class="hero-chips"><span>IIT/NIT grads</span><span>Certified teachers</span><span>Kid-friendly</span></div>
    </div>
    <div>
      <span class="sec-kicker">🧑‍🏫 Mentor quality</span>
      <h2 class="h-sec">Expert Guidance from <em class="hl">Qualified Mentors</em></h2>
      <div class="feature-list">
        <?php foreach ($mentor_points as $m): ?>
        <div class="feature-item"><span class="icon icon--round t2"><?php echo $m['icon']; ?></span><span class="h-card"><?php echo htmlspecialchars($m['title']); ?></span></div>
        <?php endforeach; ?>
      </div>
      <a href="<?php echo BASE_URL; ?>/about.php" class="btn btn--primary mt24">Meet Our Mentors</a>
    </div>
  </div>
</section>

<!-- BLOG PREVIEW -->
<section class="sec">
  <div class="container">
    <div class="sec-head sec-head--row">
      <div>
        <span class="sec-kicker">✍️ For parents</span>
        <h2 class="h-sec">Latest from the <em class="hl">Blog</em></h2>
      </div>
      <a href="<?php echo BASE_URL; ?>/blog.php" class="btn btn--ghost">View All →</a>
    </div>
    <div class="grid g3">
      <?php foreach (array_slice($blog_posts, 0, 3) as $b): ?>
      <article class="card blog-card">
        <div class="blog-img <?php echo $b['tint']; ?>"><span><?php echo $b['icon']; ?></span></div>
        <div class="blog-body">
          <div class="blog-meta"><span class="pill pill--ghost"><?php echo htmlspecialchars($b['category']); ?></span><span class="muted small"><?php echo htmlspecialchars($b['date']); ?></span></div>
          <h3 class="h-card"><?php echo htmlspecialchars($b['title']); ?></h3>
          <p class="muted"><?php echo htmlspecialchars($b['text']); ?></p>
          <a href="<?php echo BASE_URL; ?>/blog.php" class="textlink">Read more →</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="sec sec--tint">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">❓ Quick answers</span>
      <h2 class="h-sec">Frequently Asked <em class="hl">Questions</em></h2>
    </div>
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
