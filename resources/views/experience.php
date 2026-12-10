<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>Career Journey &amp; Awards — Ganga Sagar Joshi</title>

  <?php
  \App\Core\View::partial('seo_meta', [
      'seo_title' => 'Career Journey & Awards — Ganga Sagar Joshi',
      'seo_desc' => 'Full Stack Developer career experience, technical leadership, project highlights, and awards earned by Ganga Sagar Joshi in Kathmandu, Nepal.',
      'seo_canonical' => \App\Core\SEO::url('/experience'),
      'seo_image' => '/images/ganga-sagar-joshi-profile.jpeg',
      'seo_type' => 'profile'
  ]);
  ?>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

  <!-- Shared & Custom Styles -->
  <link rel="stylesheet" href="/css/style.css" />
  <link rel="stylesheet" href="/css/experience.css" />
</head>
<body class="experience-page-body">

  <!-- ── Shared Navigation Bar & Mobile Drawer ── -->
  <?php \App\Core\View::partial('navbar', ['active_page' => 'experience']); ?>

  <div class="experience-page-wrapper">

    <section class="exp-hero-banner" id="heroBanner">
      <div class="exp-hero-overlay"></div>
      <div class="exp-hero-content">
        <h1 class="exp-hero-title">Career Journey &amp; Awards</h1>
        <p class="exp-hero-subtitle">
          My professional background, work experience, and milestones.
        </p>
      </div>
    </section>

    <!-- ── 1. Full Working History (Timeline) ── -->
    <section class="exp-full-section" id="timeline">
      <div class="container">

        <div class="section-heading-block">
          <span class="section-tag"></span>
          <h2 class="section-main-title">
            Journey of <span class="gradient-text">Working</span>
          </h2>
          <p class="section-subtitle">
            A chronological timeline of my professional roles, projects, and work experience.
          </p>
        </div>

        <div class="serpentine-timeline exp-full-tree">
          <?php if (!empty($experiences)): ?>
            <?php foreach ($experiences as $index => $exp): 
              $isEven = ($index % 2 !== 0);
              $stepNum = $index + 1;
              $hasNext = isset($experiences[$index + 1]);
            ?>
              <div class="serpentine-block <?= $isEven ? 'block-right' : 'block-left' ?>">
                
                <!-- Numbered Circle Node -->
                <div class="serpentine-node"><?= $stepNum ?></div>

                <!-- Main Content -->
                <div class="serpentine-content">
                  <h3 class="serpentine-role"><?= htmlspecialchars($exp['role']) ?></h3>
                  <div class="serpentine-company"><?= htmlspecialchars($exp['company']) ?></div>
                  <div class="serpentine-meta"><?= htmlspecialchars($exp['period']) ?>, <?= htmlspecialchars($exp['location']) ?></div>
                  
                  <p class="serpentine-desc"><?= htmlspecialchars($exp['description']) ?></p>

                  <?php if (!empty($exp['skills_array'])): ?>
                    <div class="exp-tech-tags" aria-label="Skills">
                      <?php foreach ($exp['skills_array'] as $skill): ?>
                        <span class="exp-tech-tag"><?= htmlspecialchars($skill) ?></span>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </div>

                <!-- Connecting Serpentine Turns -->
                <?php if ($hasNext): ?>
                  <?php if (!$isEven): ?>
                    <div class="serpentine-turn turn-left-to-right" aria-hidden="true">
                      <div class="turn-corner-left"></div>
                      <div class="turn-bar"></div>
                      <div class="turn-corner-right"></div>
                    </div>
                  <?php else: ?>
                    <div class="serpentine-turn turn-right-to-left" aria-hidden="true">
                      <div class="turn-corner-right"></div>
                      <div class="turn-bar"></div>
                      <div class="turn-corner-left"></div>
                    </div>
                  <?php endif; ?>
                <?php endif; ?>

              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

      </div>
    </section>

    <!-- ── 2. Awards & Gallery Section ── -->
    <section class="awards-gallery-section" id="awards">
      <div class="container">

        <div class="section-heading-block">
          <span class="section-tag">Recognitions &amp; Achievements</span>
          <h2 class="section-main-title">
            Awards &amp; <span class="gradient-text">Honors Gallery</span>
          </h2>
          <p class="section-subtitle">
            Awards, honors, and certificates earned along the way.
          </p>
        </div>

        <div class="awards-gallery-grid">
          <?php if (!empty($awards)): ?>
            <?php foreach ($awards as $award): ?>
              <article class="award-card">
                <div class="award-image-wrap">
                  <img src="/<?= ltrim(htmlspecialchars($award['image'] ?: 'images/projectcard1.jpg'), '/') ?>" 
                       alt="<?= htmlspecialchars($award['title']) ?>" 
                       loading="lazy" 
                       onerror="this.onerror=null; this.src='/images/projectcard1.jpg'" />
                  <div class="award-image-overlay"></div>
                  
                  <?php if (!empty($award['date'])): ?>
                    <span class="award-year-badge"><?= htmlspecialchars($award['date']) ?></span>
                  <?php endif; ?>
                </div>

                <div class="award-body">
                  <?php if (!empty($award['issuer'])): ?>
                    <div class="award-issuer">
                      <i class="bx bx-award"></i>
                      <span><?= htmlspecialchars($award['issuer']) ?></span>
                    </div>
                  <?php endif; ?>

                  <h3 class="award-title"><?= htmlspecialchars($award['title']) ?></h3>
                  
                  <p class="award-description">
                    <?= htmlspecialchars($award['description'] ?? '') ?>
                  </p>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>

          <?php foreach ($certificates ?? [] as $certificate): ?>
            <article class="award-card certificate-card">
              <div class="award-image-wrap">
                <?php if ($certificate['type'] === 'pdf'): ?>
                  <iframe
                    class="award-pdf-preview"
                    src="<?= htmlspecialchars($certificate['url']) ?>#page=1&toolbar=0&navpanes=0"
                    title="<?= htmlspecialchars($certificate['title']) ?> certificate preview"
                    loading="lazy"
                    aria-hidden="true"></iframe>
                <?php else: ?>
                  <a href="<?= htmlspecialchars($certificate['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="View <?= htmlspecialchars($certificate['title']) ?> certificate">
                    <img src="<?= htmlspecialchars($certificate['url']) ?>"
                         alt="<?= htmlspecialchars($certificate['title']) ?> certificate"
                         loading="lazy" />
                  </a>
                <?php endif; ?>
              </div>

              <div class="award-body">
                <h3 class="award-title"><?= htmlspecialchars($certificate['title']) ?></h3>
                <a class="award-certificate-link"
                   href="<?= htmlspecialchars($certificate['url']) ?>"
                   target="_blank"
                   rel="noopener noreferrer">
                  <span>View Certificate</span>
                  <i class="bx bx-link-external" aria-hidden="true"></i>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

      </div>
    </section>

    <!-- ── Call To Action Banner ── -->
    <section class="exp-cta-section">
      <div class="container">
        <div class="exp-cta-card">
          <div class="exp-cta-content">
            <span class="exp-cta-tag">Ready for Collaboration</span>
            <h2>Let's Build Great Software Together</h2>
            <p>
              Looking for a Full Stack Developer, backend specialist, or tech partner for your next venture? Let's talk.
            </p>
          </div>
          <div class="exp-cta-buttons">
            <a href="/#contact" class="btn btn-primary">
              <span>Discuss a Project</span>
              <i class="bx bx-right-arrow-alt"></i>
            </a>
            <a href="/pdf/AWS1.pdf" download class="btn btn-secondary">
              <i class="bx bx-download"></i>
              <span>Download CV</span>
            </a>
          </div>
        </div>
      </div>
    </section>

  </div>

  <!-- ── Shared Portfolio Footer ── -->
  <?php \App\Core\View::partial('footer'); ?>

  <!-- Shared App JS -->
  <script src="/js/app.js"></script>
</body>
</html>

