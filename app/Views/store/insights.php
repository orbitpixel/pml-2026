<?php
$listingImage = static function (array $article): string {
    $slug = $article['slug'];
    return url((is_file(BASE_PATH . '/content/insight-images/' . $slug . '.svg') ? '/insight-cover/' : '/insight-image/') . rawurlencode($slug));
};
$likeCounts = $likeCounts ?? null;
?>
<style>
.insights-page .insights-featured-visual{padding:0;overflow:hidden;min-width:0}
.insights-page .insights-featured-visual img{display:block;width:100%;height:100%;min-height:180px;object-fit:cover}
.insights-page .insights-article-thumbnail{display:block;width:100%;aspect-ratio:1200/630;overflow:hidden;border-radius:10px;margin-bottom:1rem}
.insights-page .insights-article-thumbnail img{display:block;width:100%;height:100%;object-fit:cover}
.insights-page .insights-featured-footer{flex-wrap:wrap}
.insights-page .insights-article-footer{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem;margin-top:auto;padding-top:12px}
.insights-page .insights-article-footer .insights-article-link{margin:0;padding:0}
.insights-page .insight-list-likes{display:inline-flex;align-items:center;gap:.35rem;white-space:nowrap;font-size:.75rem;font-weight:600;color:#565b61}
.insights-page .insight-list-likes svg{width:16px;height:16px;flex:none;color:#ad2445}
</style>
<div class="insights-page">
  <section class="insights-hero">
    <div>
      <h1>Technology worth<br><em>thinking about.</em></h1>
      <p>Practical thoughts on building, fixing and improving websites, applications, AI products and digital systems.</p>
    </div>
    <aside class="insights-code-card" aria-label="Illustration of investigating and fixing an application">
      <div class="insights-code-top"><span></span><span></span><span></span><small>APPLICATION / DIAGNOSTICS</small></div>
      <div class="insights-code-lines" aria-hidden="true">
        <p><i>01</i><span>const</span> application = <b>build</b>();</p>
        <p><i>02</i>application.<b>fails</b>();</p>
        <p class="insights-code-comment"><i>03</i>// What now?</p>
        <p><i>04</i><b>diagnose</b>(application);</p>
        <p><i>05</i><b>fix</b>(rootCause);</p>
        <p class="insights-code-comment"><i>06</i>// Back to production</p>
      </div>
      <ul><li>BUILD</li><li>FIX</li><li>LIVE</li></ul>
    </aside>
  </section>

  <section class="insights-featured">
    <div class="insights-featured-visual">
      <img src="<?= e($listingImage($featured)) ?>" alt="<?= e($featured['title']) ?> — article cover" width="1200" height="630" decoding="async">
    </div>
    <div class="insights-featured-copy">
      <p class="site-eyebrow"><span></span> FEATURED</p>
      <h2><?= e($featured['title']) ?></h2>
      <p><?= e($featured['summary']) ?></p>
      <div class="insights-featured-footer">
        <span><?= e($featured['label']) ?></span>
        <?php if ($likeCounts !== null): $count = (int) ($likeCounts[$featured['slug']] ?? 0); ?>
          <span class="insight-list-likes" data-likes-slug="<?= e($featured['slug']) ?>" data-like-count="<?= $count ?>"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg><span><?= $count ?> <?= $count === 1 ? 'like' : 'likes' ?></span></span>
        <?php endif; ?>
        <a href="<?= e(url('/insights/' . $featured['slug'])) ?>">Read insight</a>
      </div>
    </div>
  </section>

  <section class="insights-explore">
    <div class="insights-explore-heading">
      <p class="site-eyebrow">EXPLORE</p>
      <h2>Ideas across the stack.</h2>
    </div>
    <?php foreach ($groups as $group): ?>
      <section class="insights-category" aria-labelledby="insights-category-<?= e($group['number']) ?>">
        <div class="insights-category-heading">
          <span class="insights-category-number"><?= e($group['number']) ?></span>
          <div><p class="site-eyebrow"><?= e($group['label']) ?></p><h3 id="insights-category-<?= e($group['number']) ?>"><?= e($group['title']) ?></h3></div>
        </div>
        <div class="insights-article-grid">
          <?php foreach ($group['articles'] as $index => $article): ?>
            <article class="insights-article-card">
              <a class="insights-article-thumbnail" href="<?= e(url('/insights/' . $article['slug'])) ?>" aria-label="<?= e($article['title']) ?>">
                <img src="<?= e($listingImage($article)) ?>" alt="<?= e($article['title']) ?> — article cover" width="1200" height="630" loading="lazy" decoding="async">
              </a>
              <div class="insights-article-meta"><span><?= e($article['label']) ?></span><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span></div>
              <h4><a href="<?= e(url('/insights/' . $article['slug'])) ?>"><?= e($article['title']) ?></a></h4>
              <p><?= e($article['summary']) ?></p>
              <div class="insights-article-footer">
                <a class="insights-article-link" href="<?= e(url('/insights/' . $article['slug'])) ?>">Read insight</a>
                <?php if ($likeCounts !== null): $count = (int) ($likeCounts[$article['slug']] ?? 0); ?>
          <span class="insight-list-likes" data-likes-slug="<?= e($article['slug']) ?>" data-like-count="<?= $count ?>"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg><span><?= $count ?> <?= $count === 1 ? 'like' : 'likes' ?></span></span>
        <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </section>

  <section class="insights-closing">
    <div>
      <p class="site-eyebrow">HAVE A TECHNICAL QUESTION?</p>
      <h2>Sometimes the fastest way<br>to learn is <em>to ask.</em></h2>
    </div>
    <div>
      <p>Tell us what you’re trying to build, fix or improve.</p>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a>
    </div>
  </section>
</div>
