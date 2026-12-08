<?php
$shareUrl = canonical_url('/insights/' . rawurlencode($insight['slug']));
$shareTitle = $insight['title'];
$xShare = 'https://twitter.com/intent/tweet?' . http_build_query(['text' => $shareTitle, 'url' => $shareUrl], '', '&', PHP_QUERY_RFC3986);
$linkedinShare = 'https://www.linkedin.com/sharing/share-offsite/?' . http_build_query(['url' => $shareUrl], '', '&', PHP_QUERY_RFC3986);
$emailShare = 'mailto:?subject=' . rawurlencode($shareTitle) . '&body=' . rawurlencode($shareTitle . "\n\n" . $shareUrl);
?>
<style>
.insight-detail .insight-share{margin-top:1.5rem;display:flex;flex-wrap:wrap;align-items:center;gap:.75rem}
.insight-detail .insight-share-label{font-weight:700;font-size:.9rem}
.insight-detail .insight-share-actions{display:flex;flex-wrap:wrap;gap:.5rem}
.insight-detail .insight-share-action{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:44px;padding:.55rem .8rem;border:1px solid var(--bs-border-color,#cbd5e1);border-radius:8px;background:var(--bs-body-bg,#fff);color:var(--bs-body-color,#222);font:inherit;font-size:.875rem;text-decoration:none;cursor:pointer}
.insight-detail .insight-share-action:hover{background:var(--bs-tertiary-bg,#f1f5f9);color:var(--bs-body-color,#222)}
.insight-detail .insight-share-action:focus-visible{outline:2px solid currentColor;outline-offset:3px}
.insight-detail .insight-share-action svg{width:18px;height:18px;flex:none}
.insight-detail .insight-share-status{flex-basis:100%;font-size:.85rem;margin:0}
.insight-detail .insight-share-status:empty{display:none}
</style>
<article class="insight-detail">
  <header class="insight-detail-hero">
    <a class="insight-back-link" href="<?= e(url('/insights')) ?>">&larr; All insights</a>
    <p class="site-eyebrow"><span></span> <?= e($insight['category_title']) ?></p>
    <div class="insight-detail-meta"><span><?= e($insight['label']) ?></span><span>INSIGHT / <?= e(strtoupper($insight['category'])) ?></span></div>
    <h1><?= e($insight['title']) ?></h1>
    <p class="insight-detail-summary"><?= e($insight['summary']) ?></p>
    <section class="insight-share" aria-label="Share this insight" data-share-url="<?= e($shareUrl) ?>">
      <span class="insight-share-label">Share this insight</span>
      <div class="insight-share-actions">
        <a class="insight-share-action" href="<?= e($xShare) ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on X"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-5-7.4L5.4 22H2.2l7.3-8.4L1 2h6.5l4.6 6.8L18.9 2ZM17.8 20h1.7L6.5 4H4.7l13.1 16Z"/></svg>X</a>
        <a class="insight-share-action" href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" data-share-instagram aria-label="Copy article link and open Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>Instagram</a>
        <a class="insight-share-action" href="<?= e($linkedinShare) ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 3a2 2 0 1 0 0 4 2 2 0 0 0 0-4ZM2.5 9h3V21h-3ZM9 9h3v1.7c.8-1.3 2-2 3.7-2 3.6 0 4.8 2.3 4.8 5.4V21h-3v-6.2c0-2-.6-3.1-2.3-3.1-1.9 0-3.2 1.3-3.2 3.5V21H9Z"/></svg>LinkedIn</a>
        <a class="insight-share-action" href="<?= e($emailShare) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></svg>Email</a>
        <button class="insight-share-action" type="button" data-share-copy><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m10 13 4-4M8 16l-1 1a4 4 0 0 1-6-6l5-5a4 4 0 0 1 6 0m0 12a4 4 0 0 0 6 0l5-5a4 4 0 0 0-6-6l-1 1" transform="translate(1 0) scale(.9)"/></svg>Copy link</button>
      </div>
      <p class="insight-share-status" role="status" aria-live="polite"></p>
    </section>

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

<script>
(()=> {
  const share = document.querySelector('.insight-share');
  if (!share) return;
  const status = share.querySelector('.insight-share-status');
  const copy = async (instagram = false) => {
    try {
      await navigator.clipboard.writeText(share.dataset.shareUrl);
      status.textContent = instagram ? 'Link copied. Paste it into an Instagram message or story link sticker.' : 'Article link copied.';
    } catch {
      status.textContent = 'Copy this article link manually: ' + share.dataset.shareUrl;
    }
  };
  share.querySelector('[data-share-copy]').addEventListener('click', () => copy());
  share.querySelector('[data-share-instagram]').addEventListener('click', () => copy(true));
})();
</script>
