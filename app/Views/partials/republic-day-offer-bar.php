<?php // Shared, date- and plan-gated public campaign announcement. No tracking or cookies. ?>
<aside class="pml-republic-bar" data-pml-republic-bar aria-label="Republic Day offer">
  <div class="pml-republic-bar-inner">
    <p class="pml-republic-copy"><strong>Republic Day Offer</strong><span>15-day free hosting trial · ₹500/year if you continue</span></p>
    <a class="pml-republic-link" href="<?= e($republicBarHref ?? url('/republic-day-offer')) ?>">Claim offer <span aria-hidden="true">→</span></a>
    <button class="pml-republic-close" type="button" data-pml-republic-close aria-label="Dismiss Republic Day offer" hidden>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
    </button>
  </div>
</aside>
<script>
(function () {
  var bar = document.querySelector('[data-pml-republic-bar]');
  if (!bar) return;
  var close = bar.querySelector('[data-pml-republic-close]');
  var key = 'pml-republic-day-2027-dismissed';
  try {
    if (sessionStorage.getItem(key) === '1') { bar.hidden = true; return; }
  } catch (_) { /* Storage may be blocked; dismissal still works on this page. */ }
  close.hidden = false;
  close.addEventListener('click', function () {
    bar.hidden = true;
    try { sessionStorage.setItem(key, '1'); } catch (_) {}
    var next = document.querySelector('.site-navbar a, .rd-header a') || document.getElementById('main-content');
    if (next) next.focus({preventScroll: true});
  });
})();
</script>
