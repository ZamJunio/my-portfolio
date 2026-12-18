<?php
$pageTitle = 'Samuel — Portfolio';
$pageDescription = "Explore Sam's portfolio of clothing design, school projects, and creative work.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:image" content="assets/samuel-favicon.png">
<meta property="og:image:alt" content="SAM in ornate white calligraphy">
<meta name="twitter:card" content="summary">
<meta name="twitter:image" content="assets/samuel-favicon.png">
<link rel="icon" type="image/png" href="assets/samuel-favicon.png">
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <a class="brand" href="#hero" aria-label="Portfolio home"><img src="assets/sam-logo.png" alt="SAM"></a>
  <nav aria-label="Main navigation">
    <a href="#intro">About me</a>
    <a href="#showcase">My work</a>
    <a href="#expertise">My Hobby</a>
  </nav>
</header>

<section id="hero">
  <div class="hero-copy">
    <img class="hero-logo" src="assets/samuel-graffiti-logo.png" alt="Samuel Portfolio">
    <button class="btn" id="viewBtn" type="button">View My Portfolio</button>
  </div>
  <span class="hint">Scroll ↓</span>
</section>

<section id="intro">
  <div class="wrap">
    <div class="intro-copy">
      <p class="label">About me</p>
      <p class="big">I’m Sam,</p>
      <p class="sub"> a third-year BSIT student who loves designing clothes and exploring new things. I enjoy bringing fresh ideas to life through clothing design and discovering new creative possibilities. I do my best work in a calm, supportive environment rather than under pressure.</p>
    </div>
    <div class="about-photo">
      <div class="hero-portrait" tabindex="0" aria-label="Portrait of Samuel. Hover or focus to view the alternate portrait.">
        <img class="portrait-default" src="assets/hero-portrait.png" alt="Samuel facing forward in a white shirt">
        <img class="portrait-hover" src="assets/hero-portrait-hover.png" alt="Samuel wearing sunglasses and a denim jacket">
      </div>
    </div>
  </div>
</section>

<section id="showcase">
  <div class="wrap">
    <p class="label">My work</p>
    <div class="cols">
      <div class="box" id="certifications">
        <span class="num">01</span>
        <h3><img src="assets/certifications-heading.png" alt=""><span class="visually-hidden">Certifications</span></h3>
        <button class="box-cta" type="button" aria-haspopup="dialog" aria-controls="modal">View Project</button>
      </div>
      <div class="box" id="school-projects">
        <span class="num">02</span>
        <h3><img src="assets/school-projects-heading.png" alt=""><span class="visually-hidden">School Projects</span></h3>
        <button class="box-cta" type="button" aria-haspopup="dialog" aria-controls="modal">View Project</button>
      </div>
      <div class="box" id="recent-project">
        <span class="num">03</span>
        <h3><img src="assets/clothing-project-heading.png" alt=""><span class="visually-hidden">Clothing Design Projects</span></h3>
        <button class="box-cta" type="button" aria-haspopup="dialog" aria-controls="modal">View Project</button>
      </div>
    </div>
  </div>
</section>

<section id="expertise">
  <div class="wrap">
    <p class="label">Hobby</p>
    <div class="stack">
      <div class="exp"><span class="n">01</span><div><h3>VIDEO EDITING</h3><p>using aligt motion.</p></div></div>
      <div class="exp"><span class="n">02</span><div><h3>CLOTHING DESIGNING </h3><p>Using Picasrt</p></div></div>
      <div class="exp"><span class="n">03</span><div><h3>UI/UX Design</h3><p>Using Figma.</p></div></div>
    </div>
  </div>
</section>

<footer>
  <div class="footer-main">
    <div class="brand">
      <img class="footer-signature" src="assets/sam-footer-signature.png" alt="SAM">
    </div>
    <div class="footer-contact">
      <p class="footer-contact-title">Contact me</p>
      <nav class="footer-social-links" aria-label="Social media and contact links">
        <a href="https://www.instagram.com/swagscale100/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
          <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.25" fill="currentColor"/></svg>
        </a>
        <a href="mailto:samjunio0123@gmail.com" aria-label="Email Samuel">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M2.5 6.5v11h3.2V9.7L12 14.5l6.3-4.8v7.8h3.2v-11L12 13 2.5 6.5Zm3.2 0L12 11l6.3-4.5H5.7Z"/></svg>
        </a>
        <a href="https://www.facebook.com/SamJunio19" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13h2.8v8h3.4Z"/></svg>
        </a>
      </nav>
    </div>
  </div>
</footer>

