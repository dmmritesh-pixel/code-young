<?php
require_once __DIR__ . '/includes/config.php';

$errors  = [];
$success = false;
$form = ['name' => '', 'email' => '', 'phone' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $v) {
        $form[$key] = isset($_POST[$key]) ? trim((string)$_POST[$key]) : '';
    }
    if ($form['name'] === '') {
        $errors[] = 'Please enter your name.';
    }
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($form['message'] === '') {
        $errors[] = 'Please write a message.';
    }

    if (!$errors) {
        $subject = 'New Contact Message — ' . $form['name'];
        $body = "New message from the contact page:\n\n"
              . "Name    : {$form['name']}\n"
              . "Email   : {$form['email']}\n"
              . "Phone   : {$form['phone']}\n"
              . "Message :\n{$form['message']}\n\n"
              . 'Submitted on ' . date('d M Y, h:i A');
        $headers = 'From: ' . SITE_NAME . ' <no-reply@' . (isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['HTTP_HOST']) : 'localhost') . ">\r\n"
                 . 'Reply-To: ' . $form['email'] . "\r\n";
        @mail(SITE_EMAIL, $subject, $body, $headers);

        $fh = @fopen(__DIR__ . '/leads/messages.csv', 'a');
        if ($fh) {
            @fputcsv($fh, [date('Y-m-d H:i:s'), $form['name'], $form['email'], $form['phone'], $form['message']], ',', '"', '\\');
            @fclose($fh);
        }
        $success = true;
    }
}

$active = 'contact';
$page_title = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <span class="blob blob--1"></span>
  <div class="container center">
    <span class="sec-kicker">📞 We're listening</span>
    <h1 class="h-sec h-page">Get in <em class="hl">Touch</em></h1>
    <p class="lead center">Questions about courses, mentors or the free trial? We reply within 24 hours.</p>
  </div>
</section>

<section class="sec">
  <div class="container split">
    <div>
      <div class="feature-list">
        <div class="feature-item"><span class="icon t2">✉️</span><div><div class="h-card">Email us</div><a class="textlink" href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a></div></div>
        <div class="feature-item"><span class="icon t1">📞</span><div><div class="h-card">Call / WhatsApp</div><a class="textlink" href="tel:<?php echo preg_replace('/\s+/', '', SITE_PHONE); ?>"><?php echo SITE_PHONE; ?></a></div></div>
        <div class="feature-item"><span class="icon t6">📍</span><div><div class="h-card">Office</div><span class="muted"><?php echo SITE_CITY; ?></span></div></div>
        <div class="feature-item"><span class="icon t5">🕒</span><div><div class="h-card">Support hours</div><span class="muted">Mon–Sat · 9 AM to 8 PM IST</span></div></div>
      </div>
      <div class="card mt24 contact-cta-card">
        <h3 class="h-card">Want a class instead of a chat? 😄</h3>
        <p class="muted">The fastest way to know us is a free 1:1 trial class.</p>
        <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--primary">Book a FREE Trial</a>
      </div>
    </div>

    <div class="card trial-card">
      <?php if ($success): ?>
        <div class="form-success">
          <div class="success-ic">📨</div>
          <h2 class="h-card">Message sent!</h2>
          <p class="muted">Thank you, <?php echo htmlspecialchars($form['name']); ?>. We'll reply to <strong><?php echo htmlspecialchars($form['email']); ?></strong> within 24 hours.</p>
          <a href="<?php echo BASE_URL; ?>/index.php" class="btn btn--primary mt24">Back to Home</a>
        </div>
      <?php else: ?>
        <h2 class="h-card form-title">Send us a message</h2>
        <?php if ($errors): ?>
          <div class="form-errors">
            <?php foreach ($errors as $e): ?><div>⚠️ <?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>
          </div>
        <?php endif; ?>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" novalidate>
          <label>Your name
            <input type="text" name="name" value="<?php echo htmlspecialchars($form['name']); ?>" required>
          </label>
          <label>Email
            <input type="email" name="email" value="<?php echo htmlspecialchars($form['email']); ?>" required>
          </label>
          <label>Phone (optional)
            <input type="tel" name="phone" value="<?php echo htmlspecialchars($form['phone']); ?>">
          </label>
          <label>Message
            <textarea name="message" rows="5" required><?php echo htmlspecialchars($form['message']); ?></textarea>
          </label>
          <button type="submit" class="btn btn--primary btn--block btn--lg">Send Message</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php $hide_cta_strip = true; require_once __DIR__ . '/includes/footer.php'; ?>
