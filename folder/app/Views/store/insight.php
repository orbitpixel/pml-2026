<article class="insight-detail">
  <header class="insight-detail-hero">
    <a class="insight-back-link" href="<?= e(url('/insights')) ?>">&larr; All insights</a>
    <p class="site-eyebrow"><span></span> <?= e($insight['category_title']) ?></p>
    <div class="insight-detail-meta"><span><?= e($insight['label']) ?></span><span>INSIGHT / <?= e(strtoupper($insight['category'])) ?></span></div>
    <h1><?= e($insight['title']) ?></h1>
    <p class="insight-detail-summary"><?= e($insight['summary']) ?></p>
  </header>

  <div class="insight-detail-layout">
    <aside class="insight-detail-aside">
      <span class="site-eyebrow">IN THIS INSIGHT</span>
      <p><?= e($insight['category_title']) ?></p>
      <a href="<?= e(url('/insights')) ?>">Browse more insights</a>
    </aside>
    <div class="insight-detail-content">
      <?php foreach ($insight['paragraphs'] as $paragraph): ?>
        <p><?= e($paragraph) ?></p>
      <?php endforeach; ?>
      <a class="insight-detail-contact" href="<?= e(url('/lets-discuss')) ?>">Have a question about this topic? Let’s talk</a>
    </div>
  </div>

  <nav class="insight-detail-footer" aria-label="Insight navigation">
    <a href="<?= e(url('/insights')) ?>">&larr; Back to all insights</a>
    <a href="<?= e(url('/lets-discuss')) ?>">Discuss your project</a>
  </nav>
</article>
