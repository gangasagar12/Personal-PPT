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
<body class="editorial-page experience-page-body">

  <!-- ── Shared Navigation Bar & Mobile Drawer ── -->
  <?php \App\Core\View::partial('navbar', ['active_page' => 'experience']); ?>

  <?php
    $roleCount = count($experiences ?? []);
    $honorCount = count($awards ?? []) + count($certificates ?? []);
  ?>

  <!-- ── Light Paper Editorial Hero ── -->
  <section class="ed-page-hero" aria-label="Experience and Awards">
    <div class="ed-wrap">
      <nav class="ed-breadcrumb" aria-label="Breadcrumb">
        <a href="/">Portfolio</a>
        <span>/</span>
        <span>Experience &amp; Awards</span>
      </nav>

      <div class="ed-page-hero-row">
        <div>
          <span class="ed-kicker ed-kicker-ink"><span class="ed-dot"></span> (01 / CAREER &amp; RECOGNITIONS)</span>
          <h1 class="ed-page-title">
            <span>CAREER JOURNEY</span>
            <span class="ed-muted-ink">&amp; AWARDS</span>
          </h1>
          <p class="ed-page-subtitle">
            My professional roles, technical leadership, and verified certifications &amp; honors.
          </p>
        </div>

        <div class="ed-page-stamp">
          <span>[<?= str_pad((string)$roleCount, 2, '0', STR_PAD_LEFT) ?> ROLES &middot; <?= str_pad((string)$honorCount, 2, '0', STR_PAD_LEFT) ?> HONORS]</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Black Meta Bar ── -->
  <div class="eh-meta-bar-wrap">
    <div class="eh-meta-bar">
      <div class="eh-bar-est">KATHMANDU <span class="eh-bar-muted">NEPAL</span></div>
      <a href="#timeline" class="eh-bar-scroll">
        <span>TIMELINE &amp; HONORS</span>
        <span class="eh-scroll-disc" aria-hidden="true">
          <svg viewBox="0 0 14 14" fill="none">
            <path d="M7 2.5V11.5M7 11.5L3.2 7.7M7 11.5L10.8 7.7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </span>
      </a>
      <div class="eh-bar-details">LIVE IN DETAILS</div>
    </div>
  </div>

  <main>

    <!-- ── 1. Full Working History (Editorial Career Ledger) ── -->
    <section class="ed-section ed-section-dark" id="timeline" aria-label="Career Ledger">
      <div class="ed-wrap">
        <div class="ed-sec-head">
          <div class="ed-sec-head-left">
            <span class="ed-kicker"><span class="ed-dot"></span> (01 / WORKING HISTORY)</span>
            <h2 class="ed-sec-title">JOURNEY OF <span class="ed-muted">WORKING</span></h2>
          </div>
          <p class="ed-sec-note">
            A chronological ledger of my professional roles, engineering leadership, and shipped work.
          </p>
        </div>

        <div class="ed-ledger">
          <?php if (!empty($experiences)): ?>
            <?php foreach ($experiences as $index => $exp):
              $num = str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT);
            ?>
              <article class="ed-ledger-row">
                <div class="ed-ledger-num"><?= $num ?></div>

                <div class="ed-ledger-role-col">
                  <h3 class="ed-ledger-role"><?= htmlspecialchars($exp['role'] ?? '') ?></h3>
                  <div class="ed-ledger-meta-row">
                    <span class="ed-company-tag"><?= htmlspecialchars($exp['company'] ?? '') ?></span>
                    <span class="ed-ledger-period"><?= htmlspecialchars($exp['period'] ?? '') ?> &middot; <?= htmlspecialchars($exp['location'] ?? '') ?></span>
                  </div>
                </div>

                <div class="ed-ledger-detail-col">
                  <p class="ed-ledger-desc"><?= htmlspecialchars($exp['description'] ?? '') ?></p>

                  <?php if (!empty($exp['responsibilities_array'])): ?>
                    <ul class="ed-ledger-bullets">
                      <?php foreach ($exp['responsibilities_array'] as $resp): ?>
                        <li><?= htmlspecialchars($resp) ?></li>
                      <?php endforeach; ?>
                    </ul>
                  <?php endif; ?>

                  <?php if (!empty($exp['skills_array'])): ?>
                    <div class="ed-ledger-skills" aria-label="Skills">
                      <?php foreach ($exp['skills_array'] as $skill): ?>
                        <span class="ed-skill-chip"><?= htmlspecialchars($skill) ?></span>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- ── 2. Awards & Certificates Gallery ── -->
    <section class="ed-section ed-section-dark" id="awards" aria-label="Awards and Honors">
      <div class="ed-wrap">
        <div class="ed-sec-head">
          <div class="ed-sec-head-left">
            <span class="ed-kicker"><span class="ed-dot"></span> (02 / RECOGNITIONS)</span>
            <h2 class="ed-sec-title">AWARDS &amp; <span class="ed-muted">HONORS</span></h2>
          </div>
          <p class="ed-sec-note">
            Awards, honors, and technical certifications earned along the way.
          </p>
        </div>

        <div class="ed-awards-grid">
          <?php if (!empty($awards)): ?>
            <?php foreach ($awards as $award): ?>
              <article class="ed-award-card">
                <div class="ed-award-media">
                  <img src="/<?= ltrim(htmlspecialchars($award['image'] ?: 'images/projectcard1.jpg'), '/') ?>"
                       alt="<?= htmlspecialchars($award['title'] ?? '') ?>"
                       loading="lazy"
                       onerror="this.onerror=null; this.src='/images/projectcard1.jpg'" />
                  <?php if (!empty($award['date'])): ?>
                    <span class="ed-award-badge">[<?= htmlspecialchars($award['date']) ?>]</span>
                  <?php endif; ?>
                </div>

                <div class="ed-award-body">
                  <?php if (!empty($award['issuer'])): ?>
                    <div class="ed-award-issuer"><?= htmlspecialchars($award['issuer']) ?></div>
                  <?php endif; ?>

                  <h3 class="ed-award-title"><?= htmlspecialchars($award['title'] ?? '') ?></h3>

                  <?php if (!empty($award['description'])): ?>
                    <p class="ed-award-desc"><?= htmlspecialchars($award['description']) ?></p>
                  <?php endif; ?>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>

          <?php foreach ($certificates ?? [] as $certificate): ?>
            <article class="ed-award-card">
              <div class="ed-award-media">
                <?php if ($certificate['type'] === 'pdf'): ?>
                  <iframe
                    class="ed-award-pdf"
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
                <span class="ed-award-badge">[CERT]</span>
              </div>

              <div class="ed-award-body">
                <h3 class="ed-award-title"><?= htmlspecialchars($certificate['title']) ?></h3>
                <a class="ed-text-link ed-award-link"
                   href="<?= htmlspecialchars($certificate['url']) ?>"
                   target="_blank"
                   rel="noopener noreferrer">
                  <span>View Certificate ↗</span>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ── 3. Editorial Call To Action Panel ── -->
    <section class="ed-section ed-section-dark" aria-label="Collaboration CTA">
      <div class="ed-wrap">
        <div class="ed-cta-panel">
          <div class="ed-cta-left">
            <span class="ed-kicker ed-kicker-ink"><span class="ed-dot"></span> (READY FOR COLLABORATION)</span>
            <h2 class="ed-cta-heading">LET’S BUILD GREAT SOFTWARE TOGETHER.</h2>
          </div>

          <div class="ed-cta-right">
            <p class="ed-cta-desc">
              Looking for a Full Stack Developer, backend specialist, or engineering partner for your next venture? Let’s talk.
            </p>
            <div class="ed-cta-actions">
              <a href="/#contact" class="ed-pill-btn ed-pill-white">
                <span>Discuss a Project</span>
                <span class="ed-arrow" aria-hidden="true">↗</span>
              </a>
              <a href="/certificates/initial.pdf" target="_blank" rel="noopener noreferrer" class="ed-pill-btn ed-pill-outline">
                <span>View Certificate / CV</span>
                <span class="ed-arrow" aria-hidden="true">↗</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- ── Shared Portfolio Footer ── -->
  <?php \App\Core\View::partial('footer'); ?>

  <!-- Shared App JS -->
  <script src="/js/app.js"></script>
</body>
</html>

