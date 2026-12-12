<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>Ganga Sagar Joshi — Full Stack Developer &amp; Django Backend Engineer</title>
  <meta name="google-site-verification" content="yC0FjFq6eXnCaYa6D_VLggwR7D7smVDaFGP6gQ3wn4w" />

  <?php
  \App\Core\View::partial('seo_meta', [
      'seo_title' => 'Ganga Sagar Joshi — Full Stack Developer & Django Backend Engineer',
      'seo_desc' => 'Official portfolio of Ganga Sagar Joshi, Full Stack Developer and Co-Founder at Strataflow Technologies, building web applications and scalable systems with Python, Django, REST APIs, and modern frontend technologies in Kathmandu, Nepal.',
      'seo_canonical' => 'https://gangasagar.com.np',
      'seo_image' => '/images/ganga-sagar-joshi-profile.jpeg',
      'seo_type' => 'website'
  ]);
  ?>

  <!-- Inter, Inter Tight, Archivo & Poppins fonts -->
  <link
    href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,100..900&family=Inter+Tight:wght@100..900&family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap"
    rel="stylesheet" />

  <!-- Boxicons -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

  <!-- Your CSS -->
  <link rel="stylesheet" href="/css/style.css" />
  <link rel="stylesheet" href="/css/insights.css" />
</head>

