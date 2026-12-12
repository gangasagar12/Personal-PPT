<?php
/**
 * Shared Portfolio Navigation Bar & Mobile Drawer
 * Provides unified desktop header, mobile slide-in drawer, and active link states
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$active_page = $active_page ?? (
    (strpos($uri, '/project') !== false || strpos($uri, '/works') !== false) ? 'projects' :
    (strpos($uri, '/experience') !== false ? 'experience' :
    (strpos($uri, '/profile') !== false ? 'profile' :
    (strpos($uri, '/insight') !== false ? 'insights' :
    'home')))
);
$is_home = ($active_page === 'home' && ($uri === '/' || $uri === '' || $uri === '/index.php'));
?>

<!-- Scroll progress indicator -->
<div class="scroll-progress" id="scrollProgress"></div>

<!-- ── Main Navigation Header ── -->
<header class="header" id="header">
  <div class="header-container">
    <!-- Left: Personal Branding -->
    <a class="brand" href="<?= $is_home ? '#home' : '/' ?>" aria-label="Ganga Sagar Joshi Home">
      <div class="brand-info">
        <span class="brand-name">GANGA SAGAR<span class="ed-brand-dot">.</span></span>
      </div>
    </a>

    <!-- Center: Desktop Segmented Pill Navigation (Orvante Style) -->
    <nav class="navbar ed-nav-pill" id="desktopNav" aria-label="Primary navigation">
      <span class="ed-nav-indicator" id="edNavIndicator" aria-hidden="true"></span>
      <a href="<?= $is_home ? '#home' : '/' ?>" class="nav-link <?= $active_page === 'home' ? 'active is-lit' : '' ?>">Home</a>
      <a href="<?= $is_home ? '#about' : '/#about' ?>" class="nav-link <?= $active_page === 'about' ? 'active is-lit' : '' ?>">About</a>
      <a href="/experience" class="nav-link <?= $active_page === 'experience' ? 'active is-lit' : '' ?>">Experience</a>
      <a href="<?= $is_home ? '#services' : '/#services' ?>" class="nav-link <?= $active_page === 'services' ? 'active is-lit' : '' ?>">Services</a>
      <a href="/projects" class="nav-link <?= $active_page === 'projects' ? 'active is-lit' : '' ?>">Projects</a>
      <a href="/insights" class="nav-link <?= $active_page === 'insights' ? 'active is-lit' : '' ?>">Insights</a>
      <a href="<?= $is_home ? '#contact' : '/#contact' ?>" class="nav-link <?= $active_page === 'contact' ? 'active is-lit' : '' ?>">Contact</a>
    </nav>

    <!-- Right: Let's Talk Action Button & Mobile Hamburger -->
    <div class="nav-actions">
      <a href="<?= $is_home ? '#contact' : '/#contact' ?>" class="btn-talk" aria-label="Let's Talk">
        <span>Let's Talk</span>
        <i class="bx bx-right-arrow-alt" aria-hidden="true"></i>
      </a>

      <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark theme"
        title="Switch to dark theme" aria-pressed="false">
        <i class="bx bx-moon" aria-hidden="true"></i>
      </button>

      <button class="hamburger" id="hamburger" aria-label="Toggle navigation menu" aria-expanded="false"
        aria-controls="mobileDrawer">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
      </button>
    </div>
  </div>
</header>

<!-- Mobile slide-in drawer -->
<div class="mobile-drawer" id="mobileDrawer" role="dialog" aria-label="Mobile navigation menu" aria-hidden="true">
  <div class="drawer-header">
    <div class="drawer-meta">
      <span class="drawer-name">Ganga Sagar</span>
      <span class="drawer-status"><span class="status-indicator"></span> Available for work</span>
    </div>
    <button class="drawer-close" id="drawerClose" aria-label="Close menu">
      <i class="bx bx-x" aria-hidden="true"></i>
    </button>
  </div>

  <nav class="drawer-nav" aria-label="Mobile navigation">
    <a href="<?= $is_home ? '#home' : '/' ?>" class="drawer-link <?= $active_page === 'home' ? 'active' : '' ?>"><i class="bx bx-home-alt-2"></i><span>Home</span></a>
    <a href="<?= $is_home ? '#about' : '/#about' ?>" class="drawer-link <?= $active_page === 'about' ? 'active' : '' ?>"><i class="bx bx-user"></i><span>About</span></a>
    <a href="/experience" class="drawer-link <?= $active_page === 'experience' ? 'active' : '' ?>"><i class="bx bx-briefcase"></i><span>Experience</span></a>
    
    <a href="<?= $is_home ? '#services' : '/#services' ?>" class="drawer-link <?= $active_page === 'services' ? 'active' : '' ?>"><i class="bx bx-wrench"></i><span>Services</span></a>
    <a href="/projects" class="drawer-link <?= $active_page === 'projects' ? 'active' : '' ?>"><i class="bx bx-folder"></i><span>Projects</span></a>
    <a href="/insights" class="drawer-link <?= $active_page === 'insights' ? 'active' : '' ?>"><i class="bx bx-bulb"></i><span>Insights</span></a>
    <a href="<?= $is_home ? '#contact' : '/#contact' ?>" class="drawer-link <?= $active_page === 'contact' ? 'active' : '' ?>"><i class="bx bx-envelope"></i><span>Contact</span></a>
  </nav>

  <div class="drawer-footer" style="margin-top:auto; padding-top:1.25rem; border-top:1px solid var(--bdr, #e2e8f0);">
    <button class="theme-toggle theme-toggle-drawer" type="button" data-theme-toggle aria-label="Switch to dark theme"
      title="Switch to dark theme" aria-pressed="false">
      <i class="bx bx-moon" aria-hidden="true"></i>
      <span data-theme-label>Dark theme</span>
    </button>
    <a href="<?= $is_home ? '#contact' : '/#contact' ?>" class="btn-talk" style="width:100%; justify-content:center;">
      <span>Let's Talk</span>
      <i class="bx bx-right-arrow-alt"></i>
    </a>
  </div>
</div>

<!-- Backdrop Overlay for Mobile Drawer -->
<div class="drawer-backdrop" id="drawerBackdrop"></div>

<!-- Sliding Segmented Nav Pill Controller -->
<script>
  (function () {
    const nav = document.getElementById('desktopNav');
    const indicator = document.getElementById('edNavIndicator');
    if (!nav || !indicator) return;

    const links = Array.from(nav.querySelectorAll('.nav-link'));
    let activeLink = links.find(l => l.classList.contains('active')) || links[0];

    function movePill(target, immediate) {
      if (!target || nav.offsetParent === null) return;
      if (immediate) indicator.style.transition = 'none';
      indicator.style.width = target.offsetWidth + 'px';
      indicator.style.transform = 'translateX(' + target.offsetLeft + 'px)';
      if (immediate) {
        indicator.getBoundingClientRect();
        indicator.style.transition = '';
      }
      links.forEach(l => l.classList.toggle('is-lit', l === target));
    }

    movePill(activeLink, true);
    window.addEventListener('resize', () => movePill(activeLink, true));

    links.forEach(link => {
      link.addEventListener('mouseenter', () => movePill(link, false));
      link.addEventListener('focus', () => movePill(link, false));
      link.addEventListener('click', () => {
        if (activeLink) activeLink.classList.remove('active');
        activeLink = link;
        activeLink.classList.add('active');
        movePill(activeLink, false);
      });
    });

    nav.addEventListener('mouseleave', () => {
      activeLink = links.find(l => l.classList.contains('active')) || activeLink;
      movePill(activeLink, false);
    });
  })();
</script>
