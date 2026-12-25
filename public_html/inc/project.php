<?php
// Shared template for a Sattva project page. The page file sets $slug.
require_once __DIR__ . '/layout.php';
$p = $projects[$slug];
page_start($p['title'], $p['desc'], $p['keywords'], '/' . $p['file'], $p['file'], $slug);
?>
<section class="hero" style="background-image:linear-gradient(90deg,rgba(0,0,0,.62),rgba(0,0,0,.15) 70%),url('<?= e($p['hero']) ?>')">
  <div class="wrap">
    <h1><?= e($p['headline']) ?></h1>
    <p class="sl"><?= e($p['subline']) ?></p>
    <p class="l2"><?= e($p['line2']) ?></p>
    <p class="pin">&#9906; <?= e($p['location']) ?></p>
    <button class="pill big" type="button" data-open-enquiry>Get a call back</button>
  </div>
</section>

<section class="wrap sec">
  <div class="stats">
    <?php foreach ($p['stats'] as $s): ?><div><b><?= e($s[0]) ?></b><span><?= e($s[1]) ?></span></div><?php endforeach; ?>
  </div>
  <p class="intro"><?= e($p['intro']) ?></p>
</section>

<section class="wrap sec" id="amenities">
  <h2>Amenities</h2>
  <div class="two">
    <ul class="ticks"><?php foreach ($p['highlights'] as $h): ?><li><?= e($h) ?></li><?php endforeach; ?></ul>
    <ul class="ticks"><?php foreach ($p['amenities'] as $h): ?><li><?= e($h) ?></li><?php endforeach; ?></ul>
  </div>
</section>

<?php if ($p['gallery']): ?>
<section class="wrap sec" id="gallery">
  <h2>Gallery</h2>
  <div class="gal">
    <?php foreach ($p['gallery'] as $img => $cap): ?>
    <figure><img src="img/<?= e($img) ?>.jpg" alt="<?= e($p['name'] . ' - ' . $cap) ?>" loading="lazy"><figcaption><?= e($cap) ?></figcaption></figure>
    <?php endforeach; ?>
  </div>
  <p class="small muted">Artistic impressions from the Sattva brochure.</p>
</section>
<?php endif; ?>

<section class="wrap sec" id="floorplan">
  <h2>Floor plan and pricing</h2>
  <div class="tablewrap"><table>
    <tr><th>Type</th><th>Size</th><th>Price</th></tr>
    <?php foreach ($p['configs'] as $c): ?><tr><td><?= e($c[0]) ?></td><td><?= e($c[1]) ?></td><td><?= e($c[2]) ?></td></tr><?php endforeach; ?>
  </table></div>
  <p class="small muted"><?= e($p['note']) ?><?= $p['rera'] ? ' RERA No: ' . e($p['rera']) . '.' : '' ?></p>
  <?php if ($p['plans'] || $p['masterplan']): ?>
  <div class="plans">
    <?php if ($p['masterplan']): ?><figure><img src="img/<?= e($p['masterplan']) ?>.jpg" alt="<?= e($p['name']) ?> master plan" loading="lazy"><figcaption>Master plan</figcaption></figure><?php endif; ?>
    <?php foreach ($p['plans'] as $img => $cap): ?><figure><img src="img/<?= e($img) ?>.jpg" alt="<?= e($cap) ?>" loading="lazy"><figcaption><?= e($cap) ?></figcaption></figure><?php endforeach; ?>
  </div>
  <?php endif; ?>
  <p><button class="pill" type="button" data-open-enquiry>Request floor plans and cost sheet</button></p>

  <?php if ($slug === 'sattva-city'): ?>
  <h3 id="cost-sheet">Indicative cost sheet</h3>
  <div class="tablewrap"><table class="cost">
    <tr><th></th><?php foreach ($costSheet['sizes'] as $s): ?><th><?= e($s) ?></th><?php endforeach; ?></tr>
    <?php foreach ($costSheet['rows'] as $r): ?>
    <tr><td><?= e($r[0]) ?></td><?php foreach ($r[1] as $v): ?><td><?= $r[2] ? e(inr($v)) : e(number_format($v)) ?></td><?php endforeach; ?></tr>
    <?php endforeach; ?>
  </table></div>
  <h3>Construction-linked payment plan</h3>
  <div class="tablewrap"><table>
    <?php foreach ($costSheet['plan'] as $r): ?><tr><td><?= e($r[0]) ?></td><td><?= e($r[1]) ?></td></tr><?php endforeach; ?>
  </table></div>
  <ul class="small muted"><?php foreach ($costSheet['notes'] as $n): ?><li><?= e($n) ?></li><?php endforeach; ?></ul>
  <?php endif; ?>
</section>

<section class="wrap sec" id="location">
  <h2>Location</h2>
  <p><?= e($p['location']) ?> &middot; <a href="<?= e($p['map']) ?>" target="_blank" rel="noopener">Open in Google Maps</a></p>
  <div class="tablewrap"><table>
    <?php foreach ($p['connectivity'] as $c): ?><tr><td><?= e($c[0]) ?></td><td><?= e($c[1]) ?></td></tr><?php endforeach; ?>
  </table></div>
</section>
<?php page_end($p['name']); ?>
