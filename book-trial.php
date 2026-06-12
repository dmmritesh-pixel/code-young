<?php
require_once __DIR__ . '/includes/config.php';

$errors  = [];
$success = false;
$form = [
    'parent_name' => '',
    'email'       => '',
    'phone'       => '',
    'child_age'   => '',
    'course'      => isset($_GET['course']) ? trim($_GET['course']) : '',
    'slot'        => '',
    'message'     => '',
];

$age_groups = ['6–8 years', '9–11 years', '12–14 years', '15+ years'];
$slots      = ['Weekday morning', 'Weekday evening', 'Weekend morning', 'Weekend evening'];
$course_names = array_map(function ($c) { return $c['title']; }, $courses);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $v) {
        $form[$key] = isset($_POST[$key]) ? trim((string)$_POST[$key]) : '';
    }

    if ($form['parent_name'] === '') {
        $errors[] = 'Please enter your name.';
    }
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($form['phone'] === '' || !preg_match('/^[0-9+\-\s()]{7,20}$/', $form['phone'])) {
        $errors[] = 'Please enter a valid phone number.';
    }
    if (!in_array($form['child_age'], $age_groups, true)) {
        $errors[] = 'Please select your child\'s age group.';
    }
    if (!in_array($form['course'], $course_names, true)) {
        $errors[] = 'Please select a course.';
    }
    if (!in_array($form['slot'], $slots, true)) {
        $errors[] = 'Please select a preferred slot.';
    }

    if (!$errors) {
        $subject = 'New FREE Trial Booking — ' . $form['parent_name'];
        $body = "New trial class booking request:\n\n"
              . "Parent name : {$form['parent_name']}\n"
              . "Email       : {$form['email']}\n"
              . "Phone       : {$form['phone']}\n"
              . "Child age   : {$form['child_age']}\n"
              . "Course      : {$form['course']}\n"
              . "Slot        : {$form['slot']}\n"
              . "Message     : {$form['message']}\n\n"
              . 'Submitted on ' . date('d M Y, h:i A');
        $headers = 'From: ' . SITE_NAME . ' <no-reply@' . (isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['HTTP_HOST']) : 'localhost') . ">\r\n"
                 . 'Reply-To: ' . $form['email'] . "\r\n";

        // mail() Plesk pe by default available hota hai; agar mail server configure
        // nahi hai to bhi page error nahi dega (@ suppress), lead success page dikhayega.
        @mail(SITE_EMAIL, $subject, $body, $headers);

        // Backup: lead ko leads/leads.csv me bhi save karo (folder .htaccess se protected hai),
        // taaki email fail hone par bhi koi lead miss na ho.
        $csv_line = [date('Y-m-d H:i:s'), $form['parent_name'], $form['email'], $form['phone'],
                     $form['child_age'], $form['course'], $form['slot'], $form['message']];
        $fh = @fopen(__DIR__ . '/leads/leads.csv', 'a');
        if ($fh) {
            @fputcsv($fh, $csv_line, ',', '"', '\\');
            @fclose($fh);
        }

        $success = true;
    }
}

$page_title = 'Book a FREE Trial Class';
require_once __DIR__ . '/includes/header.php';
?>

<section class="sec trial-sec">
  <div class="container split">
    <div class="trial-copy">
      <h1 class="h-sec">Book a FREE Trial Class</h1>
      <p class="lead">Attend a full live 1:1 class with an expert mentor — no payment, no commitment.</p>
      <div class="feature-list">
        <div class="feature-item"><span class="icon">🎥</span><span class="h-card">Full live 1:1 class, not a demo video</span></div>
        <div class="feature-item"><span class="icon">🧑‍🏫</span><span class="h-card">Top 1% mentor matched to your child</span></div>
        <div class="feature-item"><span class="icon">📋</span><span class="h-card">Free learning assessment & roadmap</span></div>
        <div class="feature-item"><span class="icon">🆓</span><span class="h-card">100% free — no card required</span></div>
      </div>
    </div>

    <div class="card trial-card">
      <?php if ($success): ?>
        <div class="form-success">
          <div class="success-ic">🎉</div>
          <h2 class="h-card">Booking received!</h2>
          <p class="muted">Thank you, <?php echo htmlspecialchars($form['parent_name']); ?>. Our team will contact you on <strong><?php echo htmlspecialchars($form['phone']); ?></strong> shortly to confirm your child's trial class for <strong><?php echo htmlspecialchars($form['course']); ?></strong>.</p>
          <a href="<?php echo BASE_URL; ?>/index.php" class="btn btn--primary mt24">Back to Home</a>
        </div>
      <?php else: ?>
        <?php if ($errors): ?>
          <div class="form-errors">
            <?php foreach ($errors as $e): ?><div>⚠️ <?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>
          </div>
        <?php endif; ?>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" novalidate>
          <label>Parent's name
            <input type="text" name="parent_name" value="<?php echo htmlspecialchars($form['parent_name']); ?>" required>
          </label>
          <label>Email
            <input type="email" name="email" value="<?php echo htmlspecialchars($form['email']); ?>" required>
          </label>
          <label>Phone / WhatsApp
            <input type="tel" name="phone" value="<?php echo htmlspecialchars($form['phone']); ?>" required>
          </label>
          <div class="form-row">
            <label>Child's age group
              <select name="child_age" required>
                <option value="">Select…</option>
                <?php foreach ($age_groups as $ag): ?>
                  <option value="<?php echo htmlspecialchars($ag); ?>"<?php echo $form['child_age'] === $ag ? ' selected' : ''; ?>><?php echo htmlspecialchars($ag); ?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <label>Course
              <select name="course" required>
                <option value="">Select…</option>
                <?php foreach ($course_names as $cn): ?>
                  <option value="<?php echo htmlspecialchars($cn); ?>"<?php echo $form['course'] === $cn ? ' selected' : ''; ?>><?php echo htmlspecialchars($cn); ?></option>
                <?php endforeach; ?>
              </select>
            </label>
          </div>
          <label>Preferred slot
            <select name="slot" required>
              <option value="">Select…</option>
              <?php foreach ($slots as $sl): ?>
                <option value="<?php echo htmlspecialchars($sl); ?>"<?php echo $form['slot'] === $sl ? ' selected' : ''; ?>><?php echo htmlspecialchars($sl); ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label>Anything we should know? (optional)
            <textarea name="message" rows="3"><?php echo htmlspecialchars($form['message']); ?></textarea>
          </label>
          <button type="submit" class="btn btn--primary btn--block btn--lg">Book My FREE Trial</button>
          <p class="muted small center mt16">No commitment required · We'll call to confirm the slot</p>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php $hide_cta_strip = true; require_once __DIR__ . '/includes/footer.php'; ?>
