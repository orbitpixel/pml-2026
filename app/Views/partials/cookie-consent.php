<?php
$leadEvent = $_SESSION['pml_lead_event'] ?? '';
unset($_SESSION['pml_lead_event']);
if (!in_array($leadEvent, ['cloud','dedicated_server','partner','project'], true)) $leadEvent = '';
?>
<section class="cookie-consent" data-cookie-consent role="region" aria-label="Cookie consent" aria-live="polite" aria-labelledby="cookie-consent-title" aria-describedby="cookie-consent-description" hidden>
  <div class="cookie-consent-copy">
    <h2 id="cookie-consent-title">Your cookie choice</h2>
    <p id="cookie-consent-description">Essential cookies keep the website secure and working. With your permission, optional Google Analytics, Google Tag Manager and Microsoft Clarity help us understand public-page visits and interactions, including heatmaps and session recordings. On the Spark and Republic Day campaign forms, optional Google Analytics measures visits, the start of an application and successful submission; no form contents or session recordings. <a href="<?= e(url('/cookie-policy')) ?>">Read our Cookie Policy</a>. Your choice lasts up to 24 hours in this tab. Cancel keeps optional analytics off.</p>
  </div>
  <div class="cookie-consent-actions">
    <button class="cookie-consent-accept" type="button" data-cookie-accept>Accept all</button>
    <button class="cookie-consent-reject" type="button" data-cookie-reject>Cancel</button>
  </div>
</section>
<script defer src="<?= e(asset('cookie-consent.js')) ?>?v=20270101-republic-day" data-trial-funnel="<?= !empty($isSparkTrial) ? '1' : '0' ?>" data-trial-offer="<?= !empty($isSparkTrial) && !empty($available) ? '1' : '0' ?>" data-trial-saved="<?= !empty($isSparkTrial) && !empty($trialSaved) ? '1' : '0' ?>" data-lead="<?= e($leadEvent) ?>" data-ga-id="<?= e($analyticsId ?? '') ?>" data-gtm-id="<?= e($gtmId ?? '') ?>" data-clarity-id="<?= e($clarityId ?? '') ?>"></script>

