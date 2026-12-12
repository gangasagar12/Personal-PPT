<?php
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$is_home = ($uri === '/' || $uri === '' || $uri === '/index.php');
?>

<footer class="footer ed-footer">
  <div class="ed-wrap">
    <!-- Top Editorial Grid: Brand Stamp & Structured Columns -->
    <div class="ed-footer-top">
      <div class="ed-footer-brand">
        <a href="<?= $is_home ? '#home' : '/' ?>" class="ed-footer-logo" aria-label="Ganga Sagar Joshi Home">
          <span class="footer-avatar-wrap">
            <img src="/images/logo-square.png" alt="Ganga Sagar Joshi" class="footer-avatar-img" width="36" height="36" />
          </span>
          <span class="ed-footer-wordmark">GANGA SAGAR<span class="ed-brand-dot">.</span></span>
        </a>
        <p class="ed-footer-tagline">
          Full Stack Developer &bull; Co-Founder at Strataflow Technologies
        </p>
        <div class="ed-footer-status">
          <span class="ed-dot" aria-hidden="true"></span>
          <span>Available for projects &middot; Kathmandu, Nepal</span>
        </div>
      </div>

      <div class="ed-footer-cols">
        <div class="ed-footer-col">
          <span class="ed-footer-col-label">(NAVIGATION)</span>
          <nav class="ed-footer-nav" aria-label="Footer navigation">
            <a href="<?= $is_home ? '#home' : '/' ?>" class="ed-footer-link">Home</a>
            <a href="<?= $is_home ? '#about' : '/#about' ?>" class="ed-footer-link">About</a>
            <a href="/experience" class="ed-footer-link">Experience</a>
            <a href="/projects" class="ed-footer-link">Projects</a>
            <a href="/insights" class="ed-footer-link">Insights</a>
            <a href="<?= $is_home ? '#contact' : '/#contact' ?>" class="ed-footer-link">Contact</a>
          </nav>
        </div>

        <div class="ed-footer-col">
          <span class="ed-footer-col-label">(CONNECT)</span>
          <div class="ed-footer-nav">
            <a href="mailto:info@gangasagar.com.np" class="ed-footer-link">info@gangasagar.com.np ↗</a>
            <a href="https://github.com/gangasagar12" target="_blank" rel="noopener noreferrer" class="ed-footer-link">GitHub ↗</a>
            <a href="https://www.linkedin.com/in/ganga-sagar15" target="_blank" rel="noopener noreferrer" class="ed-footer-link">LinkedIn ↗</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Hairline Divider -->
    <div class="ed-footer-divider"></div>

    <!-- Bottom Row: Copyright & Monochrome Actions -->
    <div class="ed-footer-bottom">
      <p class="ed-footer-copy">
        &copy; <span id="year"><?= date('Y') ?></span> Ganga Sagar Joshi. All rights reserved.
        <span class="ed-footer-crafted">Crafted in Nepal.</span>
      </p>

      <div class="ed-footer-actions">
        <div class="ed-footer-socials">
          <a href="https://github.com/gangasagar12" target="_blank" rel="noopener noreferrer" aria-label="GitHub" title="GitHub" class="ed-footer-social-btn">
            <i class="bx bxl-github" aria-hidden="true"></i>
          </a>
          <a href="https://www.linkedin.com/in/ganga-sagar15" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn" class="ed-footer-social-btn">
            <i class="bx bxl-linkedin" aria-hidden="true"></i>
          </a>
          <a href="mailto:info@gangasagar.com.np" aria-label="Email" title="Email" class="ed-footer-social-btn">
            <i class="bx bx-envelope" aria-hidden="true"></i>
          </a>
        </div>

        <a href="#header" class="back-to-top ed-back-to-top" aria-label="Back to top" title="Back to top">
          <i class="bx bx-up-arrow-alt" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </div>
</footer>
