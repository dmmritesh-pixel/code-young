<?php require_once __DIR__ . '/includes/header.php'; ?>

<!-- HERO -->
<section class="hero">
  <div class="container split split--wide-left">
    <div class="hero-copy">
      <h1>1:1 Live Learning for Your Child's <em>Full Potential</em></h1>
      <p class="lead">One child. One mentor. Real attention. Clear progress.</p>
      <div class="btn-row">
        <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary btn--lg">Book a FREE Trial Class</a>
        <a href="#courses" class="btn btn--ghost btn--lg">Explore Courses</a>
      </div>
      <div class="trust-row">
        <div class="avatars">
          <span class="avatar">👧</span><span class="avatar">👦</span><span class="avatar">🧒</span>
        </div>
        <span>Trusted by <strong>50,000+</strong> parents globally</span>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-img">
        <span class="hero-emoji">👩‍💻</span>
        <span class="hero-sub">Live class in progress…</span>
      </div>
      <div class="floatcard floatcard--tl"><span class="float-ic">🎥</span> Live Mentor</div>
      <div class="floatcard floatcard--br"><span class="float-ic">📈</span> Progress Tracking</div>
      <div class="floatcard floatcard--bl"><span class="float-ic">🕒</span> Flexible Schedule</div>
    </div>
  </div>
</section>

<!-- COURSE CATEGORY STRIP -->
<section class="sec sec--alt" id="courses">
  <div class="container">
    <div class="grid g6 cat-strip">
      <?php foreach ($course_categories as $cat): ?>
      <div class="card card--center cat-card">
        <div class="icon icon--round"><?php echo $cat['icon']; ?></div>
        <h3 class="h-card"><?php echo htmlspecialchars($cat['name']); ?></h3>
        <p class="muted small"><?php echo htmlspecialchars($cat['blurb']); ?></p>
        <a href="#popular-courses" class="textlink">View Course →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- STATS / PROOF -->
<section class="sec">
  <div class="container grid g4">
    <?php foreach ($stats as $s): ?>
    <div class="card card--center stat-card">
      <div class="stat-value"><?php echo htmlspecialchars($s['value']); ?></div>
      <p class="muted"><?php echo htmlspecialchars($s['label']); ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- 1:1 LEARNING ADVANTAGE -->
