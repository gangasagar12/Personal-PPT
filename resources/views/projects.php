<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title><?= htmlspecialchars($page_title ?? 'All Projects & Engineering Showcase — Ganga Sagar Joshi') ?></title>

  <?php
  \App\Core\View::partial('seo_meta', [
      'seo_title' => $page_title ?? 'All Projects & Engineering Showcase — Ganga Sagar Joshi',
      'seo_desc' => 'Explore production web applications, SaaS platforms, Django backends, and technical coursework projects built by Ganga Sagar Joshi.',
      'seo_canonical' => \App\Core\SEO::url('/projects'),
      'seo_image' => '/images/ganga-sagar-joshi-profile.jpeg',
      'seo_type' => 'website'
  ]);
  ?>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

  <!-- Shared & Page Styles -->
  <link rel="stylesheet" href="/css/style.css" />
  <link rel="stylesheet" href="/css/projects.css" />
</head>
<body class="editorial-page projects-page-body">

  <!-- ── Shared Navigation Bar & Mobile Drawer ── -->
  <?php \App\Core\View::partial('navbar', ['active_page' => 'projects']); ?>

  <?php
    $countFeatured = count($featured_projects ?? []);
    $countAcademic = count($academic_projects ?? []);
    $countOther = count($other_projects ?? []);
    $countTotal = $countFeatured + $countAcademic + $countOther;
  ?>

  <!-- ── Light Paper Archive Hero ── -->
  <section class="ed-page-hero" aria-label="Projects Archive Header">
    <div class="ed-wrap">
      <nav class="ed-breadcrumb" aria-label="Breadcrumb">
        <a href="/">Portfolio</a>
        <span>/</span>
        <span>Projects Archive</span>
      </nav>

      <div class="ed-page-hero-row">
        <div>
          <span class="ed-kicker ed-kicker-ink"><span class="ed-dot"></span> (PORTFOLIO ARCHIVE &middot; <?= $countTotal ?> WORKS)</span>
          <h1 class="ed-page-title">
            <span>ALL PROJECTS &amp;</span>
            <span class="ed-muted-ink">WORK SHOWCASE</span>
          </h1>
          <p class="ed-page-subtitle">
            A curated archive of production web applications, SaaS platforms, backend systems, and university coursework.
          </p>
        </div>

        <!-- White Segmented Filter Pill -->
        <div class="ed-segmented-filter ed-projects-filter" role="tablist" aria-label="Project category filters">
          <button class="project-tab-btn active" data-filter="all" role="tab" aria-selected="true">
            <span>All</span>
            <span class="tab-badge"><?= $countTotal ?></span>
          </button>
          <button class="project-tab-btn" data-filter="featured" role="tab" aria-selected="false">
            <span>Featured</span>
            <span class="tab-badge"><?= $countFeatured ?></span>
          </button>
          <button class="project-tab-btn" data-filter="academic" role="tab" aria-selected="false">
            <span>Academic</span>
            <span class="tab-badge"><?= $countAcademic ?></span>
          </button>
          <button class="project-tab-btn" data-filter="other" role="tab" aria-selected="false">
            <span>Other</span>
            <span class="tab-badge"><?= $countOther ?></span>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Main Projects Archive Content (#000000) ── -->
  <main class="ed-section ed-section-dark">
    <div class="ed-wrap">

      <div class="ed-archive-grid" id="projectsGrid">

        <!-- ── 1. Featured Projects ── -->
        <?php foreach ($featured_projects ?? [] as $fp):
          $slug = !empty($fp['slug']) ? $fp['slug'] : \App\Models\FeaturedProject::slugify($fp['title']);
          $detailUrl = "/works/" . urlencode($slug);
          $fpImage = !empty($fp['image']) ? $fp['image'] : 'images/projectcard1.jpg';
          $fpDesc = !empty($fp['short_description']) ? $fp['short_description'] : $fp['description'];
        ?>
        <article class="ed-archive-card project-archive-card" data-category="featured">
          <a href="<?= $detailUrl ?>" class="ed-archive-media" aria-label="<?= htmlspecialchars($fp['title']) ?>">
            <img src="/<?= ltrim(htmlspecialchars($fpImage), '/') ?>"
                 alt="<?= htmlspecialchars($fp['title']) ?>"
                 loading="lazy"
                 onerror="this.onerror=null; this.src='/images/projectcard1.jpg'" />
            <span class="ed-archive-pill">Featured Project</span>
            <span class="ed-round-arrow" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none">
                <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </a>

          <div class="ed-archive-body">
            <h3 class="ed-archive-title">
              <a href="<?= $detailUrl ?>"><?= htmlspecialchars($fp['title']) ?></a>
            </h3>

            <p class="ed-archive-desc"><?= htmlspecialchars($fpDesc) ?></p>

            <div class="ed-archive-skills">
              <?php foreach (array_slice($fp['skills_array'] ?? [], 0, 4) as $s): ?>
                <span class="ed-skill-chip ed-chip-sm"><?= htmlspecialchars($s) ?></span>
              <?php endforeach; ?>
            </div>

            <div class="ed-project-foot">
              <a href="<?= $detailUrl ?>" class="ed-text-link">Case Study ↗</a>
              <?php if (!empty($fp['live_url'])): ?>
              <a href="<?= htmlspecialchars($fp['live_url']) ?>" target="_blank" rel="noopener noreferrer" class="ed-text-link ed-text-link-muted" title="Visit Live Platform">Live Site ↗</a>
              <?php endif; ?>
            </div>
          </div>
        </article>
        <?php endforeach; ?>

        <!-- ── 2. Key Academic Projects ── -->
        <?php foreach ($academic_projects ?? [] as $ap):
          $apImage = !empty($ap['image']) ? $ap['image'] : 'images/projectcard2.jpg';
          $apShortDesc = $ap['description'];
          $apDetailedDesc = !empty($ap['detailed_description']) ? $ap['detailed_description'] : $ap['description'];
        ?>
        <article class="ed-archive-card project-archive-card academic-project-card"
                 data-category="academic"
                 tabindex="0"
                 role="button"
                 data-academic-modal-trigger
                 data-title="<?= htmlspecialchars($ap['title'], ENT_QUOTES) ?>"
                 data-image="/<?= ltrim(htmlspecialchars($apImage), '/') ?>"
                 data-short-desc="<?= htmlspecialchars($apShortDesc, ENT_QUOTES) ?>"
                 data-detailed-desc="<?= htmlspecialchars($apDetailedDesc, ENT_QUOTES) ?>"
                 data-skills="<?= htmlspecialchars($ap['skills'], ENT_QUOTES) ?>"
                 aria-haspopup="dialog"
                 aria-label="View details for <?= htmlspecialchars($ap['title']) ?>">

          <div class="ed-archive-media">
            <img src="/<?= ltrim(htmlspecialchars($apImage), '/') ?>"
                 alt="<?= htmlspecialchars($ap['title']) ?>"
                 loading="lazy"
                 onerror="this.onerror=null; this.src='/images/projectcard2.jpg'" />
            <span class="ed-archive-pill">BCA Academic</span>
            <span class="ed-round-arrow" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none">
                <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </div>

          <div class="ed-archive-body">
            <h3 class="ed-archive-title"><?= htmlspecialchars($ap['title']) ?></h3>
            <p class="ed-archive-desc"><?= htmlspecialchars($apShortDesc) ?></p>

            <div class="ed-archive-skills">
              <?php foreach (array_slice($ap['skills_array'] ?? [], 0, 4) as $ask): ?>
                <span class="ed-skill-chip ed-chip-sm"><?= htmlspecialchars($ask) ?></span>
              <?php endforeach; ?>
            </div>

            <div class="ed-project-foot">
              <span class="ed-text-link">View Project Details ↗</span>
              <span class="ed-text-link ed-text-link-muted">Coursework</span>
            </div>
          </div>
        </article>
        <?php endforeach; ?>

        <!-- ── 3. Some Other Projects ── -->
        <?php foreach ($other_projects ?? [] as $op):
          $opImage = !empty($op['image']) ? $op['image'] : 'images/projectcard3.webp';
          $githubUrl = !empty($op['github_url']) ? $op['github_url'] : 'https://github.com/gangasagar12';
        ?>
        <article class="ed-archive-card project-archive-card" data-category="other">
          <a href="<?= htmlspecialchars($githubUrl) ?>" target="_blank" rel="noopener noreferrer" class="ed-archive-media" aria-label="<?= htmlspecialchars($op['title']) ?>">
            <img src="/<?= ltrim(htmlspecialchars($opImage), '/') ?>"
                 alt="<?= htmlspecialchars($op['title']) ?>"
                 loading="lazy"
                 onerror="this.onerror=null; this.src='/images/projectcard3.webp'" />
            <span class="ed-archive-pill"><?= htmlspecialchars($op['category'] ?? 'Software Tool') ?></span>
            <span class="ed-round-arrow" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none">
                <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </a>

          <div class="ed-archive-body">
            <h3 class="ed-archive-title">
              <a href="<?= htmlspecialchars($githubUrl) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($op['title']) ?></a>
            </h3>

            <p class="ed-archive-desc"><?= htmlspecialchars($op['description']) ?></p>

            <div class="ed-archive-skills">
              <?php foreach (array_slice($op['skills_array'] ?? [], 0, 4) as $osk): ?>
                <span class="ed-skill-chip ed-chip-sm"><?= htmlspecialchars($osk) ?></span>
              <?php endforeach; ?>
            </div>

            <div class="ed-project-foot">
              <a href="<?= htmlspecialchars($githubUrl) ?>" target="_blank" rel="noopener noreferrer" class="ed-text-link">Explore Source Code ↗</a>
              <span class="ed-text-link ed-text-link-muted">GitHub</span>
            </div>
          </div>
        </article>
        <?php endforeach; ?>

        <!-- Empty State (Fallback for filters) -->
        <div class="projects-empty-state ed-empty-state" id="projectsEmptyState">
          <i class="bx bx-folder-open" aria-hidden="true"></i>
          <h4>No projects found</h4>
          <p>No projects match the selected category filter at this time.</p>
        </div>

      </div>

    </div>
  </main>

  <!-- ── Academic Project Details Modal (Popup on Card Click) ── -->
  <div class="academic-modal" id="academicDetailModal" aria-hidden="true" role="dialog" aria-labelledby="academicModalTitle">
    <div class="academic-modal-backdrop" data-close-academic-modal></div>
    <div class="academic-modal-dialog">
      <button type="button" class="academic-modal-close" data-close-academic-modal aria-label="Close modal">
        <i class="bx bx-x" aria-hidden="true"></i>
      </button>
      <div class="academic-modal-media">
        <img id="academicModalImg" src="/images/projectcard2.jpg" alt="Academic Project Preview" />
        <span class="academic-modal-tag" id="academicModalTag">University Coursework</span>
      </div>
      <div class="academic-modal-body">
        <div class="academic-modal-header">
          <span class="section-tag" style="margin-bottom:0.35rem; display:inline-block;">Kantipur City College &bull; BCA</span>
          <h3 id="academicModalTitle" class="academic-modal-title">Project Title</h3>
        </div>
        <div class="academic-modal-content">
          <h4 class="academic-modal-subheading">Project Architecture &amp; Implementation</h4>
          <p id="academicModalDesc" class="academic-modal-desc"></p>
        </div>
        <div class="academic-modal-tech-wrap">
          <h5 class="academic-modal-tech-title">Technologies &amp; Core Concepts</h5>
          <div id="academicModalSkills" class="academic-modal-skills"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ── Shared Portfolio Footer ── -->
  <?php \App\Core\View::partial('footer'); ?>

  <!-- Shared App JS -->
  <script src="/js/app.js"></script>

  <!-- Page Specific Scripts -->
  <script>
    (function () {
      // ── Instant Category Filter Tabs ──
      const filterTabs = document.querySelectorAll('.project-tab-btn');
      const projectCards = document.querySelectorAll('.project-archive-card');
      const emptyState = document.getElementById('projectsEmptyState');

      if (!filterTabs.length || !projectCards.length) return;

      filterTabs.forEach(tab => {
        tab.addEventListener('click', function (e) {
          e.preventDefault();

          const filter = this.getAttribute('data-filter');

          filterTabs.forEach(t => {
            t.classList.remove('active');
            t.setAttribute('aria-selected', 'false');
          });
          this.classList.add('active');
          this.setAttribute('aria-selected', 'true');

          let visibleCount = 0;

          projectCards.forEach(card => {
            const category = card.getAttribute('data-category');
            if (filter === 'all' || category === filter) {
              card.style.display = 'flex';
              card.style.opacity = '1';
              card.style.transform = 'translateY(0)';
              visibleCount++;
            } else {
              card.style.display = 'none';
            }
          });

          if (emptyState) {
            emptyState.style.display = (visibleCount === 0) ? 'block' : 'none';
          }
        });
      });
    })();
  </script>
</body>
</html>
