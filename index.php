<?php
$active = 'home';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ════════════════════════════ HERO ════════════════════════════ -->
<section class="hero">
  <!-- decorative background layer -->
  <span class="blob blob--1"></span>
  <span class="blob blob--2"></span>
  <span class="blob blob--3"></span>
  <span class="doodle doodle--star anim-spin">✦</span>
  <span class="doodle doodle--spark anim-spin-r">✶</span>
  <span class="doodle doodle--heart anim-bob">💛</span>
  <svg class="hero-squiggle" viewBox="0 0 120 24" fill="none" aria-hidden="true">
    <path d="M2 12 C12 2, 22 22, 32 12 S52 2, 62 12 S82 22, 92 12 S112 2, 118 12"
          stroke="#ffc83d" stroke-width="4" stroke-linecap="round"/>
  </svg>

  <div class="container split split--wide-left hero-inner">
    <div class="hero-copy">
      <span class="hero-badge anim-pop">🎉 Trusted by <b>50,000+</b> parents <span class="badge-dot"></span> 20+ countries</span>
      <h1>1:1 Live Learning for Your Child's <em>Full Potential</em></h1>
      <p class="lead">One child. One mentor. Real attention. Clear progress — in Coding, Math, Science &amp; more.</p>

      <div class="btn-row">
        <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary btn--lg btn--glow">
          Book a FREE Trial Class <span class="btn-arrow">→</span>
        </a>
        <a href="<?php echo BASE_URL; ?>/courses.php" class="btn btn--ghost btn--lg">
          <span class="play-ic">▶</span> Explore Courses
        </a>
      </div>

      <div class="trust-row">
        <div class="avatars">
          <span class="avatar a1">👧</span><span class="avatar a2">👦</span><span class="avatar a3">🧒</span><span class="avatar avatar--more">2k+</span>
        </div>
        <div class="trust-text">
          <span class="stars-sm">★★★★★</span>
          <span><strong>4.5/5</strong> rated by parents this month</span>
        </div>
      </div>

      <div class="hero-ticks">
        <span>✅ No payment needed</span>
        <span>✅ Full live class</span>
        <span>✅ Instant slot booking</span>
      </div>
    </div>

    <!-- live-class video call mockup -->
    <div class="hero-visual">
      <svg class="hero-blob-bg" viewBox="0 0 480 460" aria-hidden="true">
        <path fill="url(#hg)" d="M421 84c38 53 53 124 30 180s-84 98-148 113-131 4-176-35S62 236 70 172 121 56 184 31s199 0 237 53z"/>
        <defs><linearGradient id="hg" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0" stop-color="#cfe3f7"/><stop offset="1" stop-color="#fdeccb"/>
        </linearGradient></defs>
      </svg>

      <div class="callcard anim-rise">
        <div class="callcard-head">
          <span class="winbtn r"></span><span class="winbtn y"></span><span class="winbtn g"></span>
          <span class="callcard-title">Coding for Kids · Level 1</span>
          <span class="live-pill"><i></i>LIVE</span>
        </div>
        <div class="callcard-screen">
          <div class="mentor-tile">
            <span class="tile-ring"></span>
            <span class="tile-avatar">👩‍🏫</span>
            <span class="tile-name">🎙️ Anjali · Mentor</span>
            <div class="speech anim-pop-d">Great job, Aarav! ⭐</div>
          </div>
          <div class="student-tile anim-bob">
            <span>🧒</span>
            <em>Aarav</em>
          </div>
          <div class="screen-code">
            <span class="cl"><i class="k">print</i>(<i class="s">"I did it!"</i>)</span>
            <span class="cl ok">✔ Output: I did it!</span>
          </div>
        </div>
        <div class="callcard-bar">
          <span>🎤</span><span>📷</span><span class="endcall">📞</span><span>💬</span><span>🖥️</span>
        </div>
      </div>

      <div class="floatcard floatcard--tl anim-float">
        <span class="float-ic t2">📈</span>
        <div><b>Progress</b><small>Level 3 · 78%</small><span class="mini-bar"><i style="width:78%"></i></span></div>
      </div>
      <div class="floatcard floatcard--br anim-float-d1">
        <span class="float-ic t3">🏆</span>
        <div><b>Badge earned!</b><small>Loop Master</small></div>
      </div>
      <div class="floatcard floatcard--bl anim-float-d2">
        <span class="float-ic t6">🕒</span>
        <div><b>Next class</b><small>Tomorrow, 5 PM</small></div>
      </div>

      <div class="sticker anim-wiggle">⭐ 4.5<small>parent rating</small></div>
      <span class="confetti c1"></span><span class="confetti c2"></span><span class="confetti c3"></span>
      <span class="confetti c4"></span><span class="confetti c5"></span><span class="confetti c6"></span>
    </div>
  </div>

  <div class="hero-wave"><svg viewBox="0 0 1440 80" preserveAspectRatio="none"><path d="M0,48 C180,84 360,8 540,28 C720,48 900,76 1080,56 C1260,36 1380,20 1440,40 L1440,80 L0,80 Z" fill="#ffffff"/></svg></div>
