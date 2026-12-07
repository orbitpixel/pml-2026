<?php /** @var string $heading @var string $body @var ?array $button @var string $business */ ?>
<!doctype html>
<html><body style="margin:0;background:#f4f6f8;font-family:Arial,Helvetica,sans-serif;color:#222">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f8;padding:24px 0"><tr><td align="center">
  <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#fff;border-radius:8px;overflow:hidden">
    <tr><td style="background:#0d6efd;color:#fff;padding:18px 24px;font-size:18px;font-weight:bold"><?= e($business) ?></td></tr>
    <tr><td style="padding:24px">
      <h2 style="margin:0 0 16px;font-size:20px"><?= $heading /* already escaped by caller */ ?></h2>
      <div style="font-size:15px;line-height:1.6"><?= $body /* trusted HTML built by NotificationService */ ?></div>
      <?php if (!empty($button)): ?>
        <p style="margin:24px 0"><a href="<?= e($button['url']) ?>" style="background:#0d6efd;color:#fff;text-decoration:none;padding:12px 22px;border-radius:6px;display:inline-block"><?= e($button['label']) ?></a></p>
      <?php endif; ?>
    </td></tr>
    <tr><td style="padding:16px 24px;background:#f8f9fa;font-size:12px;color:#666">
      Need help? <?= $supportEmail ? e($supportEmail) : '' ?> <?= $supportPhone ? ' | ' . e($supportPhone) : '' ?><br>
      For cancellations or refunds, please contact support.
    </td></tr>
  </table>
</td></tr></table>
</body></html>
