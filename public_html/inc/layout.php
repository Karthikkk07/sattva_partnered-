<?php
require_once __DIR__ . '/data.php';

/** Small inline SVG icons for the footer (same icon set/style used on the AUM Capital site). */
function site_icon($name) {
    $icons = array(
        'phone' => 'M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2z',
        'mail'  => 'M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z',
        'pin'   => 'M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z',
        'whatsapp' => 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z',
    );
    if (!isset($icons[$name])) { return ''; }
    return '<svg class="ic" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="' . $icons[$name] . '"/></svg>';
}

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
<link rel="stylesheet" href="css/sattva.css?v=3">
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
    global $cfg, $projects, $otherProjects, $completedProjects;
    ?>
<footer>
  <div class="wrap ftr-grid">
    <div class="ftr-col">
      <img src="img/arn-capital-logo.svg" alt="ARN Capital" width="170" height="47" class="flogo">
      <p>In partnership with Sattva Group. <?= e($cfg['tagline']) ?>. We help you choose, visit and book.</p>
    </div>
    <div class="ftr-col">
      <h4>Quick links</h4>
      <ul class="ftr-links">
        <li><a href="./">Home</a></li>
        <?php foreach ($projects as $p): ?><li><a href="<?= e($p['file']) ?>"><?= e($p['name']) ?></a></li><?php endforeach; ?>
        <li><a href="./#all-projects">All ongoing projects (<?= count($otherProjects) ?>)</a></li>
        <li><a href="./#completed-projects">Completed projects (<?= count($completedProjects) ?>)</a></li>
        <li><a href="contact">Contact</a></li>
      </ul>
    </div>
    <div class="ftr-col">
      <h4>Visit &amp; call us</h4>
      <p class="ftr-addr"><?= site_icon('pin') ?><span><?php foreach ($cfg['address_lines'] as $i => $line) { echo e($line); if ($i < count($cfg['address_lines']) - 1) echo '<br>'; } ?></span></p>
      <p class="ftr-line"><?= site_icon('phone') ?><a href="tel:<?= e($cfg['phone']) ?>"><?= e($cfg['phone_label']) ?></a></p>
      <p class="ftr-line"><?= site_icon('whatsapp') ?><a href="https://wa.me/<?= e($cfg['whatsapp']) ?>" target="_blank" rel="noopener">WhatsApp us</a></p>
      <p class="ftr-line"><?= site_icon('mail') ?><a href="mailto:<?= e($cfg['email']) ?>"><?= e($cfg['email']) ?></a></p>
      <p class="ftr-line muted"><?= e($cfg['hours']) ?></p>
    </div>
    <div class="ftr-col">
      <h4>Find us on the map</h4>
      <div class="map-box">
        <iframe loading="lazy" title="ARN Capital location" src="https://www.google.com/maps?q=<?= rawurlencode($cfg['maps_query']) ?>&z=16&output=embed" width="100%" height="190" style="border:0" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
      <a class="dir-link" href="<?= e($cfg['maps_url']) ?>" target="_blank" rel="noopener"><?= site_icon('pin') ?> Get directions</a>
    </div>
  </div>
  <div class="wrap ftr-bottom">
    <p>&copy; <?= date('Y') ?> <strong>ARN Capital</strong>. All rights reserved.</p>
    <p class="disc">*Prices are starting/indicative prices, subject to change without notice. Images, layouts and amenities in brochures are artistic impressions. Project details are as per Sattva Group material and the approvals of the competent authorities; the Agreement for Sale and RERA filings prevail. ARN Capital is a real estate advisor and not the developer. This is a prototype for review.</p>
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
<script src="js/site.js?v=3"></script>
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
