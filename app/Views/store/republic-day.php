<article class="rd-page" data-rd-phase="<?= e($phase) ?>" data-rd-start="<?= e($start) ?>" data-rd-end="<?= e($end) ?>">
<section class="rd-hero">
  <div class="rd-wrap rd-hero-grid">
    <div class="rd-hero-copy">
      <p class="rd-kicker"><span class="rd-tricolor" aria-hidden="true"></span> 26 JAN · REPUBLIC DAY 2027</p>
      <h1>Launch your dreams.<br><em>This Republic Day.</em></h1>
      <p class="rd-intro">Freedom to build, create and grow online. Start your digital journey with Paper Mug Lab.</p>
      <a class="rd-button" href="#claim"><?= $available ? 'Claim Republic Day offer' : 'Explore the offer' ?></a>
      <p class="rd-small">Campaign: 6–29 January 2027 (IST). Eligible applicants in India.</p>
      <?php if ($phase !== 'ended'): ?><div class="rd-countdown" aria-label="<?= $phase === 'upcoming' ? 'Campaign opens 6 January' : 'Offer ends 29 January' ?>"><span><?= $phase === 'upcoming' ? 'Campaign opens in' : 'Offer ends in' ?></span><div data-rd-countdown aria-hidden="true"></div><noscript><p>Campaign runs from 6 to 29 January.</p></noscript></div><?php endif; ?>
    </div>
    <div class="rd-card-stage" data-rd-stage>
      <div class="rd-orbit" aria-hidden="true"></div>
      <div class="rd-glass" data-rd-glass>
        <div class="rd-card-top"><div class="rd-server" aria-hidden="true"><i></i><i></i><i></i></div><span>SPARK<br>WEB HOSTING</span></div>
        <?php if ($offer && $phase !== 'ended'): ?><div class="rd-price"><strong>₹500</strong><span>/ year</span></div><span class="rd-pill">15-day free trial</span><p>No payment upfront. <?= e($taxNote) ?></p>
        <?php else: ?><div class="rd-price"><strong>Explore Spark</strong></div><p><?= $phase === 'ended' ? 'The campaign has ended.' : 'Annual offer currently unavailable.' ?></p><?php endif; ?>
        <div class="rd-glass-foot"><span>HOST. BUILD. SCALE.</span><span aria-hidden="true">✦</span></div>
      </div>
    </div>
  </div>
</section>
<div class="rd-dawn" data-rd-dawn>
<section class="rd-wrap rd-trust" aria-label="Hosting essentials">
  <?php foreach ([['5 GB','Storage','Space for your first website'],['SSL','Free certificate','Secure your visitors’ connection'],['24/7','Support','Hosting help when you need it']] as [$value,$label,$copy]): ?>
  <div class="rd-feature"><strong><?= e($value) ?></strong><div><h2><?= e($label) ?></h2><p><?= e($copy) ?></p></div></div>
  <?php endforeach; ?>
