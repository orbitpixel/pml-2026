<?php /** @var array $inv @var ?string $placeName @var string $sgstLabel @var ?string $logo @var ?string $bizStateName */
$hasTax = $inv['gst_type'] !== 'none';
$m = static fn($v) => 'Rs. ' . number_format((float) $v, 2);
$coupon = $coupon ?? null;
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Invoice <?= e($inv['invoice_no']) ?></title>
<style>
  body { font-family: "DejaVu Sans", Arial, sans-serif; font-size: 12px; color: #222; margin: 0; padding: 24px; }
  h1 { font-size: 22px; margin: 0 0 4px; } .muted { color: #666; }
  table { width: 100%; border-collapse: collapse; } td, th { padding: 7px 8px; vertical-align: top; }
  .items th { background: #f1f3f5; text-align: left; border-bottom: 1px solid #ccc; }
  .items td { border-bottom: 1px solid #e5e5e5; } .r { text-align: right; }
  .totals td { padding: 4px 8px; } .grand td { border-top: 2px solid #222; font-weight: bold; font-size: 14px; }
  .box { border: 1px solid #ddd; padding: 10px; } .small { font-size: 10px; }
</style></head><body>
<?php $customerDetails = $customerDetails ?? []; ?>
<table><tr>
  <td style="width:60%">
    <?php if ($logo): ?><img src="<?= $logo ?>" style="max-height:60px;margin-bottom:6px"><br><?php endif; ?>
    <strong style="font-size:16px"><?= e($inv['business_name']) ?></strong><br>
    <?= nl2br(e($inv['business_address'])) ?><br>
    <?php if ($inv['business_gst_no']): ?>GSTIN: <strong><?= e($inv['business_gst_no']) ?></strong><br><?php endif; ?>
    <?php if ($bizStateName): ?>State: <?= e($bizStateName) ?><br><?php endif; ?>
  </td>
  <td class="r" style="width:40%">
    <h1><?= $hasTax ? 'TAX INVOICE' : 'INVOICE' ?></h1>
    No: <strong><?= e($inv['invoice_no']) ?></strong><br>
    Date: <?= e(fdate($inv['issued_at'])) ?><br>
    <?php if ($inv['payment_ref']): ?>Payment ref: <?= e($inv['payment_ref']) ?><br><?php endif; ?>
  </td>
</tr></table>
<br>
<table><tr>
  <td class="box" style="width:50%"><strong>Billed to</strong><br>
    <?= e($inv['customer_name']) ?><br><?= e($inv['customer_address']) ?><br>
    <?php if (!empty($customerDetails['domain_name'])): ?>Domain: <?= e($customerDetails['domain_name']) ?><br><?php endif; ?>
    <?php if (!empty($customerDetails['phone'])): ?>Contact: <?= e($customerDetails['phone']) ?><br><?php endif; ?>
    <?php if (!empty($customerDetails['email'])): ?>Email: <?= e($customerDetails['email']) ?><br><?php endif; ?>
    <?php if ($inv['customer_gst_no']): ?>Customer GSTIN: <strong><?= e($inv['customer_gst_no']) ?></strong><?php endif; ?>
  </td>
  <td style="width:2%"></td>
  <td class="box" style="width:48%"><strong>Place of supply</strong><br>
    <?= e($placeName ?? '—') ?><?= $inv['place_of_supply'] ? ' (' . e($inv['place_of_supply']) . ')' : '' ?><br>
    <?php if ($inv['sac_code']): ?>SAC: <?= e($inv['sac_code']) ?><?php endif; ?>
  </td>
</tr></table>
<br>
<table class="items">
  <tr><th>Description</th><th>SAC</th><th class="r">Amount</th></tr>
  <tr><td><?= e($inv['plan_name'] ?? 'Subscription') ?></td><td><?= e($inv['sac_code']) ?></td><td class="r"><?= $m($inv['subtotal']) ?></td></tr>
</table>
<table class="totals" style="width:55%;margin-left:45%;margin-top:8px">
  <?php if ($coupon): ?>
    <tr><td>Plan price</td><td class="r"><?= $m($originalPrice) ?></td></tr>
    <tr><td>Coupon (<?= e($coupon['code']) ?>)</td><td class="r">-<?= $m($coupon['discount_amount']) ?></td></tr>
  <?php endif; ?>
  <tr><td>Subtotal</td><td class="r"><?= $m($inv['subtotal']) ?></td></tr>
  <?php if ($inv['gst_type'] === 'cgst_sgst'): ?>
    <tr><td>CGST @ <?= e(rtrim(rtrim($inv['cgst_rate'], '0'), '.')) ?>%</td><td class="r"><?= $m($inv['cgst_amount']) ?></td></tr>
    <tr><td><?= e($sgstLabel) ?> @ <?= e(rtrim(rtrim($inv['sgst_rate'], '0'), '.')) ?>%</td><td class="r"><?= $m($inv['sgst_amount']) ?></td></tr>
  <?php elseif ($inv['gst_type'] === 'igst'): ?>
    <tr><td>IGST @ <?= e(rtrim(rtrim($inv['igst_rate'], '0'), '.')) ?>%</td><td class="r"><?= $m($inv['igst_amount']) ?></td></tr>
  <?php endif; ?>
  <?php if ($hasTax): ?><tr><td>Total tax</td><td class="r"><?= $m($inv['tax_amount']) ?></td></tr><?php endif; ?>
  <tr class="grand"><td>Grand total</td><td class="r"><?= $m($inv['total']) ?></td></tr>
</table>
<p class="small muted" style="margin-top:30px">This is a computer-generated invoice and does not require a signature. All amounts are in Indian Rupees (INR).</p>
</body></html>
