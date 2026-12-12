<?php
/**
 * Ganga Sagar Joshi — Dynamic Project Details Case Study View
 * Built to match the exact dark hero banner & 2-column layout reference
 */

$title = $project['title'] ?? 'Project Case Study';
$categoryBadge = !empty($project['category_badge']) ? $project['category_badge'] : 'PROJECT';
$category = !empty($project['category']) ? $project['category'] : '';
$officialSite = !empty($project['official_site']) ? $project['official_site'] : '';
$clientName = !empty($project['client_name']) ? $project['client_name'] : '';
$location = !empty($project['location']) ? $project['location'] : '';
$liveUrl = !empty($project['live_url']) ? $project['live_url'] : '#';
$description = !empty($project['description']) ? $project['description'] : ($project['short_description'] ?? '');
$impact = !empty($project['impact']) ? $project['impact'] : '';
$features = !empty($project['features_array']) ? $project['features_array'] : [];
$screenshots = !empty($project['screenshots_array']) ? $project['screenshots_array'] : [];
$skills = !empty($project['skills_array']) ? $project['skills_array'] : [];

// Root path adjustment depending on whether we are in a subfolder or root
$isSubdir = isset($is_subdir) && $is_subdir;
$rootPrefix = $isSubdir ? '../' : '';

// Helper for tool badges
if (!function_exists('getTechBadgeInfo')) {
    function getTechBadgeInfo($skill) {
        $s = strtolower(trim($skill));
        if (strpos($s, 'django') !== false) {
            return ['name' => 'Django', 'badge_class' => 'tech-dj', 'symbol' => 'dj', 'is_text' => true];
        } elseif (strpos($s, 'python') !== false) {
            return ['name' => 'Python', 'badge_class' => 'tech-py', 'icon' => 'bxl-python', 'is_text' => false];
        } elseif (strpos($s, 'mysql') !== false) {
            return ['name' => 'MySQL', 'badge_class' => 'tech-mysql', 'icon' => 'bxs-data', 'is_text' => false];
        } elseif (strpos($s, 'postgres') !== false) {
            return ['name' => 'PostgreSQL', 'badge_class' => 'tech-postgres', 'icon' => 'bx-data', 'is_text' => false];
        } elseif (strpos($s, 'sqlite') !== false) {
            return ['name' => 'SQLite', 'badge_class' => 'tech-sqlite', 'icon' => 'bx-cylinder', 'is_text' => false];
        } elseif (strpos($s, 'html') !== false) {
            return ['name' => 'HTML', 'badge_class' => 'tech-html', 'symbol' => '5', 'is_text' => true];
        } elseif (strpos($s, 'css') !== false) {
            return ['name' => 'CSS', 'badge_class' => 'tech-css', 'symbol' => '3', 'is_text' => true];
        } elseif (strpos($s, 'javascript') !== false || $s === 'js') {
            return ['name' => 'JS', 'badge_class' => 'tech-js', 'symbol' => 'JS', 'is_text' => true];
        } elseif (strpos($s, 'docker') !== false) {
            return ['name' => 'Docker', 'badge_class' => 'tech-docker', 'icon' => 'bxl-docker', 'is_text' => false];
        } elseif (strpos($s, 'redis') !== false) {
            return ['name' => 'Redis', 'badge_class' => 'tech-redis', 'icon' => 'bx-server', 'is_text' => false];
        } else {
            return ['name' => trim($skill), 'badge_class' => 'tech-default', 'icon' => 'bx-code-alt', 'is_text' => false];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title><?= htmlspecialchars($title) ?> — Case Study | Ganga Sagar Joshi</title>

  <?php
  $projectSlug = $project['slug'] ?? \App\Models\FeaturedProject::slugify($title);
  $projectDesc = !empty($project['short_description']) ? $project['short_description'] : (!empty($project['description']) ? mb_strimwidth(strip_tags($project['description']), 0, 160, '...') : 'Detailed software engineering case study by Ganga Sagar Joshi.');
  $projectImg = !empty($project['image_url']) ? $project['image_url'] : '/images/logo-square.png';

  $projectSchema = [
      '@type' => 'SoftwareApplication',
      'name' => $title,
      'description' => $projectDesc,
      'applicationCategory' => 'BusinessApplication',
      'operatingSystem' => 'Web, Cloud',
      'author' => [
          '@type' => 'Person',
          'name' => 'Ganga Sagar Joshi'
      ]
  ];

  \App\Core\View::partial('seo_meta', [
      'seo_title' => $title . ' — Case Study | Ganga Sagar Joshi',
      'seo_desc' => $projectDesc,
      'seo_canonical' => \App\Core\SEO::url('/works/' . $projectSlug),
      'seo_image' => $projectImg,
      'seo_type' => 'article',
      'seo_custom_schema' => $projectSchema
  ]);
  ?>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

  <!-- Stylesheets -->
  <link rel="stylesheet" href="/css/style.css" />
  <link rel="stylesheet" href="/css/insights.css" />
</head>
<body class="editorial-page project-detail-page-body">

  <!-- ── Shared Navigation Bar & Mobile Drawer ── -->
  <?php \App\Core\View::partial('navbar', ['active_page' => 'projects']); ?>

  <!-- ─── Light Paper Editorial Case Study Hero ──────────────── -->
  <section class="ed-page-hero" aria-label="Project Case Study Header">
    <div class="ed-wrap">
      <nav class="ed-breadcrumb" aria-label="Breadcrumb">
        <a href="/">Home</a>
        <span>/</span>
        <a href="/projects">Works</a>
        <span>/</span>
        <span><?= htmlspecialchars($project['title'] ?? $title) ?></span>
      </nav>

      <div class="ed-case-tags">
        <span class="ed-case-pill-dark"><?= htmlspecialchars($categoryBadge) ?></span>
        <?php if (!empty($officialSite)): ?>
        <span class="ed-case-pill-light"><?= htmlspecialchars($officialSite) ?></span>
        <?php endif; ?>
      </div>

      <h1 class="ed-case-hero-title">
        <?= htmlspecialchars($project['title'] ?? $title) ?>
      </h1>

      <?php if (!empty($clientName) || !empty($officialSite) || (!empty($liveUrl) && $liveUrl !== '#') || !empty($location)): ?>
      <div class="ed-case-hero-meta">
        <?php if (!empty($clientName)): ?>
        <div><span class="ed-case-meta-k">CLIENT</span> <strong><?= htmlspecialchars($clientName) ?></strong></div>
        <?php endif; ?>
        <?php if (!empty($location)): ?>
        <div><span class="ed-case-meta-k">LOCATION</span> <strong><?= htmlspecialchars($location) ?></strong></div>
        <?php endif; ?>
        <?php if (!empty($officialSite)): ?>
        <div><span class="ed-case-meta-k">OFFICIAL SITE</span> <a href="https://<?= htmlspecialchars($officialSite) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($officialSite) ?> ↗</a></div>
        <?php elseif (!empty($liveUrl) && $liveUrl !== '#'): ?>
        <div><span class="ed-case-meta-k">LIVE PREVIEW</span> <a href="<?= htmlspecialchars($liveUrl) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars(parse_url($liveUrl, PHP_URL_HOST) ?: 'Live Demo') ?> ↗</a></div>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ─── Main Details 2-Column Editorial Section (#000000) ──────── -->
  <main class="ed-case-section">
    <div class="ed-wrap">
      <div class="ed-case-grid">

        <!-- Left Column: Primary Content -->
        <div class="ed-case-main">
          <!-- Main Hero Showcase Screenshot -->
          <div class="ed-case-showcase">
            <img src="/<?= ltrim(htmlspecialchars($project['image'] ?? 'images/projectcard1.jpg'), '/') ?>" alt="<?= htmlspecialchars($project['title'] ?? $title) ?>" onerror="this.onerror=null; this.src='/images/projectcard1.jpg'" />
          </div>

          <!-- Section 1: Project Introduction -->
          <section class="ed-case-block">
            <span class="ed-kicker"><span class="ed-dot"></span> (01 / PROJECT INTRODUCTION)</span>
            <h2 class="ed-case-heading">Architecture &amp; Overview</h2>
            <p class="ed-case-intro">
              <?= nl2br(htmlspecialchars($description)) ?>
            </p>
          </section>

          <!-- Section 2: Core Features & System Capabilities -->
          <?php if (!empty($features)): ?>
          <section class="ed-case-block">
            <span class="ed-kicker"><span class="ed-dot"></span> (02 / SYSTEM CAPABILITIES)</span>
            <h2 class="ed-case-heading">Core Features</h2>
            <ul class="ed-case-features">
              <?php foreach ($features as $f): ?>
              <li>
                <span class="ed-check-mini" aria-hidden="true"><i class="bx bx-check"></i></span>
                <span><?= htmlspecialchars($f) ?></span>
              </li>
              <?php endforeach; ?>
            </ul>
          </section>
          <?php endif; ?>

          <!-- Section 3: Demo Screenshots & Application Interface -->
          <?php if (!empty($screenshots)): ?>
          <section class="ed-case-block">
            <span class="ed-kicker"><span class="ed-dot"></span> (03 / SYSTEM PREVIEWS &amp; UI WALKTHROUGH)</span>
            <h2 class="ed-case-heading">Demo Screenshots</h2>

            <div class="ed-screenshots-grid">
              <?php foreach ($screenshots as $s):
                $sSrc = '/' . ltrim(htmlspecialchars($s['src']), '/');
                $sTitle = htmlspecialchars($s['title'] ?? 'Interface Preview');
              ?>
              <div class="ed-shot-card" onclick="openLightbox('<?= $sSrc ?>', '<?= addslashes($sTitle) ?>')">
                <img src="<?= $sSrc ?>" alt="<?= $sTitle ?>" loading="lazy" />
                <div class="ed-shot-zoom">
                  <span>Zoom</span>
                  <i class="bx bx-expand-alt" aria-hidden="true"></i>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </section>
          <?php endif; ?>

          <!-- Section 4: Business Impact & Results -->
          <?php if (!empty($impact)): ?>
          <section class="ed-case-block">
            <span class="ed-kicker"><span class="ed-dot"></span> (04 / OUTCOMES)</span>
            <h2 class="ed-case-heading">Business Impact &amp; Results</h2>
            <div class="ed-impact-box">
              <p><?= nl2br(htmlspecialchars($impact)) ?></p>
            </div>
          </section>
          <?php endif; ?>
        </div>

        <!-- Right Column: Sticky Editorial Sidebar -->
        <aside class="ed-case-sidebar" aria-label="Project details sidebar">

          <!-- Project Overview Card -->
          <div class="ed-side-box">
            <span class="ed-kicker"><span class="ed-dot"></span> (PROJECT OVERVIEW)</span>

            <div class="ed-overview-list">
              <div class="ed-overview-item">
                <span class="ed-overview-label">PROJECT CATEGORY</span>
                <span class="ed-overview-val"><?= htmlspecialchars(!empty($category) ? $category : 'Software Engineering') ?></span>
              </div>

              <?php if (!empty($clientName)): ?>
              <div class="ed-overview-item">
                <span class="ed-overview-label">ORGANIZATION / CLIENT</span>
                <span class="ed-overview-val"><?= htmlspecialchars($clientName) ?></span>
              </div>
              <?php endif; ?>

              <?php if (!empty($officialSite)): ?>
              <div class="ed-overview-item">
                <span class="ed-overview-label">OFFICIAL SITE</span>
                <a href="https://<?= htmlspecialchars($officialSite) ?>" target="_blank" rel="noopener noreferrer" class="ed-overview-val ed-overview-link">
                  <?= htmlspecialchars($officialSite) ?> ↗
                </a>
              </div>
              <?php endif; ?>

              <?php if (!empty($location)): ?>
              <div class="ed-overview-item">
                <span class="ed-overview-label">LOCATION</span>
                <span class="ed-overview-val"><?= htmlspecialchars($location) ?></span>
              </div>
              <?php endif; ?>
            </div>

            <div class="ed-side-divider"></div>

            <!-- Technologies Utilized -->
            <div class="ed-tech-block">
              <div class="ed-tech-head">
                <span class="ed-overview-label" style="margin-bottom:0;">TECHNOLOGIES UTILIZED</span>
                <span class="ed-index-stamp"><?= count($skills) ?> TOOLS</span>
              </div>

              <div class="ed-case-skills">
                <?php foreach ($skills as $skill):
                  $t = getTechBadgeInfo($skill);
                ?>
                <span class="ed-skill-chip ed-chip-sm">
                  <?php if ($t['is_text']): ?>
                    <span class="ed-chip-mono"><?= htmlspecialchars($t['symbol']) ?></span>
                  <?php else: ?>
                    <i class="bx <?= htmlspecialchars($t['icon']) ?>" aria-hidden="true"></i>
                  <?php endif; ?>
                  <?= htmlspecialchars($t['name']) ?>
                </span>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="ed-side-actions">
              <?php if (!empty($liveUrl) && $liveUrl !== '#'): ?>
              <a href="<?= htmlspecialchars($liveUrl) ?>" target="_blank" rel="noopener noreferrer" class="ed-pill-btn ed-pill-white" style="width:100%;">
                <span>Visit Live System</span>
                <span class="ed-arrow" aria-hidden="true">↗</span>
              </a>
              <?php endif; ?>

              <a href="/projects" class="ed-pill-btn ed-pill-outline" style="width:100%;">
                <span>&larr; Back to Works</span>
              </a>
            </div>
          </div>

          <!-- Light Paper Inquiry Card -->
          <div class="ed-side-paper">
            <span class="ed-kicker ed-kicker-ink"><span class="ed-dot"></span> (CUSTOM BUILD)</span>
            <h3 class="ed-side-paper-title">Need a Similar Platform?</h3>
            <p class="ed-side-paper-desc">
              We can architect and engineer a custom system tailored for your business workflow.
            </p>
            <a href="/#contact" class="ed-pill-btn ed-pill-ink">
              <span>Get in Touch</span>
              <span class="ed-arrow" aria-hidden="true">↗</span>
            </a>
          </div>

        </aside>

      </div>
    </div>
  </main>

  <!-- ── Shared Portfolio Footer ── -->
  <?php \App\Core\View::partial('footer'); ?>

  <!-- Shared App JS -->
  <script src="/js/app.js"></script>

  <!-- ─── Interactive Lightbox for Screenshot Preview ─────────── -->
  <div class="lightbox-backdrop ed-lightbox" id="lightboxModal" onclick="closeLightbox(event)">
    <div class="lightbox-content ed-lightbox-content">
      <button type="button" class="lightbox-close ed-lightbox-close" onclick="closeLightbox(event)" aria-label="Close preview">&times;</button>
      <img id="lightboxImg" src="" alt="Screenshot Full View" />
      <div class="lightbox-caption ed-lightbox-caption" id="lightboxCaption"></div>
    </div>
  </div>

  <script>
    function openLightbox(src, caption) {
      const modal = document.getElementById('lightboxModal');
      const img = document.getElementById('lightboxImg');
      const cap = document.getElementById('lightboxCaption');
      if (!modal || !img) return;
      img.src = src;
      cap.textContent = caption || '';
      modal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox(e) {
      const modal = document.getElementById('lightboxModal');
      if (!modal) return;
      if (e.target.id === 'lightboxModal' || e.target.classList.contains('lightbox-close')) {
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
      }
    }

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        const modal = document.getElementById('lightboxModal');
        if (modal && modal.classList.contains('is-open')) {
          modal.classList.remove('is-open');
          document.body.style.overflow = '';
        }
      }
    });
  </script>
</body>
</html>