<section class="sec sec--alt">
  <div class="container">
    <div class="sec-head center">
      <h2 class="h-sec">The Proven Advantage of 1:1 Learning</h2>
    </div>
    <div class="split adv-split">
      <div>
        <p class="lead">Personal attention and mastery-based learning — your child never gets lost in a crowd.</p>
        <p class="muted">In a group class, one teacher splits attention across 30 students. In a 1:1 class, every minute is built around your child — their pace, their doubts, their strengths.</p>
        <div class="pill-row">
          <span class="pill">✓ Personal attention</span>
          <span class="pill">✓ Mastery-based</span>
        </div>
      </div>
      <div class="chart-card card">
        <div class="chart-title">Learning outcomes: 1:1 vs group</div>
        <div class="chart">
          <div class="chart-col"><div class="chart-bar chart-bar--accent" style="height:92%"></div><span>1:1 class</span></div>
          <div class="chart-col"><div class="chart-bar" style="height:48%"></div><span>Group class</span></div>
        </div>
      </div>
    </div>
    <div class="grid g3 mt32">
      <?php foreach ($advantages as $adv): ?>
      <div class="card">
        <div class="icon"><?php echo $adv['icon']; ?></div>
        <h3 class="h-card"><?php echo htmlspecialchars($adv['title']); ?></h3>
        <p class="muted"><?php echo htmlspecialchars($adv['text']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="sec">
  <div class="container">
    <div class="sec-head center"><h2 class="h-sec">Getting Started is Super Easy</h2></div>
    <div class="steps">
      <?php foreach ($steps as $i => $st): ?>
        <?php if ($i > 0): ?><div class="step-arrow">→</div><?php endif; ?>
        <div class="step">
          <div class="step-num"><?php echo $st['num']; ?></div>
          <h3 class="h-card"><?php echo htmlspecialchars($st['title']); ?></h3>
          <p class="muted"><?php echo htmlspecialchars($st['text']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- POPULAR COURSES -->
<section class="sec sec--alt" id="popular-courses">
  <div class="container">
    <div class="sec-head center"><h2 class="h-sec">Online Courses for Kids for All Age Groups</h2></div>
    <div class="grid g3">
      <?php foreach ($courses as $c): ?>
      <div class="card course-card">
        <div class="course-img"><span><?php echo $c['icon']; ?></span></div>
        <div class="course-meta">
          <span class="pill pill--ghost"><?php echo htmlspecialchars($c['age']); ?></span>
          <span class="price"><?php echo htmlspecialchars($c['price']); ?></span>
        </div>
        <h3 class="h-card"><?php echo htmlspecialchars($c['title']); ?></h3>
        <p class="muted"><?php echo htmlspecialchars($c['text']); ?></p>
        <div class="btn-row">
          <a href="#" class="btn btn--ghost btn--sm">View Details</a>
          <a href="<?php echo BASE_URL; ?>/book-trial.php?course=<?php echo urlencode($c['title']); ?>" class="btn btn--primary btn--sm">Book Trial</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- APP / LEARNING PLATFORM -->
<section class="sec">
  <div class="container split">
    <div>
      <h2 class="h-sec">Learn Anywhere with the App</h2>
      <div class="feature-list">
        <?php foreach ($app_features as $f): ?>
        <div class="feature-item"><span class="icon"><?php echo $f['icon']; ?></span><span class="h-card"><?php echo htmlspecialchars($f['title']); ?></span></div>
        <?php endforeach; ?>
      </div>
      <div class="store-badges mt24">
        <a href="#" class="store-badge store-badge--dark">&#63743; App Store</a>
        <a href="#" class="store-badge store-badge--dark">▶ Google Play</a>
      </div>
    </div>
    <div class="center">
      <div class="phone-mock">
        <div class="phone-notch"></div>
        <div class="phone-screen">
          <span class="hero-emoji">📱</span>
          <span class="hero-sub">Lessons · Quizzes · Progress</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SANDBOX LEARNING PLATFORM -->
<section class="sec sec--alt">
  <div class="container">
    <div class="sec-head center">
      <h2 class="h-sec">Explore the Learning Sandbox</h2>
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
<section class="sec" id="why-us">
  <div class="container">
    <div class="sec-head center"><h2 class="h-sec">Why Parents Choose Us</h2></div>
    <div class="grid g3">
      <?php foreach ($why_us as $w): ?>
      <div class="card card--row">
        <span class="icon"><?php echo $w['icon']; ?></span>
        <div>
          <h3 class="h-card"><?php echo htmlspecialchars($w['title']); ?></h3>
          <p class="muted"><?php echo htmlspecialchars($w['text']); ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="sec sec--alt">
  <div class="container">
    <div class="sec-head center"><h2 class="h-sec">Trusted by Parents, Loved by Students</h2></div>
    <div class="grid g3">
      <?php foreach ($testimonials as $t): ?>
      <div class="card testi-card">
        <div class="stars">★★★★★</div>
        <p class="quote">“<?php echo htmlspecialchars($t['quote']); ?>”</p>
        <div class="testi-person">
          <span class="avatar avatar--lg">🙂</span>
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
<section class="sec">
  <div class="container split">
    <div class="mentor-visual">
      <span class="hero-emoji">👨‍🏫</span>
      <span class="hero-sub">Qualified, vetted, passionate mentors</span>
    </div>
    <div>
      <h2 class="h-sec">Personalized Expert Guidance from Qualified Mentors</h2>
      <div class="feature-list">
        <?php foreach ($mentor_points as $m): ?>
        <div class="feature-item"><span class="icon icon--round"><?php echo $m['icon']; ?></span><span class="h-card"><?php echo htmlspecialchars($m['title']); ?></span></div>
        <?php endforeach; ?>
      </div>
      <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary mt24">Meet Our Mentors</a>
    </div>
  </div>
</section>

<!-- MEDIA / AWARDS -->
<section class="sec sec--alt">
  <div class="container">
    <div class="center"><div class="kicker">As featured in</div></div>
    <div class="press-row">
      <?php foreach ($press_logos as $p): ?>
        <span class="press-logo"><?php echo htmlspecialchars($p); ?></span>
      <?php endforeach; ?>
    </div>
    <div class="grid g3 mt32">
      <?php foreach ($awards as $a): ?>
      <div class="card card--center">
        <div class="icon icon--round"><?php echo $a['icon']; ?></div>
        <h3 class="h-card"><?php echo htmlspecialchars($a['title']); ?></h3>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- BLOG -->
<section class="sec" id="blog">
  <div class="container">
    <div class="sec-head sec-head--row">
      <h2 class="h-sec">Latest from the Blog</h2>
      <a href="#" class="textlink">View all →</a>
    </div>
    <div class="grid g3">
      <?php foreach ($blog_posts as $b): ?>
      <article class="card blog-card">
        <div class="blog-img"><span><?php echo $b['icon']; ?></span></div>
        <div class="blog-body">
          <span class="pill pill--ghost"><?php echo htmlspecialchars($b['category']); ?></span>
          <h3 class="h-card"><?php echo htmlspecialchars($b['title']); ?></h3>
          <p class="muted"><?php echo htmlspecialchars($b['text']); ?></p>
          <a href="#" class="textlink">Read more →</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FINAL CTA -->
<section class="sec sec--dark center">
  <div class="container">
    <h2 class="h-sec h-cta">Give Your Child Personalized Learning Today</h2>
    <p class="lead lead--light">Book a free trial and experience 1:1 live learning.</p>
    <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary btn--xl">Book a FREE Trial Class</a>
    <div class="cta-note">No commitment required</div>
  </div>
</section>

<!-- FAQ -->
<section class="sec">
  <div class="container">
    <div class="sec-head center"><h2 class="h-sec">Frequently Asked Questions</h2></div>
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