</section>

<!-- ═══════════════ SUBJECT MARQUEE (scrolling strip) ═══════════════ -->
<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($mq = 0; $mq < 2; $mq++): ?>
      <span>💻 Coding</span><i>✦</i><span>➗ Math</span><i>✦</i><span>🔬 Science</span><i>✦</i>
      <span>📖 English</span><i>✦</i><span>🤖 Robotics</span><i>✦</i><span>💰 Financial Literacy</span><i>✦</i>
      <span>🧠 AI for Kids</span><i>✦</i><span>🎨 Creative Projects</span><i>✦</i>
    <?php endfor; ?>
  </div>
</div>

<!-- ═══════════════════════ PRESS STRIP ═══════════════════════ -->
<div class="press-strip">
  <div class="container press-strip-inner">
    <span class="press-label">As featured in</span>
    <?php foreach ($press_logos as $p): ?><span class="press-logo"><?php echo htmlspecialchars($p); ?></span><?php endforeach; ?>
  </div>
</div>

<!-- ═══════════════════ COURSE CATEGORIES ═══════════════════ -->
<section class="sec sec--pattern">
  <span class="doodle doodle--tr anim-spin">✦</span>
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">📚 Our subjects</span>
      <h2 class="h-sec">Pick What Your Child <em class="hl">Loves</em></h2>
      <svg class="head-squiggle" viewBox="0 0 140 12" aria-hidden="true"><path d="M2 8 Q20 2 38 8 T74 8 T110 8 T138 8" stroke="#ffc83d" stroke-width="4" fill="none" stroke-linecap="round"/></svg>
    </div>
    <div class="grid g6 cat-strip">
      <?php foreach ($course_categories as $cat): ?>
      <a href="<?php echo BASE_URL; ?>/courses.php" class="card card--center cat-card <?php echo $cat['tint']; ?>-top">
        <span class="cat-glow <?php echo $cat['tint']; ?>"></span>
        <div class="icon icon--round icon--lg <?php echo $cat['tint']; ?>"><?php echo $cat['icon']; ?></div>
        <h3 class="h-card"><?php echo htmlspecialchars($cat['name']); ?></h3>
        <p class="muted small"><?php echo htmlspecialchars($cat['blurb']); ?></p>
        <span class="textlink">View Course <i class="tl-arrow">→</i></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════ STATS ═══════════════════════ -->
