<!-- Pre-footer CTA strip -->
<?php if (!isset($hide_cta_strip)): ?>
<section class="cta-strip">
  <div class="container cta-strip-inner">
    <div>
      <h2>Ready to see your child shine? ✨</h2>
      <p>Book a FREE 1:1 trial class — no payment, no commitment.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>/book-trial.php" class="btn btn--light btn--lg">Book a FREE Trial</a>
  </div>
</section>
<?php endif; ?>

<!-- Footer -->
<footer class="footer">
  <div class="container footgrid">
    <div class="footcol footcol--brand">
      <a class="logo logo--light" href="<?php echo BASE_URL; ?>/index.php">
        <span class="logo-mark logo-mark--light">CY</span>
        <span><?php echo SITE_NAME; ?></span>
      </a>
      <p>One child. One mentor. Real attention. Live 1:1 online learning that helps every kid reach their full potential.</p>
      <div class="socials">
        <a href="#" class="soc" aria-label="Facebook">f</a>
        <a href="#" class="soc" aria-label="LinkedIn">in</a>
        <a href="#" class="soc" aria-label="Instagram">ig</a>
        <a href="#" class="soc" aria-label="YouTube">yt</a>
      </div>
    </div>
    <div class="footcol">
      <h4>Quick Links</h4>
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <a href="<?php echo BASE_URL; ?>/about.php">About Us</a>
      <a href="<?php echo BASE_URL; ?>/summer-camp.php">Summer Camp</a>
      <a href="<?php echo BASE_URL; ?>/blog.php">Blogs</a>
      <a href="<?php echo BASE_URL; ?>/contact.php">Contact</a>
    </div>
    <div class="footcol">
      <h4>Courses</h4>
      <?php foreach ($footer_courses as $fc): ?>
        <a href="<?php echo BASE_URL; ?>/courses.php"><?php echo htmlspecialchars($fc); ?></a>
      <?php endforeach; ?>
    </div>
    <div class="footcol">
      <h4>Contact</h4>
      <a href="mailto:<?php echo SITE_EMAIL; ?>">✉️ <?php echo SITE_EMAIL; ?></a>
      <a href="tel:<?php echo preg_replace('/\s+/', '', SITE_PHONE); ?>">📞 <?php echo SITE_PHONE; ?></a>
      <span class="foot-line">📍 <?php echo SITE_CITY; ?></span>
    </div>
  </div>
  <div class="container foot-bottom">
    <span>© <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</span>
    <span><a href="#">Privacy</a> · <a href="#">Terms</a> · <a href="#">Refund Policy</a></span>
  </div>
</footer>

<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