<body class="editorial-home">

  <!-- ── Shared Navigation Bar & Mobile Drawer ── -->
  <?php \App\Core\View::partial('navbar', ['active_page' => 'home']); ?>

  <main>

    <!-- ── Editorial Monochrome Hero Section (Orvante-inspired Layout) ── -->
    <?php
      $latestProject = !empty($featured_projects) ? $featured_projects[0] : null;
      $latestTitle = $latestProject['title'] ?? 'Strataflow Dental';
      $latestImage = !empty($latestProject['image']) ? '/' . ltrim($latestProject['image'], '/') : '/images/dental_hero.jpg';
      $latestSlug = !empty($latestProject['slug'])
        ? $latestProject['slug']
        : ($latestProject ? \App\Models\FeaturedProject::slugify($latestTitle) : 'oralix-dental-practice-os');
      $latestUrl = $latestProject ? '/works/' . urlencode($latestSlug) : '#projects';
      $projectCount = max(10, count($featured_projects ?? []) + count($academic_projects ?? []));
    ?>
    <section class="editorial-hero-wrap" id="home" aria-label="Ganga Sagar Joshi Hero">
      <div class="editorial-hero">

        <!-- Centerpiece Studio Portrait -->
        <div class="eh-photo-stage" id="ehPhotoStage">
          <img
            id="ehPhoto"
            class="eh-photo"
            src="/images/ganga-sagar-joshi-profile.jpeg"
            alt="Ganga Sagar Joshi — Full Stack Developer and Co-Founder at Strataflow Technologies"
            fetchpriority="high"
          />
        </div>

        <!-- Top Left Editorial Status Pill -->
        <div class="eh-role-pill eh-reveal">
          <span class="eh-dot" aria-hidden="true"></span>
          <span>Full Stack &amp; Django Engineer</span>
        </div>

        <!-- Top Right Date Stamp -->
        <div class="eh-date eh-reveal">
          <span><?= date('l') ?></span>
          <span class="eh-date-sub"><?= date('d F Y') ?> · KTM</span>
        </div>

        <!-- Top Right Primary CTA -->
        <a href="#contact" class="eh-btn-pill eh-btn-contact eh-reveal" aria-label="Contact Ganga Sagar">
          <span class="eh-btn-label">Contact Me</span>
          <span class="eh-arrow" aria-hidden="true">↗</span>
        </a>

        <!-- Display Title -->
        <div class="eh-title-group">
          <h1 class="eh-title">
            <span class="eh-line-mask"><span class="eh-line-inner">GANGA</span></span>
            <span class="eh-line-mask"><span class="eh-line-inner">SAGAR</span></span>
          </h1>
        </div>
        <div class="eh-year eh-reveal">(’<?= date('y') ?>)</div>

        <!-- About Block -->
        <div class="eh-about-tag eh-reveal">
          <span class="eh-dot" aria-hidden="true"></span>
          <span>(ABOUT)</span>
        </div>
        <p class="eh-about-copy eh-reveal">
          Kathmandu-based Full Stack Developer &amp; Co-Founder at Strataflow Technologies building scalable web systems.
        </p>

        <div class="eh-cta-row eh-reveal">
          <a href="#projects" class="eh-btn-pill eh-btn-primary">
            <span>Explore Projects</span>
            <span class="eh-arrow" aria-hidden="true">↗</span>
          </a>
          <div class="eh-socials" aria-label="Social links">
            <a href="https://github.com/gangasagar12" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="eh-social-btn">
              <i class="bx bxl-github" aria-hidden="true"></i>
            </a>
            <a href="https://www.linkedin.com/in/ganga-sagar15" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="eh-social-btn">
              <i class="bx bxl-linkedin" aria-hidden="true"></i>
            </a>
            <a href="mailto:info@gangasagar.com.np" aria-label="Email" class="eh-social-btn">
              <i class="bx bx-envelope" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        <!-- Stats Frame (Dark Stack Card + Studio Photo Card) -->
        <div class="eh-stats-frame eh-reveal">
          <div class="eh-stat-dark">
            <div class="eh-stat-head">
              <div class="eh-stat-num" data-eh-count="<?= $projectCount ?>" data-eh-suffix="+"><?= $projectCount ?>+</div>
              <div class="eh-stat-label">Projects Delivered</div>
            </div>

            <div class="eh-stack-marks" aria-label="Core technologies">
              <span class="eh-stack-mark">
                <svg viewBox="0 0 12 12" fill="none"><circle cx="6" cy="6" r="4.5" stroke="currentColor" stroke-width="1.4"/><circle cx="6" cy="6" r="1.5" fill="currentColor"/></svg>
                Python
              </span>
              <span class="eh-stack-mark">
                <svg viewBox="0 0 12 12" fill="none"><polygon points="6,1 11,6 6,11 1,6" stroke="currentColor" stroke-width="1.4"/></svg>
                Django
              </span>
              <span class="eh-stack-mark">
                <svg viewBox="0 0 12 12" fill="none"><path d="M2 10V2h8M2 6h5" stroke="currentColor" stroke-width="1.5" stroke-linecap="square"/></svg>
                REST API
              </span>
              <span class="eh-stack-mark">
                <svg viewBox="0 0 12 12" fill="none"><rect x="2" y="2" width="3.2" height="8" fill="currentColor"/><rect x="6.8" y="2" width="3.2" height="8" fill="currentColor" opacity="0.5"/></svg>
                Postgres
              </span>
              <span class="eh-stack-mark">
                <svg viewBox="0 0 12 12" fill="none"><path d="M1.5 9.5L10.5 2.5L7.5 10.5L5.5 7L1.5 9.5Z" fill="currentColor"/></svg>
                Docker
              </span>
              <span class="eh-stack-mark">
                <svg viewBox="0 0 12 12" fill="none"><path d="M6 1.5L10.5 10H1.5L6 1.5Z" stroke="currentColor" stroke-width="1.4"/></svg>
                Linux
              </span>
            </div>

            <a href="#contact" class="eh-stat-cta">
              <span>Book a call</span>
              <span aria-hidden="true">↗</span>
            </a>
          </div>

          <div class="eh-stat-photo">
            <img src="/images/dental_hero.jpg" alt="Production software engineering preview" loading="eager" onerror="this.src='/images/projectcard1.jpg'" />
            <div class="eh-feed-top">
              <span>BCA · KCC</span>
              <span>KTM/NP</span>
            </div>
            <div class="eh-feed-bottom">
              <div class="eh-stat-num" data-eh-count="2" data-eh-suffix="+">2+</div>
              <div class="eh-stat-caption">Years building production SaaS &amp; APIs</div>
            </div>
          </div>
        </div>

        <!-- Dark Glass Brand Plate over Portrait -->
        <div class="eh-brand-plate eh-reveal" aria-label="Ganga Sagar Joshi Brand Plate">
          <div class="eh-brand-mark" aria-hidden="true">
            <svg viewBox="0 0 28 24" fill="none">
              <polygon points="12,2 2,22 14,22" fill="#FFFFFF"/>
              <polygon points="16,2 26,22 18,22 14,13.5" fill="rgba(255,255,255,0.58)"/>
            </svg>
          </div>
          <div class="eh-brand-wordmark">STRATAFLOW</div>
          <div class="eh-plate-menu" aria-hidden="true">
            <span></span>
            <span></span>
          </div>
        </div>

        <!-- Tech Wordmarks across Portrait Bottom -->
        <div class="eh-logos eh-reveal" aria-label="Primary engineering stack">
          <span class="eh-logo-item">
            <svg viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.6"/><path d="M8 2v12" stroke="currentColor" stroke-width="1.4"/></svg>
            Python
          </span>
          <span class="eh-logo-sep" aria-hidden="true"></span>
          <span class="eh-logo-item">
            <svg viewBox="0 0 16 16" fill="none"><path d="M2 4l6-2 6 2v8l-6 2-6-2V4z" stroke="currentColor" stroke-width="1.5"/><path d="M8 2v12" stroke="currentColor" stroke-width="1.3"/></svg>
            Django
          </span>
          <span class="eh-logo-sep" aria-hidden="true"></span>
          <span class="eh-logo-item">
            <svg viewBox="0 0 16 16" fill="none"><polygon points="8,1.5 14.5,13.5 8,10.5 1.5,13.5" fill="currentColor"/></svg>
            PostgreSQL
          </span>
        </div>

        <!-- Right Column: Frosted Badge Pill -->
        <div class="eh-growth-pill eh-reveal">
          <span class="eh-check-disc" aria-hidden="true">
            <svg viewBox="0 0 14 14" fill="none">
              <path d="M3 7.2L5.7 9.9L11.2 4.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
          <span>Co-Founder</span>
        </div>

        <!-- Right Column: Availability -->
        <div class="eh-availability eh-reveal">
          <div>Available now</div>
          <div class="eh-avail-line2">
            <span class="eh-dot" aria-hidden="true"></span>
            <span>for projects</span>
          </div>
        </div>

        <!-- Right Column: Featured Work Card -->
        <div class="eh-featured-block eh-reveal">
          <div class="eh-featured-kicker">Featured Work</div>
          <div class="eh-featured-header">
            <span class="eh-featured-title"><?= htmlspecialchars($latestTitle) ?></span>
            <span class="eh-featured-year">[<?= date('Y') ?>]</span>
          </div>
          <a href="<?= htmlspecialchars($latestUrl) ?>" class="eh-q-card" aria-label="View <?= htmlspecialchars($latestTitle) ?>">
            <img
              class="eh-q-img"
              src="<?= htmlspecialchars($latestImage) ?>"
              alt="<?= htmlspecialchars($latestTitle) ?>"
              onerror="this.onerror=null; this.src='/images/dental_hero.jpg'"
            />
            <span class="eh-q-arrow" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none">
                <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <div class="eh-q-progress-track">
              <div class="eh-q-progress-fill" id="ehProgressFill"></div>
            </div>
          </a>
        </div>

      </div>
    </section>

    <!-- ── Editorial Black Meta Bar (111u) ── -->
    <div class="eh-meta-bar-wrap">
      <div class="eh-meta-bar">
        <div class="eh-bar-est">KATHMANDU <span class="eh-bar-muted">NEPAL</span></div>
        <a href="#about" class="eh-bar-scroll">
          <span>SCROLL DOWN</span>
          <span class="eh-scroll-disc" aria-hidden="true">
            <svg viewBox="0 0 14 14" fill="none">
              <path d="M7 2.5V11.5M7 11.5L3.2 7.7M7 11.5L10.8 7.7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
        </a>
        <div class="eh-bar-details">LIVE IN DETAILS</div>
      </div>
    </div>

    <!-- ── Continuous Flowing Tech & Capabilities Marquee (Flowing directly on page, NO separate cards) ── -->
    <div class="hero-tech-marquee" aria-label="Key Technologies and Strengths">
      <div class="marquee-track">
        <!-- Sequence 1 -->
        <div class="marquee-flow-item">
          <div class="flow-icon python-theme"><i class="bx bxl-python"></i></div>
          <div class="flow-text">
            <span class="flow-title">Python</span>
          </div>
        </div>
        

        <div class="marquee-flow-item">
          <div class="flow-icon django-theme"><i class="bx bxl-django"></i></div>
          <div class="flow-text">
            <span class="flow-title">Django</span>
          </div>
        </div>
        

        <div class="marquee-flow-item">
          <div class="flow-icon api-theme"><i class="bx bx-server"></i></div>
          <div class="flow-text">
            <span class="flow-title">REST APIs</span>
          </div>
        </div>
      

        <div class="marquee-flow-item">
          <div class="flow-icon postgres-theme"><i class="bx bxl-postgresql"></i></div>
          <div class="flow-text">
            <span class="flow-title">PostgreSQL</span>
          </div>
        </div>
   

        <div class="marquee-flow-item">
          <div class="flow-icon db-theme"><i class="bx bx-data"></i></div>
          <div class="flow-text">
            <span class="flow-title">MySQL</span>
          </div>
        </div>
        

        <div class="marquee-flow-item">
          <div class="flow-icon docker-theme"><i class="bx bxl-docker"></i></div>
          <div class="flow-text">
            <span class="flow-title">Docker</span>
          </div>
        </div>
       

        <div class="marquee-flow-item">
          <div class="flow-icon linux-theme"><i class="bx bxl-tux"></i></div>
          <div class="flow-text">
            <span class="flow-title">Linux</span>
          </div>
        </div>
        

        <div class="marquee-flow-item">
          <div class="flow-icon saas-theme"><i class="bx bx-layer"></i></div>
          <div class="flow-text">
            <span class="flow-title">SaaS Development</span>
          </div>
        </div>
      

        <div class="marquee-flow-item">
          <div class="flow-icon git-theme"><i class="bx bxl-github"></i></div>
          <div class="flow-text">
            <span class="flow-title">Git &amp; GitHub</span>
          </div>
        </div>
        

        <div class="marquee-flow-item">
          <div class="flow-icon aws-theme"><i class="bx bxl-aws"></i></div>
          <div class="flow-text">
            <span class="flow-title">AWS Cloud</span>
          </div>
        </div>
       
        <div class="marquee-flow-item">
          <div class="flow-icon ml-theme"><i class="bx bx-brain"></i></div>
          <div class="flow-text">
            <span class="flow-title">Machine Learning</span>
          </div>
        </div>
    

        <!-- Sequence 2 (Duplicate for continuous seamless loop) -->
        <div class="marquee-flow-item" aria-hidden="true">
          <div class="flow-icon python-theme"><i class="bx bxl-python"></i></div>
          <div class="flow-text">
            <span class="flow-title">Python</span>
          </div>
        </div>
       

        <div class="marquee-flow-item" aria-hidden="true">
          <div class="flow-icon django-theme"><i class="bx bxl-django"></i></div>
          <div class="flow-text">
            <span class="flow-title">Django</span>
          </div>
        </div>
       

        <div class="marquee-flow-item" aria-hidden="true">
          <div class="flow-icon api-theme"><i class="bx bx-server"></i></div>
          <div class="flow-text">
            <span class="flow-title">REST APIs</span>
          </div>
        </div>
       

        <div class="marquee-flow-item" aria-hidden="true">
          <div class="flow-icon postgres-theme"><i class="bx bxl-postgresql"></i></div>
          <div class="flow-text">
            <span class="flow-title">PostgreSQL</span>
          </div>
        </div>
      

        <div class="marquee-flow-item" aria-hidden="true">
          <div class="flow-icon db-theme"><i class="bx bx-data"></i></div>
          <div class="flow-text">
            <span class="flow-title">MySQL</span>
          </div>
        </div>
     

        <div class="marquee-flow-item" aria-hidden="true">
          <div class="flow-icon docker-theme"><i class="bx bxl-docker"></i></div>
          <div class="flow-text">
            <span class="flow-title">Docker</span>
          </div>
        </div>
     

        <div class="marquee-flow-item" aria-hidden="true">
          <div class="flow-icon linux-theme"><i class="bx bxl-tux"></i></div>
          <div class="flow-text">
            <span class="flow-title">Linux</span>
          </div>
        </div>
      

        <div class="marquee-flow-item" aria-hidden="true">
          <div class="flow-icon saas-theme"><i class="bx bx-layer"></i></div>
          <div class="flow-text">
            <span class="flow-title">SaaS Development</span>
          </div>
        </div>
       

        <div class="marquee-flow-item" aria-hidden="true">
          <div class="flow-icon git-theme"><i class="bx bxl-github"></i></div>
          <div class="flow-text">
            <span class="flow-title">Git &amp; GitHub</span>
          </div>
        </div>
       

        <div class="marquee-flow-item" aria-hidden="true">
          <div class="flow-icon aws-theme"><i class="bx bxl-aws"></i></div>
          <div class="flow-text">
            <span class="flow-title">AWS Cloud</span>
          </div>
        </div>
       <div class="marquee-flow-item" aria-hidden="true">
          <div class="flow-icon ml-theme"><i class="bx bx-brain"></i></div>
          <div class="flow-text">
            <span class="flow-title">Machine Learning</span>
          </div>
        </div>
      </div>
    </div>


    <!-- ── Editorial Manifesto Statement & Bordered Profile Panel (Orvante Style) ── -->
    <section class="eh-statement-section" id="about" aria-label="Engineering Manifesto">
      <p class="eh-statement-text" id="ehStatementText">
        <span class="eh-stmt-line">I believe the strongest software is</span>
        <span class="eh-stmt-line">built through clarity, not just</span>
        <span class="eh-stmt-line">complexity. Every system is engineered</span>
        <span class="eh-stmt-line">to perform reliably, scale cleanly, and</span>
        <span class="eh-stmt-line">solve real-world business problems.</span>
      </p>

      <p class="eh-statement-sub">
        <span class="eh-sub-line">Full-stack engineering, from</span>
        <span class="eh-sub-line">architecture to deployment. <span class="eh-sub-muted">Built for real-world impact.</span></span>
      </p>
    </section>

    <!-- ── Bordered Editorial Trust & Profile Panel ── -->
    <section class="eh-trust-section" aria-label="About Ganga Sagar Joshi">
      <div class="eh-trust-panel" id="ehTrustPanel">
        <div class="eh-trust-left">
          <div class="eh-trust-heading-wrap">
            <h2 class="eh-trust-heading">
              <span>Building</span>
              <span>Scalable</span>
              <span>Digital</span>
              <span>Systems</span>
            </h2>

            <div class="eh-glass-tile eh-glass-asterisk" aria-hidden="true">
              <svg viewBox="0 0 40 40" fill="none">
                <path d="M20 5V35M7 12.5L33 27.5M33 12.5L7 27.5" stroke="#F4F4F4" stroke-width="2.6" stroke-linecap="round"/>
              </svg>
            </div>

            <div class="eh-glass-tile eh-glass-dots" aria-hidden="true">
              <svg viewBox="0 0 40 40" fill="none">
                <circle cx="13" cy="13" r="4" fill="#F4F4F4"/>
                <circle cx="27" cy="13" r="4" fill="#F4F4F4"/>
                <circle cx="13" cy="27" r="4" fill="#F4F4F4"/>
                <circle cx="27" cy="27" r="4" fill="#F4F4F4"/>
              </svg>
            </div>
          </div>

          <p class="eh-trust-copy">
            I'm Ganga Sagar Joshi, a Kathmandu-based Full Stack Developer, BCA student at Kantipur City College, and Co-Founder of Strataflow Technologies.
          </p>
        </div>

        <div class="eh-trust-cards">
          <!-- Card 1: Light Grey Tech & Projects Card -->
          <article class="eh-trust-card eh-card-light">
            <div class="eh-badge-grid" id="ehBadgeGrid" aria-label="Core Technologies">
              <div class="eh-badge-orb" title="Python"><i class="bx bxl-python"></i></div>
              <div class="eh-badge-orb" title="Django"><i class="bx bxl-django"></i></div>
              <div class="eh-badge-orb" title="PostgreSQL"><i class="bx bxl-postgresql"></i></div>
              <div class="eh-badge-orb" title="Docker"><i class="bx bxl-docker"></i></div>
              <div class="eh-badge-orb" title="REST APIs"><i class="bx bx-server"></i></div>
              <div class="eh-badge-orb" title="Linux"><i class="bx bxl-tux"></i></div>
              <div class="eh-badge-orb" title="AWS Cloud"><i class="bx bxl-aws"></i></div>
              <div class="eh-badge-orb" title="Git & GitHub"><i class="bx bxl-github"></i></div>
            </div>
            <div class="eh-card-metric">
              <div class="eh-metric-num" data-eh-trust-count="<?= $projectCount ?>" data-eh-suffix="+"><?= $projectCount ?>+</div>
              <div class="eh-metric-label">Projects Completed</div>
            </div>
          </article>

          <!-- Card 2: Dark Charcoal Co-Founder / Laurel Card -->
          <article class="eh-trust-card eh-card-dark">
            <div class="eh-card-metric-top">
              <div class="eh-metric-num" data-eh-trust-count="2" data-eh-suffix="+">2+</div>
              <div class="eh-metric-label">Years Engineering</div>
            </div>

            <div class="eh-laurel-wrap">
              <svg class="eh-laurel-svg" viewBox="0 0 220 128" fill="none" role="img" aria-label="Co-Founder Strataflow 2026 Badge">
                <g stroke="rgba(244,244,244,0.72)" stroke-width="1.4" fill="rgba(244,244,244,0.12)">
                  <path d="M62 108C34 94 24 66 36 32" fill="none" stroke-linecap="round"/>
                  <ellipse cx="44" cy="96" rx="9" ry="4" transform="rotate(-38 44 96)"/>
                  <ellipse cx="32" cy="80" rx="9" ry="4" transform="rotate(-18 32 80)"/>
                  <ellipse cx="27" cy="61" rx="9" ry="4" transform="rotate(4 27 61)"/>
                  <ellipse cx="31" cy="43" rx="9" ry="4" transform="rotate(26 31 43)"/>
                  <ellipse cx="43" cy="27" rx="8.5" ry="3.8" transform="rotate(48 43 27)"/>
                </g>
                <g stroke="rgba(244,244,244,0.72)" stroke-width="1.4" fill="rgba(244,244,244,0.12)">
                  <path d="M158 108C186 94 196 66 184 32" fill="none" stroke-linecap="round"/>
                  <ellipse cx="176" cy="96" rx="9" ry="4" transform="rotate(38 176 96)"/>
                  <ellipse cx="188" cy="80" rx="9" ry="4" transform="rotate(18 188 80)"/>
                  <ellipse cx="193" cy="61" rx="9" ry="4" transform="rotate(-4 193 61)"/>
                  <ellipse cx="189" cy="43" rx="9" ry="4" transform="rotate(-26 189 43)"/>
                  <ellipse cx="177" cy="27" rx="8.5" ry="3.8" transform="rotate(-48 177 27)"/>
                </g>
                <text x="110" y="50" text-anchor="middle" fill="#F4F4F4" font-family="Archivo, sans-serif" font-size="11" font-weight="600" letter-spacing="1.6">CO-FOUNDER</text>
                <text x="110" y="67" text-anchor="middle" fill="#F4F4F4" font-family="Archivo, sans-serif" font-size="11" font-weight="600" letter-spacing="1.6">STRATAFLOW</text>
                <text x="110" y="88" text-anchor="middle" fill="rgba(244,244,244,0.62)" font-family="Inter Tight, sans-serif" font-size="12" font-weight="600" letter-spacing="1.2">2026</text>
              </svg>
            </div>

            <p class="eh-awards-note">
              Delivering Django backends, SaaS platforms, and clean production systems.
            </p>
          </article>

          <!-- Card 3: Portrait Card (cropped by right edge) -->
          <article class="eh-trust-card eh-card-portrait">
            <img src="/images/ganga-sagar-joshi.png" alt="Ganga Sagar Joshi Portrait" loading="lazy" />
          </article>
        </div>
      </div>
    </section>

    <!-- ── 01. ACADEMIC MILESTONES (Bordered Editorial 3-Column Index) ── -->
    <section class="ed-section ed-section-dark" id="education" aria-label="Academic Milestones">
      <div class="ed-wrap">
        <div class="ed-sec-head">
          <div class="ed-sec-head-left">
            <span class="ed-kicker"><span class="ed-dot"></span> (01 / EDUCATION)</span>
            <h2 class="ed-sec-title">ACADEMIC <span class="ed-muted">MILESTONES</span></h2>
          </div>
          <span class="ed-index-stamp">[NEPAL · 03 STAGES]</span>
        </div>

        <div class="ed-edu-grid">
          <!-- Stage 01: Active (High-contrast light paper card) -->
          <article class="ed-edu-cell ed-edu-active">
            <div class="ed-edu-top">
              <span class="ed-cell-num">01</span>
              <span class="ed-status-pill ed-pill-dark">● Active · 2024–Present</span>
            </div>
            <div class="ed-edu-body">
              <h3 class="ed-edu-degree">BCA (Bachelor of Computer Applications)</h3>
              <div class="ed-edu-school">Kantipur City College · Purbanchal University</div>
              <p class="ed-edu-desc">
                Pursuing a Bachelor of Computer Applications focused on software engineering, backend architecture, relational databases, and applied computing.
              </p>
            </div>
          </article>

          <!-- Stage 02 -->
          <article class="ed-edu-cell">
            <div class="ed-edu-top">
              <span class="ed-cell-num">02</span>
              <span class="ed-status-pill">Completed · Higher Secondary</span>
            </div>
            <div class="ed-edu-body">
              <h3 class="ed-edu-degree">+2 Management</h3>
              <div class="ed-edu-school">Ambition College</div>
              <p class="ed-edu-desc">
                Gained solid foundational grounding in business administration, accounting principles, and quantitative analysis.
              </p>
            </div>
          </article>

          <!-- Stage 03 -->
          <article class="ed-edu-cell">
            <div class="ed-edu-top">
              <span class="ed-cell-num">03</span>
              <span class="ed-status-pill">Completed · Secondary School</span>
            </div>
            <div class="ed-edu-body">
              <h3 class="ed-edu-degree">Secondary Education Examination (SEE)</h3>
              <div class="ed-edu-school">National Examination Board (NEB), Nepal</div>
              <p class="ed-edu-desc">
                Completed secondary schooling with distinction in mathematics, science, and computer studies fundamentals.
              </p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ── 02. EXPERIENCE (Swiss Editorial Career Ledger) ── -->
    <section class="ed-section ed-section-dark" id="experience" aria-label="Professional Experience">
      <div class="ed-wrap">
        <div class="ed-sec-head">
          <div class="ed-sec-head-left">
            <span class="ed-kicker"><span class="ed-dot"></span> (02 / EXPERIENCE)</span>
            <h2 class="ed-sec-title">CAREER <span class="ed-muted">LEDGER</span></h2>
          </div>
          <a href="/experience" class="ed-pill-btn ed-pill-white">
            <span>View All Career &amp; Awards</span>
            <span class="ed-arrow" aria-hidden="true">↗</span>
          </a>
        </div>

        <div class="ed-ledger">
          <?php
            $home_experiences = array_slice($experiences ?? [], 0, 2);
            if (!empty($home_experiences)):
              foreach ($home_experiences as $index => $exp):
                $num = str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT);
          ?>
          <article class="ed-ledger-row">
            <div class="ed-ledger-num"><?= $num ?></div>
            <div class="ed-ledger-role-col">
              <h3 class="ed-ledger-role"><?= htmlspecialchars($exp['role'] ?? '') ?></h3>
              <div class="ed-ledger-meta-row">
                <span class="ed-company-tag"><?= htmlspecialchars($exp['company'] ?? '') ?></span>
                <span class="ed-ledger-period"><?= htmlspecialchars($exp['period'] ?? '') ?> · <?= htmlspecialchars($exp['location'] ?? '') ?></span>
              </div>
            </div>
            <p class="ed-ledger-desc"><?= htmlspecialchars($exp['description'] ?? '') ?></p>
          </article>
          <?php
              endforeach;
            endif;
          ?>
        </div>
      </div>
    </section>

    <!-- ── 03. TECHNICAL STACK (Segmented Pill Filter + Monochrome 2x2 Matrix) ── -->
    <section class="ed-section ed-section-dark" id="skills" aria-label="Technical Stack">
      <div class="ed-wrap">
        <div class="ed-sec-head ed-sec-head-stack">
          <div class="ed-sec-head-left">
            <span class="ed-kicker"><span class="ed-dot"></span> (03 / TECHNICAL STACK)</span>
            <h2 class="ed-sec-title">TECHNOLOGIES <span class="ed-muted">&amp; TOOLS</span></h2>
          </div>

          <!-- White Segmented Filter Pill (matching Orvante nav aesthetic) -->
          <div class="ed-segmented-filter skills-filter-nav" role="tablist" aria-label="Skills Category Filter">
            <button type="button" class="skill-tab-btn active" data-filter="all" role="tab" aria-selected="true">All</button>
            <button type="button" class="skill-tab-btn" data-filter="backend" role="tab" aria-selected="false">Backend</button>
            <button type="button" class="skill-tab-btn" data-filter="frontend" role="tab" aria-selected="false">Frontend</button>
            <button type="button" class="skill-tab-btn" data-filter="database" role="tab" aria-selected="false">Databases</button>
            <button type="button" class="skill-tab-btn" data-filter="devops" role="tab" aria-selected="false">DevOps</button>
          </div>
        </div>

        <div class="ed-skills-matrix skills-categories-grid">
          <!-- 01. Backend -->
          <div class="ed-skill-panel skill-category-card" data-category="backend">
            <div class="ed-skill-head">
              <div>
                <span class="ed-mini-index">[01]</span>
                <h3 class="ed-skill-cat-title">Backend Development</h3>
                <p class="ed-skill-cat-desc">Server-side logic, REST APIs &amp; scalable architectures</p>
              </div>
              <span class="ed-icon-box" aria-hidden="true"><i class="bx bx-server"></i></span>
            </div>
            <div class="ed-skill-pills">
              <span class="ed-skill-chip"><i class="bx bxl-python" aria-hidden="true"></i> Python</span>
              <span class="ed-skill-chip"><i class="bx bxl-django" aria-hidden="true"></i> Django</span>
              <span class="ed-skill-chip"><i class="bx bxl-php" aria-hidden="true"></i> PHP</span>
              <span class="ed-skill-chip"><span class="ed-chip-mono">.NET</span> .NET</span>
              <span class="ed-skill-chip"><i class="bx bx-code-curly" aria-hidden="true"></i> REST APIs</span>
            </div>
          </div>

          <!-- 02. Frontend -->
          <div class="ed-skill-panel skill-category-card" data-category="frontend">
            <div class="ed-skill-head">
              <div>
                <span class="ed-mini-index">[02]</span>
                <h3 class="ed-skill-cat-title">Frontend Development</h3>
                <p class="ed-skill-cat-desc">Clean, responsive editorial web interfaces</p>
              </div>
              <span class="ed-icon-box" aria-hidden="true"><i class="bx bx-layout"></i></span>
            </div>
            <div class="ed-skill-pills">
              <span class="ed-skill-chip"><i class="bx bxl-react" aria-hidden="true"></i> React JS</span>
              <span class="ed-skill-chip"><i class="bx bxl-javascript" aria-hidden="true"></i> JavaScript</span>
              <span class="ed-skill-chip"><i class="bx bxl-html5" aria-hidden="true"></i> HTML5</span>
              <span class="ed-skill-chip"><i class="bx bxl-css3" aria-hidden="true"></i> CSS3</span>
            </div>
          </div>

          <!-- 03. Databases -->
          <div class="ed-skill-panel skill-category-card" data-category="database">
            <div class="ed-skill-head">
              <div>
                <span class="ed-mini-index">[03]</span>
                <h3 class="ed-skill-cat-title">Database Systems</h3>
                <p class="ed-skill-cat-desc">Relational modeling, indexing &amp; query optimization</p>
              </div>
              <span class="ed-icon-box" aria-hidden="true"><i class="bx bx-data"></i></span>
            </div>
            <div class="ed-skill-pills">
              <span class="ed-skill-chip"><i class="bx bxl-postgresql" aria-hidden="true"></i> PostgreSQL</span>
              <span class="ed-skill-chip"><i class="bx bxs-data" aria-hidden="true"></i> MySQL</span>
              <span class="ed-skill-chip"><i class="bx bx-cylinder" aria-hidden="true"></i> SQLite</span>
            </div>
          </div>

          <!-- 04. DevOps & Cloud -->
          <div class="ed-skill-panel skill-category-card" data-category="devops">
            <div class="ed-skill-head">
              <div>
                <span class="ed-mini-index">[04]</span>
                <h3 class="ed-skill-cat-title">DevOps &amp; Cloud</h3>
                <p class="ed-skill-cat-desc">Containers, cloud deployment &amp; Linux administration</p>
              </div>
              <span class="ed-icon-box" aria-hidden="true"><i class="bx bx-cloud"></i></span>
            </div>
            <div class="ed-skill-pills">
              <span class="ed-skill-chip"><i class="bx bxl-docker" aria-hidden="true"></i> Docker</span>
              <span class="ed-skill-chip"><i class="bx bxl-aws" aria-hidden="true"></i> AWS</span>
              <span class="ed-skill-chip"><i class="bx bxl-tux" aria-hidden="true"></i> Linux</span>
              <span class="ed-skill-chip"><i class="bx bxl-git" aria-hidden="true"></i> Git</span>
              <span class="ed-skill-chip"><i class="bx bxl-github" aria-hidden="true"></i> GitHub</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ── 04. SERVICES (Hairline 3x2 Architectural Capabilities Grid) ── -->
    <section class="ed-section ed-section-dark" id="services" aria-label="Services and Solutions">
      <div class="ed-wrap">
        <div class="ed-sec-head">
          <div class="ed-sec-head-left">
            <span class="ed-kicker"><span class="ed-dot"></span> (04 / CAPABILITIES)</span>
            <h2 class="ed-sec-title">SERVICES <span class="ed-muted">&amp; SOLUTIONS</span></h2>
          </div>
          <p class="ed-sec-note">
            Building reliable backend systems, practical web applications, and database solutions that help businesses run smoothly.
          </p>
        </div>

        <div class="ed-services-matrix">
          <article class="ed-service-cell">
            <div class="ed-service-top">
              <span class="ed-cell-num">01</span>
              <span class="ed-icon-box" aria-hidden="true"><i class="bx bx-server"></i></span>
            </div>
            <h3 class="ed-service-title">Backend &amp; API Development</h3>
            <p class="ed-service-desc">
              Building fast and secure server-side applications and REST APIs using Python and Django with clean architecture and authentication.
            </p>
            <span class="ed-cell-arrow" aria-hidden="true">↗</span>
          </article>

          <article class="ed-service-cell">
            <div class="ed-service-top">
              <span class="ed-cell-num">02</span>
              <span class="ed-icon-box" aria-hidden="true"><i class="bx bx-data"></i></span>
            </div>
            <h3 class="ed-service-title">Database Design &amp; Optimization</h3>
            <p class="ed-service-desc">
              Designing well-structured schemas and writing fast, optimized queries in PostgreSQL and MySQL to keep business data reliable.
            </p>
            <span class="ed-cell-arrow" aria-hidden="true">↗</span>
          </article>

          <article class="ed-service-cell">
            <div class="ed-service-top">
              <span class="ed-cell-num">03</span>
              <span class="ed-icon-box" aria-hidden="true"><i class="bx bx-pulse"></i></span>
            </div>
            <h3 class="ed-service-title">Clinic &amp; Business Software</h3>
            <p class="ed-service-desc">
              Creating specialized SaaS platforms for clinics and organizations with appointment scheduling, patient records, and billing tools.
            </p>
            <span class="ed-cell-arrow" aria-hidden="true">↗</span>
          </article>

          <article class="ed-service-cell">
            <div class="ed-service-top">
              <span class="ed-cell-num">04</span>
              <span class="ed-icon-box" aria-hidden="true"><i class="bx bx-laptop"></i></span>
            </div>
            <h3 class="ed-service-title">Full-Stack Web Development</h3>
            <p class="ed-service-desc">
              Developing complete web applications end-to-end — pairing responsive, refined frontends with resilient Django backend systems.
            </p>
            <span class="ed-cell-arrow" aria-hidden="true">↗</span>
          </article>

          <article class="ed-service-cell">
            <div class="ed-service-top">
              <span class="ed-cell-num">05</span>
              <span class="ed-icon-box" aria-hidden="true"><i class="bx bx-cloud"></i></span>
            </div>
            <h3 class="ed-service-title">Cloud Deployment &amp; DevOps</h3>
            <p class="ed-service-desc">
              Setting up and maintaining production applications using Docker, AWS, and Linux servers with automated backups for high uptime.
            </p>
            <span class="ed-cell-arrow" aria-hidden="true">↗</span>
          </article>

          <article class="ed-service-cell">
            <div class="ed-service-top">
              <span class="ed-cell-num">06</span>
              <span class="ed-icon-box" aria-hidden="true"><i class="bx bx-cog"></i></span>
            </div>
            <h3 class="ed-service-title">Custom Automation &amp; Scripting</h3>
            <p class="ed-service-desc">
              Writing custom Python scripts and pipelines to automate repetitive workflows, data synchronization, and everyday operations.
            </p>
            <span class="ed-cell-arrow" aria-hidden="true">↗</span>
          </article>
        </div>
      </div>
    </section>

    <!-- ── 05. WHY WORK WITH ME (Full-Bleed #dadada Paper Contrast Band) ── -->
    <section class="ed-section ed-section-paper" id="why-work" aria-label="Why Work With Me">
      <div class="ed-wrap">
        <div class="ed-sec-head">
          <div class="ed-sec-head-left">
            <span class="ed-kicker ed-kicker-ink"><span class="ed-dot"></span> (05 / PRINCIPLES)</span>
            <h2 class="ed-sec-title ed-title-ink">WHY WORK <span class="ed-muted-ink">WITH ME</span></h2>
          </div>
          <p class="ed-sec-note ed-note-ink">
            A practical approach to building dependable software, solving real problems, and delivering measurable results.
          </p>
        </div>

        <div class="ed-principles-grid">
          <article class="ed-principle-card">
            <span class="ed-principle-num">01</span>
            <h3 class="ed-principle-title">Practical Development</h3>
            <p class="ed-principle-desc">
              I focus on writing clean, maintainable Python and Django code with solid database design, choosing simple and reliable solutions over unnecessary complexity.
            </p>
          </article>

          <article class="ed-principle-card">
            <span class="ed-principle-num">02</span>
            <h3 class="ed-principle-title">Problem-Solving Mindset</h3>
            <p class="ed-principle-desc">
              I break down challenging business requirements into clear, step-by-step solutions, optimizing queries and logic for smooth everyday performance.
            </p>
          </article>

          <article class="ed-principle-card ed-principle-dark">
            <span class="ed-principle-num">03</span>
            <h3 class="ed-principle-title">Product-Oriented Thinking</h3>
            <p class="ed-principle-desc">
              I connect business goals with technology, always keeping the end-user in mind to create software that is genuinely easy to use and adds real value.
            </p>
          </article>

          <article class="ed-principle-card">
            <span class="ed-principle-num">04</span>
            <h3 class="ed-principle-title">Continuous Learning</h3>
            <p class="ed-principle-desc">
              I constantly sharpen my skills with modern tools, AI, cloud technologies, and best practices to build better and faster applications.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- ── 06. FEATURED & ACADEMIC PROJECTS (Editorial Case-Study Gallery) ── -->
    <section class="ed-section ed-section-dark" id="projects" aria-label="Featured Projects">
      <div class="ed-wrap">
        <div class="ed-sec-head">
          <div class="ed-sec-head-left">
            <span class="ed-kicker"><span class="ed-dot"></span> (06 / SELECTED WORKS)</span>
            <h2 class="ed-sec-title">FEATURED <span class="ed-muted">PROJECTS</span></h2>
          </div>
          <a href="/projects" class="ed-pill-btn ed-pill-white">
            <span>View All Projects</span>
            <span class="ed-arrow" aria-hidden="true">↗</span>
          </a>
        </div>

        <!-- Editorial 2-Column Featured Works Grid -->
        <div class="ed-projects-grid">
          <?php
          $displayProjects = array_slice($featured_projects ?? [], 0, 6);
          foreach ($displayProjects as $idx => $p):
            $shortDesc = !empty($p['short_description']) ? $p['short_description'] : ($p['description'] ?? '');
            $slug = !empty($p['slug']) ? $p['slug'] : \App\Models\FeaturedProject::slugify($p['title'] ?? 'project');
            $detailUrl = "/works/" . urlencode($slug);
            $pNum = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
          ?>
          <article class="ed-project-card">
            <a href="<?= $detailUrl ?>" class="ed-project-media" aria-label="<?= htmlspecialchars($p['title'] ?? '') ?>">
              <img
                src="/<?= ltrim(htmlspecialchars($p['image'] ?? 'images/projectcard1.jpg'), '/') ?>"
                alt="<?= htmlspecialchars($p['title'] ?? '') ?>"
                loading="lazy"
                onerror="this.onerror=null; this.src='/images/projectcard1.jpg'"
              />
              <span class="ed-project-index">[<?= $pNum ?>]</span>
              <span class="ed-round-arrow" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
            </a>

            <div class="ed-project-body">
              <h3 class="ed-project-title">
                <a href="<?= $detailUrl ?>"><?= htmlspecialchars($p['title'] ?? '') ?></a>
              </h3>
              <p class="ed-project-desc"><?= htmlspecialchars($shortDesc) ?></p>
              <div class="ed-project-foot">
                <a href="<?= $detailUrl ?>" class="ed-text-link">Case Study ↗</a>
                <?php if (!empty($p['live_url'])): ?>
                <a href="<?= htmlspecialchars($p['live_url']) ?>" target="_blank" rel="noopener noreferrer" class="ed-text-link ed-text-link-muted">Live Site ↗</a>
                <?php endif; ?>
              </div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>

        <!-- Academic Projects Sub-block -->
        <div class="ed-academic-block">
          <div class="ed-sub-head">
            <div>
              <span class="ed-kicker"><span class="ed-dot"></span> (UNIVERSITY COURSEWORK)</span>
              <h3 class="ed-sub-title">KEY ACADEMIC <span class="ed-muted">PROJECTS</span></h3>
            </div>
            <span class="ed-index-stamp">[KCC · BCA]</span>
          </div>

          <div class="ed-academic-grid">
            <?php foreach (($academic_projects ?? []) as $a):
              $acadImage = !empty($a['image']) ? $a['image'] : 'images/projectcard1.jpg';
              $acadShortDesc = $a['description'] ?? '';
              $acadDetailedDesc = !empty($a['detailed_description']) ? $a['detailed_description'] : $acadShortDesc;
            ?>
            <article class="ed-academic-card"
                     tabindex="0"
                     role="button"
                     data-academic-modal-trigger
                     data-title="<?= htmlspecialchars($a['title'] ?? '', ENT_QUOTES) ?>"
                     data-image="/<?= ltrim(htmlspecialchars($acadImage), '/') ?>"
                     data-short-desc="<?= htmlspecialchars($acadShortDesc, ENT_QUOTES) ?>"
                     data-detailed-desc="<?= htmlspecialchars($acadDetailedDesc, ENT_QUOTES) ?>"
                     data-skills="<?= htmlspecialchars($a['skills'] ?? '', ENT_QUOTES) ?>"
                     aria-haspopup="dialog"
                     aria-label="View project details for <?= htmlspecialchars($a['title'] ?? '') ?>">
              <div class="ed-academic-media">
                <img src="/<?= ltrim(htmlspecialchars($acadImage), '/') ?>"
                     alt="<?= htmlspecialchars($a['title'] ?? '') ?>"
                     loading="lazy"
                     onerror="this.onerror=null; this.src='/images/projectcard1.jpg'" />
                <span class="ed-academic-tag">BCA Coursework</span>
              </div>
              <div class="ed-academic-body">
                <h4 class="ed-academic-title"><?= htmlspecialchars($a['title'] ?? '') ?></h4>
                <p class="ed-academic-desc"><?= htmlspecialchars($acadShortDesc) ?></p>
                <span class="ed-text-link">Inspect Details ↗</span>
              </div>
            </article>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Academic Project Details Modal (IDs preserved for app.js) -->
        <div class="academic-modal" id="academicDetailModal" aria-hidden="true" role="dialog" aria-labelledby="academicModalTitle">
          <div class="academic-modal-backdrop" data-close-academic-modal></div>
          <div class="academic-modal-dialog">
            <button type="button" class="academic-modal-close" data-close-academic-modal aria-label="Close modal">
              <i class="bx bx-x" aria-hidden="true"></i>
            </button>
            <div class="academic-modal-media">
              <img id="academicModalImg" src="/images/projectcard1.jpg" alt="Academic Project Preview" />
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
      </div>
    </section>

    <!-- ── 07. ARTICLES & INSIGHTS (Editorial Journal) ── -->
    <section class="ed-section ed-section-dark" id="insights" aria-label="Articles and Insights">
      <div class="ed-wrap">
        <div class="ed-sec-head">
          <div class="ed-sec-head-left">
            <span class="ed-kicker"><span class="ed-dot"></span> (07 / JOURNAL)</span>
            <h2 class="ed-sec-title">ARTICLES <span class="ed-muted">&amp; INSIGHTS</span></h2>
          </div>
          <a href="/insights" class="ed-pill-btn ed-pill-outline">
            <span>Explore All Insights</span>
            <span class="ed-arrow" aria-hidden="true">↗</span>
          </a>
        </div>

        <div class="ed-insights-grid">
          <?php foreach (($blog_insights ?? []) as $bIdx => $post):
            $bNum = str_pad((string)($bIdx + 1), 2, '0', STR_PAD_LEFT);
          ?>
          <a href="/insights/<?= urlencode($post['slug'] ?? '') ?>" class="ed-insight-card" title="<?= htmlspecialchars($post['title'] ?? '') ?>">
            <div class="ed-insight-media">
              <img src="/<?= ltrim(htmlspecialchars($post['image'] ?? 'images/projectcard1.jpg'), '/') ?>"
                   alt="<?= htmlspecialchars($post['title'] ?? '') ?>"
                   loading="lazy"
                   onerror="this.onerror=null; this.src='/images/projectcard1.jpg'" />
              <span class="ed-round-arrow" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
            </div>
            <div class="ed-insight-body">
              <span class="ed-insight-meta">[<?= $bNum ?>] · <?= htmlspecialchars($post['category'] ?? 'Engineering') ?></span>
              <h3 class="ed-insight-title"><?= htmlspecialchars($post['title'] ?? '') ?></h3>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ── 08. CONTACT (Bordered Studio Inquiry Panel) ── -->
    <section class="ed-section ed-section-dark ed-contact-section" id="contact" aria-label="Contact Ganga Sagar Joshi">
      <div class="ed-wrap">
        <div class="ed-contact-panel">
          <!-- Left Paper Block -->
          <div class="ed-contact-left">
            <div>
              <span class="ed-kicker ed-kicker-ink"><span class="ed-dot"></span> (08 / INQUIRIES)</span>
              <h2 class="ed-contact-heading">
                <span>LET’S BUILD</span>
                <span>SOMETHING</span>
                <span class="ed-muted-ink">LASTING.</span>
              </h2>
              <p class="ed-contact-lead">
                Open for full-time engineering roles, SaaS collaborations, and custom backend architecture inquiries.
              </p>
            </div>

            <div class="ed-contact-details">
              <div class="ed-contact-line">
                <span class="ed-contact-label">Email</span>
                <a href="mailto:info@gangasagar.com.np" class="ed-contact-val">info@gangasagar.com.np ↗</a>
              </div>
              <div class="ed-contact-line">
                <span class="ed-contact-label">Location</span>
                <span class="ed-contact-val">Kathmandu, Nepal</span>
              </div>
              <div class="ed-contact-socials">
                <a href="https://github.com/gangasagar12" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="ed-social-circle">
                  <i class="bx bxl-github" aria-hidden="true"></i>
                </a>
                <a href="https://www.linkedin.com/in/ganga-sagar15" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="ed-social-circle">
                  <i class="bx bxl-linkedin" aria-hidden="true"></i>
                </a>
                <a href="mailto:info@gangasagar.com.np" aria-label="Email" class="ed-social-circle">
                  <i class="bx bx-envelope" aria-hidden="true"></i>
                </a>
              </div>
            </div>
          </div>

          <!-- Right Form Column (Exact IDs preserved for app.js) -->
          <form class="ed-contact-form" id="contactForm" novalidate>
            <div class="ed-form-grid">
              <div class="ed-field">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" placeholder="Ganga Sagar" required autocomplete="name" />
              </div>
              <div class="ed-field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required autocomplete="email" />
              </div>
            </div>
            <div class="ed-field">
              <label for="subject">Subject</label>
              <input type="text" id="subject" name="subject" placeholder="Project Inquiry" required />
            </div>
            <div class="ed-field">
              <label for="message">Your Message</label>
              <textarea id="message" name="message" placeholder="Tell me about your project, timeline, and goals..." rows="5" required></textarea>
            </div>
            <div class="ed-form-actions">
              <button type="submit" class="ed-pill-btn ed-pill-white send-btn">
                <span>Send Message</span>
                <span class="ed-arrow" aria-hidden="true">↗</span>
              </button>
            </div>
            <div id="contactFormStatus" class="contact-status-msg" style="display:none;" role="status"></div>
          </form>
        </div>
      </div>
    </section>

  </main>



  <!-- ── Shared Portfolio Footer ── -->
  <?php \App\Core\View::partial('footer'); ?>

  <?php if (!empty($active_promotion)): ?>
  <!-- ── Dynamic Offer & Promotional Pop-up Window ── -->
  <div class="promo-popup-modal" id="promoPopupModal" role="dialog" aria-modal="true" aria-labelledby="promoPopupTitle" aria-hidden="true">
    <div class="promo-popup-backdrop" data-close-promo></div>
    <div class="promo-popup-dialog">
      <button type="button" class="promo-popup-close" data-close-promo aria-label="Close offer pop-up">
        <i class="bx bx-x" aria-hidden="true"></i>
      </button>

      <?php if (!empty($active_promotion['image'])): ?>
      <div class="promo-popup-media">
        <img src="/<?= ltrim(htmlspecialchars($active_promotion['image']), '/') ?>" 
             alt="<?= htmlspecialchars($active_promotion['title']) ?>" 
             class="promo-popup-img"
             onerror="this.src='/images/projectcard1.jpg'" />
      </div>
      <?php endif; ?>

      <div class="promo-popup-body">
        <h3 class="promo-popup-title" id="promoPopupTitle">
          <?= htmlspecialchars($active_promotion['title']) ?>
        </h3>
        <p class="promo-popup-desc">
          <?= nl2br(htmlspecialchars($active_promotion['description'])) ?>
        </p>

        <div class="promo-popup-actions">
          <?php 
            $btnUrl = !empty($active_promotion['button_url']) ? $active_promotion['button_url'] : '#contact';
            $btnText = !empty($active_promotion['button_text']) ? $active_promotion['button_text'] : 'Claim Offer';
          ?>
          <a href="<?= htmlspecialchars($btnUrl) ?>" class="btn-promo-primary" data-close-promo>
            <span><?= htmlspecialchars($btnText) ?></span>
            <i class="bx bx-right-arrow-alt" aria-hidden="true"></i>
          </a>
          <button type="button" class="btn-promo-secondary" data-close-promo>
            Dismiss
          </button>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>


  <!-- ─── Scripts ─────────────────────────────────────────────── -->
  <!-- Typed.js -->
  <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12/lib/typed.min.js"></script>
  <!-- EmailJS -->
  <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
  <!-- Your app JS -->
  <script src="/js/app.js"></script>

  <!-- Editorial Hero Motion (Web Animations API + Parallax) -->
  <script>
    (function () {
      const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const photoStage = document.getElementById('ehPhotoStage');
      const photo = document.getElementById('ehPhoto');
      const titleLines = Array.from(document.querySelectorAll('.eh-title .eh-line-inner'));
      const reveals = Array.from(document.querySelectorAll('.eh-reveal'));
      const progressFill = document.getElementById('ehProgressFill');
      const counters = Array.from(document.querySelectorAll('[data-eh-count]'));

      if (reduced || !photoStage) return;

      // Masked title rise (1s, 110ms stagger)
      titleLines.forEach((line, i) => {
        line.animate(
          [{ transform: 'translateY(108%)' }, { transform: 'translateY(0%)' }],
          { duration: 1000, delay: 80 + i * 110, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'backwards' }
        );
      });

      // Portrait rise + unblur + fade (1.3s)
      photoStage.animate(
        [
          { opacity: 0, transform: 'translateY(40px)', filter: 'blur(14px)' },
          { opacity: 1, transform: 'translateY(0px)', filter: 'blur(0px)' }
        ],
        { duration: 1300, delay: 60, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'backwards' }
      );

      // Staggered UI elements (14px rise, 55ms stagger)
      reveals.forEach((el, i) => {
        el.animate(
          [{ opacity: 0, transform: 'translateY(14px)' }, { opacity: 1, transform: 'translateY(0px)' }],
          { duration: 720, delay: 140 + i * 55, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'backwards' }
        );
      });

      // Progress bar draw
      if (progressFill) {
        progressFill.animate(
          [{ transform: 'scaleX(0)' }, { transform: 'scaleX(1)' }],
          { duration: 1200, delay: 500, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'backwards' }
        );
      }

      // Count-up stats (1.4s)
      counters.forEach((el) => {
        const target = parseInt(el.dataset.ehCount, 10) || 0;
        const suffix = el.dataset.ehSuffix || '';
        const start = performance.now();
        el.textContent = '0' + suffix;
        function step(now) {
          const t = Math.min(1, (now - start) / 1400);
          const eased = 1 - Math.pow(1 - t, 3);
          el.textContent = Math.round(target * eased) + suffix;
          if (t < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      });

      // Subtle 0.12x scroll drift on hero portrait + manifesto word-by-word scroll fill
      const statementEl = document.getElementById('ehStatementText');
      const wordSpans = [];
      if (statementEl) {
        statementEl.querySelectorAll('.eh-stmt-line').forEach((line) => {
          const words = line.textContent.trim().split(/\s+/);
          line.textContent = '';
          words.forEach((word, idx) => {
            const span = document.createElement('span');
            span.className = 'eh-stmt-word';
            span.textContent = word + (idx < words.length - 1 ? ' ' : '');
            line.appendChild(span);
            wordSpans.push(span);
          });
        });
      }

      const GREY = 111;
      const WHITE = 244;
      const SOFT_EDGE = 3;

      function paintStatement(progress) {
        if (!wordSpans.length) return;
        const clamped = Math.max(0, Math.min(1, progress));
        const total = wordSpans.length;
        const head = clamped * (total + SOFT_EDGE);
        for (let i = 0; i < total; i++) {
          const t = Math.max(0, Math.min(1, (head - i) / SOFT_EDGE));
          const v = Math.round(GREY + (WHITE - GREY) * t);
          wordSpans[i].style.color = 'rgb(' + v + ',' + v + ',' + v + ')';
        }
      }

      let ticking = false;
      function handleEditorialScroll() {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
          ticking = false;
          if (window.innerWidth > 760 && photo) {
            const sy = Math.min(window.scrollY || 0, 960);
            photo.style.transform = 'translate3d(0, ' + (sy * 0.12).toFixed(2) + 'px, 0)';
          }
          if (statementEl) {
            const rect = statementEl.getBoundingClientRect();
            const vh = window.innerHeight;
            const startY = vh * 0.85;
            const endY = vh * 0.22;
            const progress = (startY - rect.top) / (startY - endY + rect.height * 0.45);
            paintStatement(progress);
          }
        });
      }

      window.addEventListener('scroll', handleEditorialScroll, { passive: true });
      handleEditorialScroll();

      // Trust Panel count-up & staggered orb pop-in on viewport enter
      const trustPanel = document.getElementById('ehTrustPanel');
      const trustCounters = Array.from(document.querySelectorAll('[data-eh-trust-count]'));
      const badgeOrbs = Array.from(document.querySelectorAll('#ehBadgeGrid .eh-badge-orb'));

      if (trustPanel) {
        badgeOrbs.forEach((orb) => {
          orb.style.opacity = '0';
          orb.style.transform = 'scale(0.4)';
        });

        const trustObs = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            trustObs.disconnect();

            trustCounters.forEach((el) => {
              const target = parseInt(el.dataset.ehTrustCount, 10) || 0;
              const suffix = el.dataset.ehSuffix || '';
              const start = performance.now();
              el.textContent = '0' + suffix;
              function step(now) {
                const t = Math.min(1, (now - start) / 1400);
                const eased = 1 - Math.pow(1 - t, 3);
                el.textContent = Math.round(target * eased) + suffix;
                if (t < 1) requestAnimationFrame(step);
              }
              requestAnimationFrame(step);
            });

            badgeOrbs.forEach((orb, i) => {
              orb.style.opacity = '1';
              orb.style.transform = 'scale(1)';
              orb.animate(
                [{ opacity: 0, transform: 'scale(0.4)' }, { opacity: 1, transform: 'scale(1)' }],
                { duration: 540, delay: i * 60, easing: 'cubic-bezier(0.34, 1.45, 0.64, 1)', fill: 'backwards' }
              );
            });
          });
        }, { threshold: 0.2 });

        trustObs.observe(trustPanel);
      }
    })();
  </script>

</body>

</html>