<section class="sec sec--stats">
  <div class="container">
    <div class="stats-band card">
      <?php
      $stat_counts = ['50000', '', '20', ''];   /* values that count-up on scroll */
      $stat_suffix = ['+', '', '+', ''];
      foreach ($stats as $si => $s): ?>
      <div class="stat-cell">
        <span class="stat-ic anim-bob"><?php echo $s['icon']; ?></span>
        <div class="stat-value"<?php if ($stat_counts[$si] !== ''): ?> data-count="<?php echo $stat_counts[$si]; ?>" data-suffix="<?php echo $stat_suffix[$si]; ?>"<?php endif; ?>><?php echo htmlspecialchars($s['value']); ?></div>
        <p class="muted"><?php echo htmlspecialchars($s['label']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════ 1:1 LEARNING ADVANTAGE ═══════════════ -->
<section class="sec">
  <span class="doodle doodle--bl anim-spin-r">✶</span>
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
          <span class="pill pill--pop">✓ Personal attention</span>
          <span class="pill pill--pop">✓ Mastery-based</span>
          <span class="pill pill--pop">✓ Instant doubt-solving</span>
        </div>
        <div class="quote-mini card">
          <span class="quote-mini-ic">💡</span>
          <p>"Students in 1:1 tutoring perform better than 98% of students in conventional classrooms."</p>
          <small>— Benjamin Bloom's famous 2-Sigma research</small>
        </div>
      </div>

      <div class="chart-card card">
        <div class="chart-title">📊 Learning outcomes: 1:1 vs group</div>
        <div class="chart">
          <div class="chart-grid"><i></i><i></i><i></i><i></i></div>
          <div class="chart-col">
            <div class="chart-bar chart-bar--accent anim-grow" style="--h:92%"><span class="chart-pct">92%</span><span class="chart-face">😍</span></div>
            <span>1:1 class</span>
          </div>
          <div class="chart-col">
            <div class="chart-bar anim-grow" style="--h:48%"><span class="chart-pct">48%</span><span class="chart-face">😐</span></div>
            <span>Group class</span>
          </div>
        </div>
        <div class="chart-foot">Concept mastery after 3 months <span class="chart-src">· internal study</span></div>
      </div>
    </div>

    <div class="grid g3 mt32">
      <?php foreach ($advantages as $adv): ?>
      <div class="card adv-card">
        <span class="adv-corner <?php echo $adv['tint']; ?>"></span>
        <div class="icon icon--lg <?php echo $adv['tint']; ?>"><?php echo $adv['icon']; ?></div>
        <h3 class="h-card"><?php echo htmlspecialchars($adv['title']); ?></h3>
        <p class="muted"><?php echo htmlspecialchars($adv['text']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════ AGE-WISE LEARNING PATHS ═══════════════ -->
<section class="sec sec--tint sec--pattern">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">🧭 Age-wise paths</span>
      <h2 class="h-sec">A Clear Learning Path for <em class="hl">Every Age</em></h2>
      <p class="lead center">Curriculum that grows with your child — from first clicks to first startups.</p>
    </div>
    <div class="path-line" aria-hidden="true">
      <svg viewBox="0 0 1000 40" preserveAspectRatio="none"><path d="M0 20 C 200 0, 300 40, 500 20 S 800 0, 1000 20" stroke="#cfd7e0" stroke-width="3" stroke-dasharray="8 9" fill="none"/></svg>
    </div>
    <div class="grid g3">
      <?php foreach ($learning_paths as $pi => $lp): ?>
      <div class="card path-card">
        <span class="path-step <?php echo $lp['tint']; ?>"><?php echo $pi + 1; ?></span>
        <div class="path-head <?php echo $lp['tint']; ?>">
          <span class="path-ic anim-bob"><?php echo $lp['icon']; ?></span>
          <div>
            <div class="path-age"><?php echo htmlspecialchars($lp['age']); ?></div>
            <h3 class="h-card"><?php echo htmlspecialchars($lp['name']); ?></h3>
          </div>
          <svg class="path-wave" viewBox="0 0 300 16" preserveAspectRatio="none"><path d="M0,8 C50,16 100,0 150,8 C200,16 250,0 300,8 L300,16 L0,16 Z" fill="#ffffff"/></svg>
        </div>
        <ul class="check-list">
          <?php foreach ($lp['points'] as $pt): ?><li><?php echo htmlspecialchars($pt); ?></li><?php endforeach; ?>
        </ul>
        <a href="<?php echo BASE_URL; ?>/courses.php" class="textlink">See courses for this age <i class="tl-arrow">→</i></a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════ HOW IT WORKS ═══════════════════ -->
<section class="sec">
  <span class="doodle doodle--tr2 anim-bob">🚀</span>
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">🚀 3 easy steps</span>
      <h2 class="h-sec">Getting Started is <em class="hl">Super Easy</em></h2>
    </div>
    <div class="steps">
      <div class="steps-track" aria-hidden="true"></div>
      <?php foreach ($steps as $i => $st): ?>
        <div class="step card">
          <div class="step-num"><span><?php echo $st['icon']; ?></span><em><?php echo $st['num']; ?></em></div>
          <h3 class="h-card"><?php echo htmlspecialchars($st['title']); ?></h3>
          <p class="muted"><?php echo htmlspecialchars($st['text']); ?></p>
          <?php if ($i === 2): ?><span class="step-flag">🎉 You're in!</span><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="center mt32">
      <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary btn--lg btn--glow">Start with Step 1 — It's FREE</a>
    </div>
  </div>
</section>

<!-- ═══════════════════ POPULAR COURSES ═══════════════════ -->
<section class="sec sec--tint sec--pattern">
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
          <span class="course-emoji"><?php echo $c['icon']; ?></span>
          <span class="course-deco d1">✦</span><span class="course-deco d2">＋</span><span class="course-deco d3">●</span>
          <?php if ($c['tag']): ?><span class="ribbon"><?php echo htmlspecialchars($c['tag']); ?></span><?php endif; ?>
        </div>
        <div class="course-meta">
          <span class="pill pill--ghost"><?php echo htmlspecialchars($c['age']); ?></span>
          <span class="course-rating">★ 4.8</span>
        </div>
        <h3 class="h-card"><?php echo htmlspecialchars($c['title']); ?></h3>
        <p class="muted"><?php echo htmlspecialchars($c['text']); ?></p>
        <div class="course-foot">
          <span class="price"><?php echo htmlspecialchars($c['price']); ?><small>/month</small></span>
          <div class="btn-row">
            <a href="<?php echo BASE_URL; ?>/book-trial.php?course=<?php echo urlencode($c['title']); ?>" class="btn btn--primary btn--sm">Book FREE Trial</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════ COMPARISON — US vs GROUP ═══════════════ -->
<section class="sec">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">⚖️ Honest comparison</span>
      <h2 class="h-sec">Us vs Typical <em class="hl">Group Classes</em></h2>
    </div>
    <div class="compare-wrap">
      <span class="vs-badge">VS</span>
      <div class="compare card">
        <div class="compare-row compare-row--head">
          <div></div>
          <div class="compare-us"><span class="compare-logo"><span class="logo-mark logo-mark--sm">CY</span></span> <?php echo SITE_NAME; ?></div>
          <div class="compare-them">😐 Group classes</div>
        </div>
        <?php foreach ($comparison as $row): ?>
        <div class="compare-row">
          <div class="compare-point"><?php echo htmlspecialchars($row['point']); ?></div>
          <div class="compare-us"><i class="cmp-ic ok">✓</i> <?php echo htmlspecialchars($row['us']); ?></div>
          <div class="compare-them"><i class="cmp-ic no">✕</i> <?php echo htmlspecialchars($row['them']); ?></div>
        </div>
        <?php endforeach; ?>
        <div class="compare-cta">
          <span>The choice is easy 😄</span>
          <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary btn--sm">Try a 1:1 Class FREE</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════ SANDBOX LEARNING PLATFORM ═══════════════ -->
<section class="sec sec--dark-soft">
  <span class="blob blob--sb1"></span>
  <span class="blob blob--sb2"></span>
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker sec-kicker--light">🧪 Hands-on platform</span>
      <h2 class="h-sec h-sec--light">Explore the <em class="hl hl--light">Learning Sandbox</em></h2>
      <p class="lead lead--light center">A hands-on coding workbench, whiteboard &amp; practice space — free for 15 days.</p>
    </div>
    <div class="card sandbox">
      <div class="sandbox-bar">
        <span class="winbtn r"></span><span class="winbtn y"></span><span class="winbtn g"></span>
        <div class="sandbox-brand"><span class="logo-mark logo-mark--sm">CY</span> Sandbox dashboard</div>
        <span class="pill">⏳ 15-day free trial</span>
      </div>
      <div class="sandbox-grid">
        <div class="sandbox-side">
          <div class="eyebrow">📁 Files</div>
          <div class="filelist">
            <span class="file-on">📄 my_game.py</span><span>📄 quiz_app.py</span><span>📄 robot.ino</span>
          </div>
          <div class="eyebrow mt16">🏋️ Exercises</div>
          <div class="filelist">
            <span class="done">✅ Loops <i class="xp">+20 XP</i></span>
            <span>🔵 Functions <i class="xp">+30 XP</i></span>
          </div>
          <div class="xp-card">
            <span>⚡ 240 XP</span>
            <span class="mini-bar"><i style="width:64%"></i></span>
            <small>Level 4 — 60 XP to go!</small>
          </div>
        </div>
        <div class="sandbox-main">
          <div class="eyebrow">⌨️ Coding workbench</div>
          <pre class="code-pane"><code><span class="ln">1</span>  <i class="cm"># welcome to the sandbox</i>
<span class="ln">2</span>  name <i class="op">=</i> <i class="s">"Aarav"</i>
<span class="ln">3</span>  <i class="k">print</i>(<i class="s">"Hello, "</i> <i class="op">+</i> name <i class="op">+</i> <i class="s">"!"</i>)<span class="cursor"></span></code></pre>
          <div class="run-row"><span class="btn btn--primary btn--sm">▶ Run</span><span class="run-out">✔ Hello, Aarav!</span></div>
          <div class="eyebrow mt16">🖍️ Whiteboard</div>
          <div class="whiteboard">
            <svg viewBox="0 0 240 56" aria-hidden="true"><path d="M10 40 Q 50 5 90 32 T 170 28 T 232 36" stroke="#6a4fc0" stroke-width="3" fill="none" stroke-linecap="round" stroke-dasharray="2 7"/></svg>
            ✏️ Draw &amp; explain together, live
          </div>
        </div>
        <div class="sandbox-side">
          <div class="eyebrow">🎯 Practice</div>
          <div class="practice-card"><strong>Quiz: Variables</strong><span class="muted small">5 questions · 10 min</span><span class="mini-bar"><i style="width:40%"></i></span></div>
          <div class="practice-card"><strong>Build a calculator</strong><span class="muted small">Project · ⭐ bonus</span><span class="mini-bar"><i style="width:10%"></i></span></div>
          <div class="streak-card">🔥 5-day streak!</div>
        </div>
      </div>
    </div>
    <div class="center mt24"><a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--light btn--lg">Try Sandbox Now — FREE</a></div>
  </div>
</section>

<!-- ═══════════════════ WHY CHOOSE US ═══════════════════ -->
<section class="sec sec--pattern">
  <span class="doodle doodle--bl2 anim-spin">✦</span>
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">💙 Parents' favourite</span>
      <h2 class="h-sec">Why Parents <em class="hl">Choose Us</em></h2>
    </div>
    <div class="grid g3">
      <?php foreach ($why_us as $wi => $w): ?>
      <div class="card card--row why-card">
        <span class="why-num">0<?php echo $wi + 1; ?></span>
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

<!-- ═══════════════════ CERTIFICATE ═══════════════════ -->
<section class="sec sec--tint">
  <div class="container split">
    <div class="cert-wrap">
      <div class="cert anim-tilt">
        <span class="cert-shine"></span>
        <div class="cert-seal anim-bob">🏅</div>
        <div class="cert-brand"><span class="logo-mark logo-mark--sm">CY</span> <?php echo SITE_NAME; ?></div>
        <div class="cert-title">Certificate of Achievement</div>
        <div class="cert-name">Aarav Sharma</div>
        <div class="cert-line">has successfully completed</div>
        <div class="cert-course">Coding for Kids — Level 1</div>
        <div class="cert-foot"><span class="cert-stars">★ ★ ★</span><span class="cert-sign">Anjali M.<small>Mentor signature</small></span></div>
      </div>
      <span class="doodle doodle--cert1 anim-bob">🎉</span>
      <span class="doodle doodle--cert2 anim-spin">✨</span>
      <span class="confetti c1"></span><span class="confetti c3"></span><span class="confetti c5"></span>
    </div>
    <div>
      <span class="sec-kicker">📜 Recognition</span>
      <h2 class="h-sec">Every Milestone Earns a <em class="hl">Certificate</em></h2>
      <p class="lead">Kids stay motivated when their hard work is celebrated.</p>
      <ul class="check-list check-list--lg">
        <li>Shareable certificate after every course level</li>
        <li>Project showcase added to your child's portfolio</li>
        <li>Badges &amp; stars for daily practice streaks</li>
        <li>Recognized STEM-accredited curriculum</li>
      </ul>
      <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary mt24">Start the Journey →</a>
    </div>
  </div>
</section>

<!-- ═══════════════════ TESTIMONIALS ═══════════════════ -->
<section class="sec">
  <span class="doodle doodle--tr anim-bob">💬</span>
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">💬 Real stories</span>
      <h2 class="h-sec">Trusted by Parents, <em class="hl">Loved by Students</em></h2>
    </div>
    <div class="grid g3">
      <?php foreach ($testimonials as $ti => $t): ?>
      <div class="card testi-card <?php echo $ti === 1 ? 'testi-card--featured' : ''; ?>">
        <span class="quote-mark">“</span>
        <div class="stars">★★★★★</div>
        <p class="quote"><?php echo htmlspecialchars($t['quote']); ?></p>
        <div class="testi-person">
          <span class="avatar avatar--lg <?php echo ['t1','t2','t4'][$ti]; ?>"><?php echo $t['emoji']; ?></span>
          <div>
            <strong><?php echo htmlspecialchars($t['name']); ?></strong>
            <div class="muted small">📍 <?php echo htmlspecialchars($t['meta']); ?></div>
          </div>
          <span class="verified">✔ Verified</span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="badge-row">
      <span class="review-badge"><i class="rb-ic" style="background:#04da8d">★</i> Trustpilot <b>4.5</b></span>
      <span class="review-badge"><i class="rb-ic" style="background:#4285f4">G</i> Google Reviews <b>4.6</b></span>
    </div>
  </div>
</section>

<!-- ═══════════════════ MENTOR QUALITY ═══════════════════ -->
<section class="sec sec--tint sec--pattern">
  <div class="container split">
    <div class="mentor-stack">
      <div class="mentor-card mentor-card--back" aria-hidden="true"></div>
      <div class="mentor-card mentor-card--back2" aria-hidden="true"></div>
      <div class="mentor-card card">
        <div class="mentor-photo t2"><span>👨‍🏫</span></div>
        <div class="mentor-info">
          <strong>Rohit S.</strong>
          <span class="muted small">Coding mentor · IIT Delhi</span>
          <span class="stars-sm">★★★★★ <em>4.9</em></span>
        </div>
        <div class="mentor-tags"><span>Python</span><span>Scratch</span><span>Kid-friendly</span></div>
        <div class="mentor-quote">"Every child can code — they just need someone to believe it first."</div>
      </div>
      <div class="floatcard floatcard--mtr anim-float"><span class="float-ic t3">✅</span> <div><b>1,200+ classes</b><small>taught this year</small></div></div>
    </div>
    <div>
      <span class="sec-kicker">🧑‍🏫 Mentor quality</span>
      <h2 class="h-sec">Expert Guidance from <em class="hl">Qualified Mentors</em></h2>
      <div class="feature-list">
        <?php foreach ($mentor_points as $mi => $m): ?>
        <div class="feature-item">
          <span class="icon icon--round <?php echo ['t6','t2','t3','t5'][$mi]; ?>"><?php echo $m['icon']; ?></span>
          <span class="h-card"><?php echo htmlspecialchars($m['title']); ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <a href="<?php echo BASE_URL; ?>/about.php" class="btn btn--primary mt24">Meet Our Mentors →</a>
    </div>
  </div>
</section>

<!-- ═══════════════════ BLOG PREVIEW ═══════════════════ -->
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
        <div class="blog-img <?php echo $b['tint']; ?>">
          <span class="blog-emoji"><?php echo $b['icon']; ?></span>
          <span class="course-deco d1">✦</span><span class="course-deco d3">●</span>
          <span class="blog-date">🗓 <?php echo htmlspecialchars($b['date']); ?></span>
        </div>
        <div class="blog-body">
          <span class="pill pill--ghost"><?php echo htmlspecialchars($b['category']); ?></span>
          <h3 class="h-card"><?php echo htmlspecialchars($b['title']); ?></h3>
          <p class="muted"><?php echo htmlspecialchars($b['text']); ?></p>
          <a href="<?php echo BASE_URL; ?>/blog.php" class="textlink">Read more <i class="tl-arrow">→</i></a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════ FAQ ═══════════════════════ -->
<section class="sec sec--tint sec--pattern">
  <div class="container">
    <div class="sec-head center">
      <span class="sec-kicker">❓ Quick answers</span>
      <h2 class="h-sec">Frequently Asked <em class="hl">Questions</em></h2>
    </div>
    <div class="faq">
      <?php foreach ($faqs as $i => $f): ?>
      <details<?php echo $i === 0 ? ' open' : ''; ?>>
        <summary><span class="faq-num">Q<?php echo $i + 1; ?></span><?php echo htmlspecialchars($f['q']); ?> <span class="pm">+</span></summary>
        <div class="ans"><?php echo htmlspecialchars($f['a']); ?></div>
      </details>
      <?php endforeach; ?>
    </div>
    <p class="center muted mt24">Still curious? <a class="textlink" href="<?php echo BASE_URL; ?>/contact.php">Talk to us →</a></p>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