<div class="modal" id="modal" aria-hidden="true">
  <div class="panel" role="dialog" aria-modal="true" aria-labelledby="mTitle">
    <span class="num" id="mNum"></span>
    <h3 id="mTitle"></h3>
    <p class="desc" id="mDesc" hidden></p>
    <ul id="mList" hidden></ul>
    <p class="more" id="mMore" hidden></p>
    <div class="clothing-project" id="clothingProject" hidden>
      <p class="clothing-label">Clothing Design</p>
      <div class="project-gallery clothing-gallery">
        <figure class="project-card">
          <button class="project-card-image" type="button" aria-label="View D-LACK DESIGN clothing project full size">
            <img src="assets/clothing-design-1.jfif" alt="D-LACK DESIGN clothing design">
          </button>
          <figcaption class="project-card-body"><span class="project-card-title">D-LACK DESIGN</span><span class="project-tag">Clothing Design</span></figcaption>
        </figure>
        <figure class="project-card">
          <button class="project-card-image" type="button" aria-label="View BATANG BIGNAY clothing design full size">
            <img src="assets/clothing-design-2.jfif" alt="BATANG BIGNAY unreleased clothing design">
          </button>
          <figcaption class="project-card-body"><span class="project-card-title">BATANG BIGNAY</span><span class="project-tag">Unreleased</span></figcaption>
        </figure>
        <figure class="project-card">
          <button class="project-card-image" type="button" aria-label="View BATANG BIGNAY clothing design full size">
            <img src="assets/clothing-design-3.jfif" alt="BATANG BIGNAY unreleased clothing design">
          </button>
          <figcaption class="project-card-body"><span class="project-card-title">BATANG BIGNAY</span><span class="project-tag">Unreleased</span></figcaption>
        </figure>
      </div>
      <p class="clothing-label jorts-label">JORTS DESIGN</p>
      <div class="project-gallery clothing-gallery jorts-gallery">
        <figure class="project-card">
          <button class="project-card-image" type="button" aria-label="View JORTS DESIGN 1 full size">
            <img src="assets/jorts-design-1.jfif" alt="Jorts design 1">
          </button>
          <figcaption class="project-card-body"><span class="project-card-title">JORTS DESIGN 1</span><span class="project-tag">Jorts</span></figcaption>
        </figure>
        <figure class="project-card">
          <button class="project-card-image" type="button" aria-label="View JORTS DESIGN 2 full size">
            <img src="assets/jorts-design-2.jfif" alt="Jorts design 2">
          </button>
          <figcaption class="project-card-body"><span class="project-card-title">JORTS DESIGN 2</span><span class="project-tag">Jorts</span></figcaption>
        </figure>
        <figure class="project-card">
          <button class="project-card-image" type="button" aria-label="View JORTS DESIGN 3 full size">
            <img src="assets/jorts-design-3.jfif" alt="Jorts design 3">
          </button>
          <figcaption class="project-card-body"><span class="project-card-title">JORTS DESIGN 3</span><span class="project-tag">Jorts</span></figcaption>
        </figure>
        <figure class="project-card">
          <button class="project-card-image" type="button" aria-label="View JORTS DESIGN 4 full size">
            <img src="assets/jorts-design-4.jfif" alt="Jorts design 4">
          </button>
          <figcaption class="project-card-body"><span class="project-card-title">JORTS DESIGN 4</span><span class="project-tag">Jorts</span></figcaption>
        </figure>
        <figure class="project-card">
          <button class="project-card-image" type="button" aria-label="View JORTS DESIGN 5 full size">
            <img src="assets/jorts-design-5.jfif" alt="Jorts design 5">
          </button>
          <figcaption class="project-card-body"><span class="project-card-title">JORTS DESIGN 5</span><span class="project-tag">Jorts</span></figcaption>
        </figure>
      </div>
    </div>
    <div class="project-preview" id="projectPreview" hidden>
      <div class="project-gallery school-project-gallery">
        <article class="project-card">
          <a class="project-card-preview website-preview" href="https://capable-kelpie-b8fc29.netlify.app/shop" target="_blank" rel="noopener noreferrer" aria-label="Open school website project in a new tab">
            <span class="website-preview-browser" aria-hidden="true"><span></span><span></span><span></span></span>
            <span class="website-preview-title" aria-hidden="true">Soft Sculpture</span>
            <span class="website-preview-action" aria-hidden="true">Open project ↗</span>
          </a>
          <div class="project-card-body">
            <h4 class="project-card-title">Soft Sculpture</h4>
            <div class="project-card-tags"><span class="project-tag">Website</span><span class="project-tag">School Project</span></div>
            <a class="project-card-link" href="https://capable-kelpie-b8fc29.netlify.app/shop" target="_blank" rel="noopener noreferrer">Open website ↗</a>
          </div>
        </article>
        <article class="project-card">
          <a class="project-card-preview video-preview" href="https://youtu.be/yau3Ca5MlAI?si=5LG2LukhOnro3Ftu" target="_blank" rel="noopener noreferrer" aria-label="Watch school video editing project on YouTube">
            <img src="assets/video-editing-preview.jpg" alt="">
            <span class="video-preview-label" aria-hidden="true">Video Editing</span>
            <span class="video-preview-play" aria-hidden="true">▶</span>
          </a>
          <div class="project-card-body">
            <h4 class="project-card-title">Video Editing</h4>
            <div class="project-card-tags"><span class="project-tag">Video</span><span class="project-tag">School Project</span></div>
            <a class="project-card-link" href="https://youtu.be/yau3Ca5MlAI?si=5LG2LukhOnro3Ftu" target="_blank" rel="noopener noreferrer">Watch on YouTube ↗</a>
          </div>
        </article>
      </div>
    </div>
    <button class="btn" id="mClose" type="button">Close</button>
  </div>
</div>

<div class="viewer" id="viewer" aria-hidden="true">
  <p class="vt" id="vTitle"></p>
  <img id="vImg" alt="Certificate">
  <button class="btn" id="vClose" type="button">Close</button>
</div>

<script src="script.js" defer></script>
</body>
</html>
