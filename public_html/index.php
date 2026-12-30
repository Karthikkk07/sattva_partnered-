<?php
require __DIR__ . '/inc/layout.php';
page_start('Sattva Apartments in Bangalore | Sattva Aangane, Songbird & Sattva City | ARN Capital',
    'Book Sattva Group apartments in Bangalore with ARN Capital: Sattva Aangane (Old Madras Road), Sattva Songbird Phase II (Budigere Road) and Sattva City (Airport Road). 2, 3 & 4 BHK, site visits and cost sheets.',
    'Sattva apartments Bangalore, Sattva Group projects, Sattva Aangane, Sattva Songbird, Sattva City, 3 BHK apartments Bangalore, luxury apartments Old Madras Road, apartments Airport Road Bangalore, ARN Capital Sattva',
    '/', 'home');
?>
<section class="hero" style="background-image:linear-gradient(90deg,rgba(0,0,0,.62),rgba(0,0,0,.15) 70%),url('img/aangane/aerial.jpg')">
  <div class="wrap">
    <h1>Find your Sattva home<br>in Bengaluru</h1>
    <p class="sl">2, 3 &amp; 4 BHK apartments on Old Madras Road, Budigere Road and Airport Road</p>
    <p class="l2">Trust, it's what Sattva builds. We help you shortlist, visit and book.</p>
    <button class="pill big" type="button" data-open-enquiry>Get a call back</button>
  </div>
</section>

<section class="wrap sec">
  <h2>Sattva projects</h2>
  <div class="cards">
    <?php foreach ($projects as $p): ?>
    <a class="card" href="<?= e($p['file']) ?>">
      <div class="ph" style="background-image:url('<?= e($p['hero']) ?>')"><span class="badge"><?= e($p['status']) ?></span></div>
      <div class="cb">
        <h3><?= e($p['name']) ?></h3>
        <p class="muted"><?= e($p['headline']) ?></p>
        <p class="small"><?= e($p['location']) ?></p>
        <strong class="price"><?= e($p['subline']) ?></strong>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="band">
  <div class="wrap grid3">
    <div><h3>About Sattva Group</h3><p>Founded 1993 in Bengaluru, CRISIL AA/Stable rated, with about 80 million sq.ft. across 124 completed projects (as of April 2026).</p></div>
    <div><h3>Why book with ARN Capital</h3><p>Shortlisting by budget and location, site visits, cost sheets and payment plans, and home loan help.</p></div>
    <div><h3>Pre-launch advantage</h3><p>Sattva Songbird Phase II bookings open with just 5%. Limited inventory.</p></div>
  </div>
</section>

<section class="wrap sec" id="all-projects">
  <h2>All ongoing Sattva Group projects in Bangalore</h2>
  <p class="intro">ARN Capital currently has detailed pricing and floor plans ready for Sattva Aangane, Sattva Songbird and Sattva City. The projects below are also live with Sattva Group - tell us which one interests you and we'll get you the latest pricing, availability and a site visit.</p>
  <div class="cards mini">
    <?php foreach ($otherProjects as $op): ?>
    <div class="card mini-card">
      <div class="ph" style="background-image:url('<?= e($op['img']) ?>')"><span class="badge">Ongoing</span></div>
      <div class="cb">
        <h3><?= e($op['name']) ?></h3>
        <p class="small"><?= e($op['location']) ?></p>
        <p class="muted small"><?= e($op['desc']) ?></p>
        <div class="mini-actions">
          <button class="pill" type="button" data-open-enquiry data-project="<?= e($op['name']) ?>">Get a call back</button>
          <a class="extlink small" href="<?= e($op['link']) ?>" target="_blank" rel="noopener">Sattva Group project page &rarr;</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php page_end(); ?>
