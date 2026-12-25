<?php
require __DIR__ . '/inc/layout.php';
page_start('Book a Sattva Site Visit in Bangalore | Contact ARN Capital',
    'Contact ARN Capital to book a site visit for Sattva Aangane, Sattva Songbird or Sattva City in Bangalore. Get brochures, floor plans and cost sheets.',
    'book site visit Sattva, Sattva Bangalore enquiry, Sattva Aangane site visit, Sattva Songbird booking, Sattva City booking, ARN Capital contact',
    '/contact', 'contact');
$sel = isset($_GET['project']) ? (string)$_GET['project'] : '';
?>
<section class="wrap sec"><h2>Book a site visit</h2><p class="intro">Tell us which project you like and we will call you back.</p></section>
<section class="wrap sec two">
  <div>
    <h2>Reach ARN Capital</h2>
    <p><a href="tel:<?= e($cfg['phone']) ?>"><?= e($cfg['phone_label']) ?></a><br>
    <a href="https://wa.me/<?= e($cfg['whatsapp']) ?>">WhatsApp</a><br>
    <a href="mailto:<?= e($cfg['email']) ?>"><?= e($cfg['email']) ?></a></p>
  </div>
  <?php lead_form($sel); ?>
</section>
<?php page_end(); ?>