</section>
<section id="claim" class="rd-wrap rd-section rd-claim">
  <div class="rd-claim-copy">
    <p class="rd-kicker rd-dark-kicker">MAKE YOUR FIRST MOVE</p>
    <h2>Big ideas.<br>Small beginnings.</h2>
    <p>Whether you are building a portfolio, launching a business or bringing your creative work online, start with hosting that fits your needs.</p>
    <ul class="rd-checks"><li>15 days from approved activation</li><li>No upfront payment or automatic billing</li><li>One trial per verified adult or business</li><li>Hosting only; domain and website creation are separate</li></ul>
    <p class="rd-note">Trial subject to manual eligibility review, available capacity, resource limits and acceptable use. If you do not continue, export your content before expiry.</p>
  </div>
  <div class="rd-form-card">
    <h2>Claim your offer</h2>
    <p>Tell us a little about your website or business.</p>
    <?php foreach (flashes() as $f): ?><p class="rd-alert" role="alert"><?= e($f['message']) ?></p><?php endforeach; ?>
    <?php if ($trialSaved): ?><div class="rd-success" role="status" tabindex="0"><strong>Request received!</strong><p>Our team will review your enquiry. No payment has been taken and hosting has not been activated.</p></div>
    <?php elseif (!$available): ?>
      <p class="rd-alert" role="status"><?= $phase === 'upcoming' ? 'Applications open on 6 January 2027.' : ($phase === 'ended' ? 'The campaign is now closed.' : 'The annual Spark offer is currently unavailable.') ?></p>
      <a href="<?= e(url('/web-hosting')) ?>" class="rd-button">View current hosting plans</a>
    <?php else: ?>
    <form method="post" action="<?= e(url($action)) ?>" data-pml-trial-form>
      <?= csrf_field() ?>
      <?php if ($err = errors('form')): ?><p class="rd-alert" role="alert"><?= e($err) ?></p><?php endif; ?>
      <div class="rd-honey" aria-hidden="true"><label for="rd-website">Leave blank</label><input id="rd-website" name="website" tabindex="-1" autocomplete="off"></div>
      <?php foreach ([['name','Full name','text',100,'name',true],['email','Email address','email',150,'email',true],['phone','Mobile / WhatsApp','tel',24,'tel',true],['company','Business / brand','text',150,'organization',false]] as [$field,$label,$type,$max,$autocomplete,$required]): ?>
      <div class="rd-field"><label for="rd-<?= e($field) ?>"><?= e($label) ?><?= $required ? ' *' : ' (optional)' ?></label>
      <input data-pml-trial-field id="rd-<?= e($field) ?>" name="<?= e($field) ?>" type="<?= e($type) ?>" maxlength="<?= (int)$max ?>" autocomplete="<?= e($autocomplete) ?>" value="<?= e(old($field)) ?>" <?= $required ? 'required' : '' ?> <?= errors($field) ? 'aria-invalid="true" aria-describedby="rd-error-' . e($field) . '"' : '' ?>>
      <?php if ($err=errors($field)): ?><small class="rd-error" id="rd-error-<?= e($field) ?>"><?= e($err) ?></small><?php endif; ?></div>
      <?php endforeach; ?>
      <div class="rd-field"><label for="rd-service">Interested in *</label><select id="rd-service" name="service" required data-pml-trial-field <?= errors('service') ? 'aria-invalid="true" aria-describedby="rd-error-service"' : '' ?>>
      <?php foreach ($services as $key=>$label): ?><option value="<?= e($key) ?>" <?= old('service','hosting') === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
      </select><?php if ($err=errors('service')): ?><small class="rd-error" id="rd-error-service"><?= e($err) ?></small><?php endif; ?></div>
      <div class="rd-field"><label for="rd-details">Additional requirements (optional)</label><textarea data-pml-trial-field id="rd-details" name="details" rows="3" maxlength="1500" <?= errors('details') ? 'aria-invalid="true" aria-describedby="rd-error-details"' : '' ?>><?= e(old('details')) ?></textarea><?php if ($err=errors('details')): ?><small class="rd-error" id="rd-error-details"><?= e($err) ?></small><?php endif; ?><small>Do not include identity documents, passwords or payment details.</small></div>
      <label class="rd-agreement"><input data-pml-trial-field type="checkbox" name="agreement" value="1" required <?= errors('agreement') ? 'aria-invalid="true" aria-describedby="rd-error-agreement"' : '' ?>><span>I confirm I am 18+ and agree to the <a href="<?= e(url('/terms-and-conditions')) ?>">Terms</a>, <a href="<?= e(url('/privacy-policy')) ?>">Privacy Policy</a> and trial conditions. Paper Mug Lab may contact me about this enquiry.</span></label>
      <?php if ($err=errors('agreement')): ?><small class="rd-error" id="rd-error-agreement"><?= e($err) ?></small><?php endif; ?>
      <?php require BASE_PATH . '/app/Views/partials/recaptcha.php'; ?>
      <button class="rd-button rd-submit" type="submit">Claim my Republic Day offer</button>
      <p class="rd-small rd-form-note">This is an enquiry, not registration, payment or automatic activation.</p>
    </form>
    <?php endif; ?>
  </div>
</section>
<section id="benefits" class="rd-wrap rd-section">
  <p class="rd-kicker rd-dark-kicker">BUILT FOR YOUR AMBITION</p>
  <h2>Make your ideas visible.</h2>
  <div class="rd-three">
    <div><span class="rd-symbol" aria-hidden="true">↗</span><h3>Students & freelancers</h3><p>Share your work and skills with a portfolio that you control.</p></div>
    <div><span class="rd-symbol" aria-hidden="true">✳</span><h3>Artists & creators</h3><p>Give your creative projects a permanent home beyond social media.</p></div>
    <div><span class="rd-symbol" aria-hidden="true">▦</span><h3>Small businesses</h3><p>Help customers discover your services and get in touch.</p></div>
  </div>
  <p class="rd-note">Compare included resources, email, WordPress tools and current plan limits on the <a href="<?= e(url('/web-hosting')) ?>">hosting page</a>.</p>
</section>
<section class="rd-wrap rd-section rd-process"><h2>From idea to online.</h2><ol class="rd-three"><li><h3>Apply</h3><p>Share your basic contact and project details.</p></li><li><h3>We review</h3><p>Our team confirms eligibility, requirements and capacity.</p></li><li><h3>Launch</h3><p>Try approved hosting for 15 days. Continue only if you choose.</p></li></ol></section>
<section class="rd-wrap rd-section" id="faq"><h2>Questions, answered.</h2>
  <?php foreach ([['Is the trial completely free?','There is no upfront payment for the 15-day hosting trial. It starts after approval and activation, subject to eligibility and capacity.'],['What happens after 15 days?','You may choose to continue on the active annual Spark plan if available. There is no automatic billing. Export your content before the trial ends if you do not continue.'],['Does it include a domain or website design?','No. Domain registration, website creation and custom setup are separate. Ask us for an estimate.'],['Who can apply?','Verified adults and eligible businesses in India, one trial per customer or business. Our team reviews requests and may separately check registration where applicable.'],['Can I apply for other services?','Yes. You can enquire about website development, WordPress or cloud hosting. The Spark trial and ₹500 annual price do not apply to these other services.']] as [$q,$answer]): ?>
  <details class="rd-faq"><summary><?= e($q) ?></summary><p><?= e($answer) ?></p></details><?php endforeach; ?>
</section>
</div>
<section class="rd-final"><div class="rd-wrap"><h2>Your freedom to go digital<br>starts here.</h2><a class="rd-button" href="#claim"><?= $available ? 'Claim Republic Day offer' : 'Explore the offer' ?></a></div></section>
<?php if ($available && !$trialSaved): ?><div class="rd-mobile-sticky"><a class="rd-button" href="#claim">Claim offer · ₹500/year</a></div><?php endif; ?>
</article>