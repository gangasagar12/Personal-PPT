<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title><?= htmlspecialchars($page_title ?? 'Technical Insights & Engineering Notes — Ganga Sagar Joshi') ?></title>

  <?php
  \App\Core\View::partial('seo_meta', [
      'seo_title' => $page_title ?? 'Technical Insights & Engineering Notes — Ganga Sagar Joshi',
      'seo_desc' => 'Technical engineering insights, software architecture deep dives, database design tutorials, and system engineering notes by Ganga Sagar Joshi.',
      'seo_canonical' => \App\Core\SEO::url('/insights'),
      'seo_image' => '/images/ganga-sagar-joshi-profile.jpeg',
      'seo_type' => 'blog'
  ]);
  ?>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

  <!-- Shared & Dedicated Styles -->
  <link rel="stylesheet" href="/css/style.css" />
  <link rel="stylesheet" href="/css/insights.css" />
</head>
<body class="editorial-page insights-page-body">

  <!-- ── Shared Navigation Bar & Mobile Drawer ── -->
  <?php \App\Core\View::partial('navbar', ['active_page' => 'insights']); ?>

  <!-- ── Light Paper Editorial Hero ── -->
  <section class="ed-page-hero" aria-label="Insights Journal">
    <div class="ed-wrap">
      <nav class="ed-breadcrumb" aria-label="Breadcrumb">
        <a href="/">Portfolio</a>
        <span>/</span>
        <span>Insights</span>
      </nav>

      <div class="ed-page-hero-row">
        <div>
          <span class="ed-kicker ed-kicker-ink"><span class="ed-dot"></span> (JOURNAL &middot; <?= count($posts ?? []) ?> ARTICLES)</span>
          <h1 class="ed-page-title">
            <span>ARTICLES &amp;</span>
            <span class="ed-muted-ink">INSIGHTS</span>
          </h1>
          <p class="ed-page-subtitle">
            Practical engineering notes, system architecture tutorials, and case studies on backend &amp; SaaS building.
          </p>
        </div>

        <div class="ed-page-stamp">
          <span>[STRATAFLOW · JOURNAL]</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Black Meta Bar ── -->
  <div class="eh-meta-bar-wrap">
    <div class="eh-meta-bar">
      <div class="eh-bar-est">TECHNICAL <span class="eh-bar-muted">JOURNAL</span></div>
      <a href="#insightsList" class="eh-bar-scroll">
        <span>ALL ARTICLES (<?= count($posts ?? []) ?>)</span>
        <span class="eh-scroll-disc" aria-hidden="true">
          <svg viewBox="0 0 14 14" fill="none">
            <path d="M7 2.5V11.5M7 11.5L3.2 7.7M7 11.5L10.8 7.7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </span>
      </a>
      <div class="eh-bar-details">STRATAFLOW NOTES</div>
    </div>
  </div>

  <!-- ── Main Editorial Journal Grid (#000000) ── -->
  <main class="ed-section ed-section-dark" id="insightsList">
    <div class="ed-wrap">

      <?php if (empty($posts)): ?>
        <div class="ed-empty-state" style="display:block;">
          <i class="bx bx-news" aria-hidden="true"></i>
          <h4>No articles published yet</h4>
          <p>New articles, tutorials, and development notes will appear here soon.</p>
        </div>
      <?php else: ?>
        <div class="ed-insights-grid">
          <?php foreach ($posts as $bIdx => $post):
            $bNum = str_pad((string)($bIdx + 1), 2, '0', STR_PAD_LEFT);
          ?>
          <a href="/insights/<?= urlencode($post['slug']) ?>"
             data-slug="<?= htmlspecialchars($post['slug']) ?>"
             class="ed-insight-card"
             title="<?= htmlspecialchars($post['title']) ?>">
            <div class="ed-insight-media">
              <img src="/<?= ltrim(htmlspecialchars($post['image'] ?? 'images/projectcard1.jpg'), '/') ?>"
                   alt="<?= htmlspecialchars($post['title']) ?>"
                   loading="lazy"
                   onerror="this.onerror=null; this.src='/images/projectcard1.jpg'" />
              <span class="ed-round-arrow" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
            </div>
            <div class="ed-insight-body">
              <span class="ed-insight-meta">[<?= $bNum ?>] &middot; <?= htmlspecialchars($post['category'] ?? 'Engineering') ?> &middot; <?= htmlspecialchars($post['read_time'] ?? '5 min read') ?></span>
              <h2 class="ed-insight-title"><?= htmlspecialchars($post['title']) ?></h2>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </main>

  <!-- ── Shared Portfolio Footer ── -->
  <?php \App\Core\View::partial('footer'); ?>

  <!-- Shared App JS -->
  <script src="/js/app.js"></script>
</body>
</html>
