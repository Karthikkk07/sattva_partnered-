<?php
require_once __DIR__ . '/data.php';

function page_start($title, $desc, $keywords, $path, $active = '', $slug = '') {
    global $cfg, $projects;
    $url = 'https://arninvest.in/sattva' . $path;
    ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="keywords" content="<?= e($keywords) ?>">
<meta name="robots" content="noindex, nofollow"><!-- prototype: remove before launch -->
<link rel="canonical" href="<?= e($url) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:type" content="website">
<link rel="icon" href="img/favicon.ico" sizes="any">
<link rel="icon" type="image/png" href="img/favicon.png">
<link rel="apple-touch-icon" href="img/apple-touch-icon.png">
<link rel="stylesheet" href="css/sattva.css">
</head>
<body>
<header class="top">
  <div class="wrap bar">
    <a class="brand" href="./"><img src="img/arn-capital-logo.svg" alt="ARN Capital" width="190" height="53"></a>
    <div class="partner"><span>In partnership with</span><img src="img/sattva-logo.png" alt="Sattva Group" width="64" height="43"></div>
    <nav id="nav">
      <a href="./"<?= $active === 'home' ? ' class="on"' : '' ?>>Home</a>
      <?php if ($slug): ?>
      <a href="#amenities">Amenities</a>
      <a href="#gallery">Gallery</a>
      <a href="#floorplan">Floor plan</a>
      <a href="#location">Location</a>
      <?php else: foreach ($projects as $p): ?>
      <a href="<?= e($p['file']) ?>"<?= $active === $p['file'] ? ' class="on"' : '' ?>><?= e($p['name']) ?></a>
      <?php endforeach; endif; ?>
      <button class="pill" type="button" data-open-enquiry>Get a call back</button>
    </nav>
    <button class="burger" aria-label="Menu" onclick="document.getElementById('nav').classList.toggle('open')">&#9776;</button>
  </div>
</header>
<?php
}

function page_end($interest = '') {
    global $cfg, $projects;
    ?>
<footer>
  <div class="wrap grid3">
    <div>
      <img src="img/arn-capital-logo.svg" alt="ARN Capital" width="170" height="47" class="flogo">
      <p>In partnership with Sattva Group. <?= e($cfg['tagline']) ?>. We help you choose, visit and book.</p>
    </div>
    <div>
      <h4>Sattva projects</h4>
      <?php foreach ($projects as $p): ?><a href="<?= e($p['file']) ?>"><?= e($p['name']) ?></a><?php endforeach; ?>
    </div>
    <div>
      <h4>Contact</h4>
      <a href="tel:<?= e($cfg['phone']) ?>"><?= e($cfg['phone_label']) ?></a>
      <a href="https://wa.me/<?= e($cfg['whatsapp']) ?>">WhatsApp us</a>
      <a href="mailto:<?= e($cfg['email']) ?>"><?= e($cfg['email']) ?></a>
    </div>
  </div>
  <div class="wrap legal">
    *Prices are starting/indicative prices, subject to change without notice. Images, layouts and amenities in brochures are artistic impressions. Project details are as per Sattva Group material and the approvals of the competent authorities; the Agreement for Sale and RERA filings prevail. ARN Capital is a real estate advisor and not the developer. This is a prototype for review.
  </div>
</footer>
<button class="enq" type="button" data-open-enquiry>ENQUIRE NOW</button>
<a class="wa" href="https://wa.me/<?= e($cfg['whatsapp']) ?>?text=Hi%2C%20I%20want%20details%20on%20Sattva%20projects" aria-label="WhatsApp">WhatsApp</a>
<div class="modal" id="enquiry" hidden>
  <div class="box">
    <button class="x" type="button" data-close-enquiry aria-label="Close">&times;</button>
    <h3>Get a call back</h3>
    <p class="muted">Share your details and our team will call you.</p>
    <?php lead_form($interest); ?>
  </div>
</div>
<script src="js/site.js"></script>
</body>
</html>
<?php
}

function lead_form($interest = '') {
    global $projects, $otherProjects, $completedProjects;
    ?>
<form class="lead" data-lead action="api-lead.php" method="post">
  <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
  <label>Name<input name="name" required maxlength="80" autocomplete="name"></label>
  <label>Phone<input name="phone" type="tel" required pattern="[0-9+ ]{10,15}" maxlength="15" autocomplete="tel"></label>
  <label>Email (optional)<input name="email" type="email" maxlength="120" autocomplete="email"></label>
  <label>Interested in
    <select name="project" data-project-select>
      <optgroup label="Featured with ARN Capital">
      <?php foreach ($projects as $p): ?>
      <option value="<?= e($p['name']) ?>"<?= $interest === $p['name'] ? ' selected' : '' ?>><?= e($p['name']) ?></option>
      <?php endforeach; ?>
      </optgroup>
      <optgroup label="Other ongoing Sattva Group projects">
      <?php foreach ($otherProjects as $p): ?>
      <option value="<?= e($p['name']) ?>"<?= $interest === $p['name'] ? ' selected' : '' ?>><?= e($p['name']) ?></option>
      <?php endforeach; ?>
      </optgroup>
      <optgroup label="Completed Sattva Group projects">
      <?php foreach ($completedProjects as $p): ?>
      <option value="<?= e($p['name']) ?>"<?= $interest === $p['name'] ? ' selected' : '' ?>><?= e($p['name']) ?></option>
      <?php endforeach; ?>
      </optgroup>
      <option>Not sure yet</option>
    </select>
  </label>
  <button type="submit">Request callback</button>
  <p class="msg" role="status"></p>
</form>
<?php
}
