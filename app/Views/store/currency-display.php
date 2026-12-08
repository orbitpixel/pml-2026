<?php
// Display only: never use these estimates for checkout or invoices.
?>
<script>
(() => {
  const prices = document.querySelectorAll('[data-inr-price]');
  if (!prices.length) return;
  const timeout = (url) => fetch(url, {credentials: 'omit', signal: AbortSignal.timeout(5000)}).then(response => {
    if (!response.ok) throw new Error('Currency lookup unavailable');
    return response.json();
  });
  // Cloudflare country header is preferred when available; otherwise retain INR.
  const country = <?= json_encode(preg_match('/^[A-Z]{2}$/D', (string) ($_SERVER['HTTP_CF_IPCOUNTRY'] ?? '')) ? $_SERVER['HTTP_CF_IPCOUNTRY'] : '', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  if (!country || ['IN', 'XX', 'T1'].includes(country)) return;
  timeout('https://api.frankfurter.dev/v1/latest?base=INR&symbols=USD').then(data => {
    const rate = Number(data.rates?.USD);
    if (!Number.isFinite(rate) || rate <= 0) return;
    const formatter = new Intl.NumberFormat('en-US', {style: 'currency', currency: 'USD'});
    prices.forEach(price => {
      const amount = Number(price.dataset.inrPrice);
      if (!Number.isFinite(amount) || amount < 0) return;
      price.textContent = '≈ ' + formatter.format(amount * rate);
      const note = document.createElement('small');
      note.className = 'd-block';
      note.textContent = 'USD estimate; checkout billed in INR.';
      price.parentElement.appendChild(note);
    });
  }).catch(() => {});
})();
</script>
