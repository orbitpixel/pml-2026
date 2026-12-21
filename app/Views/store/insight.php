<?php
$shareUrl = canonical_url('/insights/' . rawurlencode($insight['slug']));
$shareTitle = $insight['title'];
$likeState = $likeState ?? null;
$xShare = 'https://twitter.com/intent/tweet?' . http_build_query(['text' => $shareTitle, 'url' => $shareUrl], '', '&', PHP_QUERY_RFC3986);
$linkedinShare = 'https://www.linkedin.com/sharing/share-offsite/?' . http_build_query(['url' => $shareUrl], '', '&', PHP_QUERY_RFC3986);
$emailShare = 'mailto:?subject=' . rawurlencode($shareTitle) . '&body=' . rawurlencode($shareTitle . "\n\n" . $shareUrl);
?>
<style>
.insight-detail .insight-share{margin-top:1.5rem;display:flex;flex-wrap:wrap;align-items:center;gap:.75rem}
.insight-detail .insight-share-label{font-weight:700;font-size:.9rem}
.insight-detail .insight-share-actions{display:flex;flex-wrap:wrap;gap:.5rem}
.insight-detail .insight-share-action{display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;padding:0;border:1px solid var(--bs-border-color,#cbd5e1);border-radius:50%;background:var(--bs-body-bg,#fff);color:var(--bs-body-color,#222);text-decoration:none;cursor:pointer;transition:transform .2s ease,background .2s ease,color .2s ease,box-shadow .2s ease}
.insight-detail .insight-share-actions a.insight-share-action:is(:hover,:focus-visible){transform:translateY(-3px);background:var(--share-hover,#334155);border-color:var(--share-hover,#334155);color:#fff;box-shadow:0 5px 12px #0003;text-decoration:none}
.insight-detail .insight-share-actions a.insight-share-action[data-platform="x"]{--share-hover:#000}
.insight-detail .insight-share-actions a.insight-share-action[data-platform="instagram"]{--share-hover:#c13584}
.insight-detail .insight-share-actions a.insight-share-action[data-platform="linkedin"]{--share-hover:#0a66c2}
.insight-detail .insight-share-actions a.insight-share-action[data-platform="email"]{--share-hover:#475569}
.insight-detail .insight-share-actions a.insight-share-action svg{color:inherit;display:block;pointer-events:none}
.insight-detail .insight-share-actions a.insight-share-action:is(:hover,:focus-visible) svg{color:#fff}

.insight-detail{max-width:970px;margin-inline:auto;padding-inline:24px;box-sizing:border-box}
.insight-detail .insight-detail-footer{padding-inline:0}
@media(max-width:767.98px){.insight-detail{padding-inline:5px}}
.insight-detail .insight-title-header{padding:0;margin:0 0 1.5rem;background:none;border:0;box-shadow:none}
.insight-detail .insight-title-header h1{font-size:clamp(1.8rem,4vw,3rem);line-height:1.15;margin:0;color:inherit}
.insight-detail .insight-svg-banner{width:100%;overflow:hidden;border-radius:12px;margin-bottom:1.5rem}
.insight-detail .insight-svg-banner img{display:block;width:100%;height:clamp(180px,30vw,480px);object-fit:cover;object-position:center}
.insight-detail .insight-detail-layout{display:block;width:100%;max-width:none;padding-inline:0}
.insight-detail .insight-detail-content{width:100%;max-width:none}
.insight-detail .insight-share{margin-bottom:1.5rem}
@media(prefers-reduced-motion:reduce){.insight-detail .insight-share-action{transition:none}.insight-detail .insight-share-actions a.insight-share-action:is(:hover,:focus-visible){transform:none}}
.insight-detail .insight-share-action:focus-visible{outline:2px solid currentColor;outline-offset:3px}
.insight-detail .insight-share-action svg{width:18px;height:18px;flex:none}
.insight-detail .insight-share-status{flex-basis:100%;font-size:.85rem;margin:0}
.insight-detail .insight-share-status:empty{display:none}
.insight-detail .insight-reaction{display:flex;flex-wrap:wrap;align-items:center;gap:.65rem;margin:0 0 1.5rem;padding:0}
.insight-detail .insight-like-button{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;min-height:44px;padding:0 1rem;border:1px solid var(--bs-border-color,#cbd5e1);border-radius:999px;background:var(--bs-body-bg,#fff);color:var(--bs-body-color,#222);font:inherit;font-weight:650;cursor:pointer}
.insight-detail .insight-like-button svg{width:20px;height:20px;flex:none}
.insight-detail .insight-like-button[aria-pressed="true"]{color:#ad2445;border-color:#ad2445}
.insight-detail .insight-like-button[aria-pressed="true"] svg{fill:currentColor}
.insight-detail .insight-like-button:is(:hover,:focus-visible){border-color:currentColor}
.insight-detail .insight-like-button:focus-visible{outline:2px solid currentColor;outline-offset:3px}
.insight-detail .insight-like-button:disabled{cursor:wait;opacity:.65}
.insight-detail .insight-like-count,.insight-detail .insight-like-status{font-size:.9rem;color:inherit;margin:0}
.insight-detail .insight-like-status{flex-basis:100%}
.insight-detail .insight-like-status:empty{display:none}
</style>
<article class="insight-detail">
  <header class="insight-title-header">
    <h1><?= e($insight['title']) ?></h1>
  </header>
  <div class="insight-svg-banner">
    <img src="<?= e($insightCover ?? $insightImage ?? url('/insight-image/' . rawurlencode($insight['slug']))) ?>" alt="<?= e($insight['title']) ?> — article cover" width="1200" height="630" decoding="async">
  </div>

  <div class="insight-detail-layout">
    <div class="insight-detail-content">

    <?php if ($likeState !== null): ?>
      <form class="insight-reaction" data-insight-like-form method="post" action="<?= e(url('/insights/' . rawurlencode($insight['slug']) . '/like')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="liked" value="<?= $likeState['liked'] ? '0' : '1' ?>">
        <button class="insight-like-button" type="submit" aria-label="Like this insight" aria-pressed="<?= $likeState['liked'] ? 'true' : 'false' ?>" aria-describedby="insight-like-count"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg><span>Like</span></button>
        <span class="insight-like-count" id="insight-like-count" data-like-count="<?= (int) $likeState['count'] ?>"><?= (int) $likeState['count'] ?> <?= $likeState['count'] === 1 ? 'like' : 'likes' ?></span>
        <p class="insight-like-status" data-like-status role="status" aria-live="polite"></p>
      </form>
    <?php else: ?>
      <p class="insight-like-status">Likes temporarily unavailable.</p>
    <?php endif; ?>

    <section class="insight-share" aria-label="Share this insight" data-share-url="<?= e($shareUrl) ?>">
      <span class="insight-share-label">Share this insight</span>
      <div class="insight-share-actions">
        <a class="insight-share-action" data-platform="x" href="<?= e($xShare) ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on X" title="Share on X"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-5-7.4L5.4 22H2.2l7.3-8.4L1 2h6.5l4.6 6.8L18.9 2ZM17.8 20h1.7L6.5 4H4.7l13.1 16Z"/></svg></a>
        <a class="insight-share-action" data-platform="instagram" href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" data-share-instagram aria-label="Copy article link and open Instagram" title="Share on Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
        <a class="insight-share-action" data-platform="linkedin" href="<?= e($linkedinShare) ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn" title="Share on LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 3a2 2 0 1 0 0 4 2 2 0 0 0 0-4ZM2.5 9h3V21h-3ZM9 9h3v1.7c.8-1.3 2-2 3.7-2 3.6 0 4.8 2.3 4.8 5.4V21h-3v-6.2c0-2-.6-3.1-2.3-3.1-1.9 0-3.2 1.3-3.2 3.5V21H9Z"/></svg></a>
        <a class="insight-share-action" data-platform="email" href="<?= e($emailShare) ?>" aria-label="Share by email" title="Share by email"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></svg></a>
      </div>
      <p class="insight-share-status" role="status" aria-live="polite"></p>
    </section>

      <?php $contextual = \App\Services\InsightsRepository::contextualLinks($insight); $usedServices = []; ?>
      <?php foreach ($insight['paragraphs'] as $paragraph): ?>
        <p><?= \App\Services\InsightsRepository::linkedParagraph($paragraph, $contextual, $usedServices) ?></p>
      <?php endforeach; ?>
      <?php $serviceLinks = array_slice(array_diff_key(\App\Services\InsightsRepository::serviceLinks($insight), $usedServices), 0, max(0, 3 - count($usedServices)), true); ?>
      <?php if ($serviceLinks): ?>
        <p>Explore relevant services: <?php $separator = ''; foreach ($serviceLinks as $path => $label): ?><?= e($separator) ?><a class="text-decoration-underline" data-pml-service="<?= e(\App\Services\InsightsRepository::serviceCategory($path)) ?>" href="<?= e(url($path)) ?>"><?= e($label) ?></a><?php $separator = ' · '; endforeach; ?>.</p>
      <?php endif; ?>
      <?php $relatedInsights = \App\Services\InsightsRepository::related($insight); ?>
      <?php if ($relatedInsights): ?>
        <section aria-label="Related insights" class="mb-4">
          <h2 class="h5">Related insights</h2>
          <ul><?php foreach ($relatedInsights as $related): ?><li><a class="text-decoration-underline" href="<?= e(url('/insights/' . rawurlencode($related['slug']))) ?>"><?= e($related['title']) ?></a></li><?php endforeach; ?></ul>
        </section>
      <?php endif; ?>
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
  share.querySelector('[data-share-instagram]').addEventListener('click', () => copy(true));
})();
</script>

<script defer src="<?= e(asset('insight-likes.js')) ?>?v=20261218"></script>
