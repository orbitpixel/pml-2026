<?php $tools = \App\Services\FreeTools::PAGES; ?>
<article class="web-hosting-page">
  <header class="marketing-hero pml-minimal-hero"><div class="marketing-hero-box"><div class="marketing-hero-copy">
    <h1><?= e($toolSlug ? $tools[$toolSlug][0] : 'Free website and developer tools') ?></h1>
    <p><?= e($toolSlug ? $tools[$toolSlug][1] : 'Practical utilities for website owners, hosting customers and developers.') ?></p>
  </div></div></header>
  <?php if ($toolSlug): ?>
  <section class="marketing-plans mt-4" aria-labelledby="tool-heading">
    <h2 id="tool-heading">Use the tool</h2>
    <form id="pml-tool" data-tool="<?= e($toolSlug) ?>" action="<?= e(url('/tools/ssl-checker')) ?>" method="post">
      <?php if ($toolSlug === 'ssl-checker'): ?><?= csrf_field() ?><?php endif; ?>
      <?php if (in_array($toolSlug, ['dns-lookup','ssl-checker'], true)): ?>
        <label for="tool-input" class="form-label">Public domain name</label>
        <input id="tool-input" name="domain" class="form-control" required maxlength="253" placeholder="example.com">
        <?php if ($toolSlug === 'dns-lookup'): ?>
          <label for="record-type" class="form-label mt-3">Record type</label>
          <select id="record-type" class="form-select"><?php foreach (['A','AAAA','MX','TXT','CNAME','NS'] as $type): ?><option><?= e($type) ?></option><?php endforeach; ?></select>
          <p class="mt-2">Your domain query is sent to Google's public DNS resolver.</p>
        <?php endif; ?>
      <?php else: ?>
        <label for="tool-input" class="form-label"><?= $toolSlug === 'json-formatter' ? 'JSON input' : 'HTML source' ?></label>
        <textarea id="tool-input" class="form-control" rows="10" maxlength="500000" required></textarea>
        <p class="mt-2">Input is processed locally in your browser.</p>
      <?php endif; ?>
      <button class="btn btn-primary mt-3" type="submit">Run tool</button>
    </form>
    <p id="tool-status" role="status" class="mt-3"></p>
    <pre id="tool-result" class="border rounded p-3" style="white-space:pre-wrap;overflow-wrap:anywhere" hidden></pre>
    <noscript>Enable JavaScript to use this tool.</noscript>
  </section>
  <section class="mt-4"><h2>What does this tool check?</h2>
    <p><?= e(match($toolSlug) {
      'dns-lookup' => 'DNS records map domain names to servers and mail providers. Cached public answers may differ from authoritative records during propagation.',
      'ssl-checker' => 'Checks a trusted TLS connection on port 443 and reports certificate dates and issuer. IPv4 only; a failed check does not establish the cause.',
      'meta-tag-checker' => 'Checks the supplied HTML source, not a live URL or JavaScript-rendered page. Search engines may rewrite titles and descriptions.',
      default => 'Validates JSON syntax and formats it for readability. JavaScript number precision limitations apply.',
    }) ?></p>
  </section>
  <?php endif; ?>
  <section class="mt-4"><h2><?= $toolSlug ? 'More free tools' : 'Explore our free tools' ?></h2>
    <div class="row g-3"><?php foreach ($tools as $slug => [$name,$description]): if ($slug === $toolSlug) continue; ?>
      <div class="col-md-6"><div class="border rounded p-4 h-100"><h3 class="h5"><a href="<?= e(url('/tools/' . $slug)) ?>"><?= e($name) ?></a></h3><p><?= e($description) ?></p></div></div>
    <?php endforeach; ?></div>
    <?php if ($toolSlug): ?><p class="mt-3"><a href="<?= e(url('/tools')) ?>">All free tools</a></p><?php endif; ?>
  </section>
  <section class="mt-4"><h2>Need hosting or technical support?</h2><p>Explore <a href="<?= e(url('/web-hosting')) ?>">web hosting plans</a> or <a href="<?= e(url('/website-maintenance-support')) ?>">website maintenance and support</a>.</p></section>
</article>
<?php if ($toolSlug): ?><script defer src="<?= e(asset('free-tools.js')) ?>?v=1"></script><?php endif; ?>
