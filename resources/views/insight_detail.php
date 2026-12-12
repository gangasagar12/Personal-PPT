<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title id="metaTitle"><?= htmlspecialchars(($post['title'] ?? 'Insight Detail') . ' — Ganga Sagar Joshi') ?></title>

  <?php
  $postTitle = ($post['title'] ?? 'Insight Detail') . ' — Ganga Sagar Joshi';
  $postDesc = !empty($post['excerpt']) ? $post['excerpt'] : (!empty($post['content']) ? mb_strimwidth(strip_tags($post['content']), 0, 160, '...') : 'Technical engineering insights by Ganga Sagar Joshi.');
  $postSlug = $post['slug'] ?? 'article';
  $postImg = !empty($post['image']) ? $post['image'] : '/images/logo-square.png';

  $articleSchema = [
      '@type' => 'TechArticle',
      'headline' => $post['title'] ?? 'Technical Article',
      'description' => $postDesc,
      'image' => str_starts_with($postImg, 'http') ? $postImg : \App\Core\SEO::baseUrl() . '/' . ltrim($postImg, '/'),
      'author' => [
          '@type' => 'Person',
          'name' => 'Ganga Sagar Joshi'
      ],
      'publisher' => [
          '@type' => 'Organization',
          'name' => 'Strataflow Technologies Pvt. Ltd.'
      ],
      'datePublished' => !empty($post['created_at']) ? date('c', strtotime($post['created_at'])) : date('c')
  ];

  \App\Core\View::partial('seo_meta', [
      'seo_title' => $postTitle,
      'seo_desc' => $postDesc,
      'seo_canonical' => \App\Core\SEO::url('/insights/' . $postSlug),
      'seo_image' => $postImg,
      'seo_type' => 'article',
      'seo_custom_schema' => $articleSchema
  ]);
  ?>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

  <!-- Shared & Dedicated Styles -->
  <link rel="stylesheet" href="/css/style.css" />
  <link rel="stylesheet" href="/css/insights.css" />
</head>
<body class="editorial-page insight-detail-page-body">

  <!-- ── Shared Navigation Bar & Mobile Drawer ── -->
  <?php \App\Core\View::partial('navbar', ['active_page' => 'insights']); ?>

  <!-- ── Pure Black Editorial Reading Experience ── -->
  <main class="ed-article-section">
    <div class="ed-wrap">

      <!-- Breadcrumb Navigation -->
      <nav class="ed-article-breadcrumb" aria-label="Breadcrumb">
        <a href="/insights" class="ed-crumb-pill">
          <i class="bx bx-arrow-back" aria-hidden="true"></i>
          <span>All Insights</span>
        </a>
        <span class="ed-crumb-sep">/</span>
        <span class="ed-crumb-current" id="breadcrumbTitle"><?= htmlspecialchars($post['title'] ?? 'Insight Detail') ?></span>
      </nav>

      <div class="ed-article-grid">

        <!-- Left Column: Full Editorial Article -->
        <article class="ed-article-card">
          <header class="ed-article-header">
            <span class="ed-article-cat" id="articleCategory"><?= htmlspecialchars($post['category'] ?? 'Engineering') ?></span>
            <h1 class="ed-article-title" id="articleTitle"><?= htmlspecialchars($post['title'] ?? '') ?></h1>

            <div class="ed-article-meta">
              <div class="ed-article-author">
                <img src="/images/logo-square.png" alt="Ganga Sagar Joshi" onerror="this.onerror=null; this.src='/images/ganga-sagar-joshi-profile.jpeg'" />
                <span>Ganga Sagar Joshi</span>
              </div>
              <div class="ed-article-meta-item">
                <i class="bx bx-calendar" aria-hidden="true"></i>
                <span id="articleDate"><?= htmlspecialchars($post['date'] ?? 'Nov 2026') ?></span>
              </div>
              <div class="ed-article-meta-item">
                <i class="bx bx-time-five" aria-hidden="true"></i>
                <span id="articleReadTime"><?= htmlspecialchars($post['read_time'] ?? '5 min read') ?></span>
              </div>
            </div>
          </header>

          <!-- Featured Image -->
          <div class="ed-article-media">
            <img src="/<?= ltrim(htmlspecialchars($post['image'] ?? 'images/projectcard1.jpg'), '/') ?>"
                 id="articleImage"
                 alt="<?= htmlspecialchars($post['title'] ?? '') ?>"
                 onerror="this.onerror=null; this.src='/images/projectcard1.jpg'" />
          </div>

          <!-- Full Article Body -->
          <div class="ed-article-body" id="articleContent">
            <?php
              $rawContent = $post['content'] ?? ($post['excerpt'] ?? '');
              if (class_exists(\App\Core\Markdown::class)) {
                  echo \App\Core\Markdown::parse($rawContent);
              } else {
                  echo nl2br(htmlspecialchars($rawContent));
              }
            ?>
          </div>

          <!-- Footer Return Bar -->
          <div class="ed-article-foot">
            <a href="/insights" class="ed-pill-btn ed-pill-outline">
              <span>&larr; Back to All Insights</span>
            </a>
            <span class="ed-index-stamp">STRATAFLOW &middot; JOURNAL</span>
          </div>
        </article>

        <!-- Right Column: Sticky Editorial Sidebar -->
        <aside class="ed-article-sidebar" aria-label="Recent insights and author">

          <div class="ed-side-box">
            <div class="ed-side-head">
              <span class="ed-kicker" style="margin-bottom:0;"><span class="ed-dot"></span> (RECENT ARTICLES)</span>
            </div>

            <div class="ed-recent-list" id="recentArticlesList">
              <?php foreach (($recent ?? []) as $rec): ?>
              <a href="/insights/<?= urlencode($rec['slug']) ?>"
                 data-slug="<?= htmlspecialchars($rec['slug']) ?>"
                 class="ed-recent-item">
                <div class="ed-recent-thumb">
                  <img src="/<?= ltrim(htmlspecialchars($rec['image'] ?? 'images/projectcard1.jpg'), '/') ?>"
                       alt="<?= htmlspecialchars($rec['title']) ?>"
                       loading="lazy"
                       onerror="this.onerror=null; this.src='/images/projectcard1.jpg'" />
                </div>
                <div class="ed-recent-info">
                  <h4 class="ed-recent-title"><?= htmlspecialchars($rec['title']) ?></h4>
                  <span class="ed-recent-meta"><?= htmlspecialchars($rec['date'] ?? '') ?> &middot; <?= htmlspecialchars($rec['read_time'] ?? '') ?></span>
                </div>
              </a>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Light Paper Author Card -->
          <div class="ed-side-paper">
            <span class="ed-kicker ed-kicker-ink"><span class="ed-dot"></span> (AUTHOR)</span>
            <div class="ed-author-row">
              <img src="/images/logo-square.png" alt="Ganga Sagar Joshi" onerror="this.onerror=null; this.src='/images/ganga-sagar-joshi-profile.jpeg'" />
              <div>
                <h4>Ganga Sagar Joshi</h4>
                <span>Full Stack Developer &amp; Co-Founder</span>
              </div>
            </div>
            <p class="ed-author-bio">
              Co-Founder &amp; Software Engineer at Strataflow Technologies Pvt. Ltd. Specializing in Python, Django, scalable relational databases, and SaaS systems.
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
</body>
</html>
