<section class="public-page-hero">
  <p class="site-eyebrow"><span></span> <?= e($page['eyebrow']) ?></p>
  <h1><?= e($page['heading']) ?><br><em><?= e($page['highlight']) ?></em></h1>
  <p><?= e($page['intro']) ?></p>
  <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss your project</a>
</section>

<?php if (!empty($page['sections'])): ?>
  <div class="public-content-sections">
    <?php foreach ($page['sections'] as $index => $section): ?>
      <section class="public-content-section">
        <span class="public-section-number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?> / <?= e($page['title']) ?></span>
        <div><h2><?= e($section['title']) ?></h2><p><?= e($section['body']) ?></p></div>
        <?php if (!empty($section['items'])): ?>
          <ul><?php foreach ($section['items'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if (!empty($page['cards'])): ?>
  <section class="public-cards-section">
    <p class="site-eyebrow">01 / <?= e($page['title']) ?></p>
    <div class="public-card-grid">
      <?php foreach ($page['cards'] as $index => $card): ?>
        <article class="public-info-card">
          <span><?= e($card['label']) ?></span>
          <strong><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></strong>
          <h2><?= e($card['title']) ?></h2>
          <p><?= e($card['body']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <?php if (!empty($page['note'])): ?><p class="public-page-note"><?= e($page['note']) ?></p><?php endif; ?>
  </section>
<?php endif; ?>

<section class="marketing-closing public-page-closing">
  <p class="site-eyebrow">HAVE A PRODUCT QUESTION?</p>
  <h2>Let’s work out your <em>next step.</em></h2>
  <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let's Discuss</a>
</section>
