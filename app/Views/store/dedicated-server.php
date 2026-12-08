<style>
.ds-page .ds-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
.ds-page .ds-tile{border:1px solid var(--bs-border-color,#ddd);border-radius:16px;padding:1.5rem;min-width:0}
.ds-page .ds-number{display:block;font-weight:800;opacity:.65;margin-bottom:1rem}
.ds-page .ds-tile h3{font-size:1.1rem;font-weight:700}
.ds-page .ds-tile p{margin:0;line-height:1.6}
.ds-page .ds-filters{display:flex;flex-wrap:wrap;gap:.5rem;margin:1rem 0}
.ds-page .ds-plan{display:grid;grid-template-columns:1.3fr repeat(4,1fr) 1.2fr;gap:1rem;align-items:center;padding:1rem;border-bottom:1px solid var(--bs-border-color,#ddd)}
.ds-page .ds-plan[hidden]{display:none}
.ds-page .ds-plan small{display:block;opacity:.75}
.ds-page .ds-dialog{width:min(680px,calc(100% - 2rem));max-height:90vh;overflow:auto;border:1px solid var(--bs-border-color,#ddd);border-radius:16px;padding:1.5rem;background:var(--bs-body-bg,#fff);color:var(--bs-body-color,#222)}
.ds-page .ds-dialog::backdrop{background:rgba(0,0,0,.65)}
.ds-page .ds-fields{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.ds-page .ds-faq{padding:1rem 0;border-bottom:1px solid var(--bs-border-color,#ddd)}
.ds-page .ds-faq summary{cursor:pointer;font-weight:700}
@media(max-width:991px){.ds-page .ds-plan{grid-template-columns:repeat(3,minmax(0,1fr))}.ds-page .ds-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:575px){.ds-page .ds-grid,.ds-page .ds-fields{grid-template-columns:1fr}.ds-page .ds-plan{grid-template-columns:repeat(2,minmax(0,1fr))}}
</style>
<article class="web-hosting-page ds-page">
<header class="web-hosting-hero">
<p class="site-eyebrow"><span></span> PAPER MUG LAB / DEDICATED INFRASTRUCTURE</p>
<h1>Dedicated power. Unlimited ambition.</h1>
<p>Explore dedicated server configurations for your applications, websites and demanding workloads. Get a tailored quote based on your hardware, location and management requirements.</p>
<a class="btn btn-primary" href="#dedicated-plans">Explore plans</a>
<button type="button" class="btn btn-outline-secondary" data-ds-plan="custom">Request a quote</button>
</header>
<section class="marketing-plans"><div class="marketing-section-heading"><h2>Configure your infrastructure</h2></div><div class="ds-grid"><article class="ds-tile"><span class="ds-number">01</span><h3>Processor options</h3><p>Explore AMD EPYC, Intel Xeon and AMD Ryzen configurations.</p></article><article class="ds-tile"><span class="ds-number">02</span><h3>Memory</h3><p>Discuss RAM capacity for your workload.</p></article><article class="ds-tile"><span class="ds-number">03</span><h3>Storage</h3><p>Request NVMe, SSD or HDD configurations.</p></article><article class="ds-tile"><span class="ds-number">04</span><h3>Network</h3><p>Discuss transfer and port speed requirements.</p></article><article class="ds-tile"><span class="ds-number">05</span><h3>Access</h3><p>Specify root access and remote management needs.</p></article><article class="ds-tile"><span class="ds-number">06</span><h3>Management</h3><p>Request managed or self-managed options.</p></article></div></section>
<section class="marketing-plans"><div class="marketing-section-heading"><h2>Configure. Deploy. Scale.</h2></div><div class="ds-grid"><article class="ds-tile"><span class="ds-number">01</span><h3>01 / Configure</h3><p>Select a processor and hardware configuration.</p></article><article class="ds-tile"><span class="ds-number">02</span><h3>02 / Choose management</h3><p>Tell us how you want to manage your infrastructure.</p></article><article class="ds-tile"><span class="ds-number">03</span><h3>03 / Get your quote</h3><p>We confirm availability, pricing and deployment timelines.</p></article></div></section>
<section class="marketing-plans" id="dedicated-plans">
<div class="marketing-section-heading"><h2>Find your dedicated server.</h2><p>Example configurations for quotation. All specifications, availability and pricing are subject to confirmation.</p></div>
<div class="ds-filters" role="group" aria-label="Processor filter">
<?php foreach (['AMD EPYC','Intel Xeon','AMD Ryzen'] as $category): ?>
<button type="button" class="btn btn-outline-secondary" data-ds-filter="<?= e($category) ?>" aria-pressed="<?= $category === 'AMD EPYC' ? 'true' : 'false' ?>"><?= e($category) ?></button>
<?php endforeach; ?>
</div>
<div class="ds-tile">
<?php foreach ($dedicatedPlans as $key => $plan): if ($key === 'custom') continue; ?>
<div class="ds-plan" data-ds-category="<?= e($plan[0]) ?>" <?= $plan[0] !== 'AMD EPYC' ? 'hidden' : '' ?>>
<strong><?= e($plan[1]) ?></strong>
<?php foreach (['Cores','RAM','Storage','Transfer'] as $i => $label): ?><div><small><?= e($label) ?></small><?= e($plan[$i+2]) ?></div><?php endforeach; ?>
<div><small>Request a quote</small><button type="button" class="btn btn-primary" data-ds-plan="<?= e($key) ?>">Buy Now</button></div>
</div>
<?php endforeach; ?>
</div>
<p class="mt-3">Buy Now opens an enquiry; no payment is collected.</p>
<button type="button" class="btn btn-outline-secondary" data-ds-plan="custom">Request a custom configuration</button>
</section>
<section class="marketing-plans"><div class="marketing-section-heading"><h2>Build for demanding workloads</h2></div><div class="ds-grid"><article class="ds-tile"><span class="ds-number">01</span><h3>High-traffic websites</h3><p>Dedicated resources for busy websites and commerce.</p></article><article class="ds-tile"><span class="ds-number">02</span><h3>Resellers and MSPs</h3><p>Infrastructure for your own hosting services.</p></article><article class="ds-tile"><span class="ds-number">03</span><h3>Isolated workloads</h3><p>Discuss single-tenant requirements and compliance needs.</p></article><article class="ds-tile"><span class="ds-number">04</span><h3>Data and analytics</h3><p>Configure resources for databases and processing.</p></article></div></section>
<section class="marketing-plans"><div class="marketing-section-heading"><h2>Global location preferences</h2></div><div class="ds-grid"><article class="ds-tile"><span class="ds-number">01</span><h3>India</h3><p>Request an India-based server.</p></article><article class="ds-tile"><span class="ds-number">02</span><h3>USA</h3><p>Request a US-based server.</p></article><article class="ds-tile"><span class="ds-number">03</span><h3>Europe</h3><p>Request a Europe-based server.</p></article></div></section>
<section class="marketing-plans"><div class="marketing-section-heading"><h2>Optional services to discuss</h2></div><div class="ds-grid"><article class="ds-tile"><span class="ds-number">01</span><h3>IP and networking</h3><p>Discuss IP allocation and peering requirements.</p></article><article class="ds-tile"><span class="ds-number">02</span><h3>Managed services</h3><p>Request hardware, network and OS support.</p></article><article class="ds-tile"><span class="ds-number">03</span><h3>Backup and recovery</h3><p>Discuss backup options and retention.</p></article></div></section>
<section class="marketing-plans"><div class="marketing-section-heading"><h2>Frequently asked questions</h2></div>
<details class="ds-faq"><summary>What is a dedicated server?</summary><p class="mt-2">A physical server allocated to a single customer rather than shared among unrelated hosting accounts.</p></details><details class="ds-faq"><summary>What is managed versus self-managed?</summary><p class="mt-2">Managed services may include agreed infrastructure or operating system support. Self-managed customers administer their own software. Scope is confirmed in your quote.</p></details><details class="ds-faq"><summary>Which operating systems and control panels are available?</summary><p class="mt-2">Tell us your preferred OS and panel; compatibility and licensing will be confirmed.</p></details><details class="ds-faq"><summary>How long does activation take?</summary><p class="mt-2">Deployment timelines depend on configuration and availability and will be confirmed before ordering.</p></details><details class="ds-faq"><summary>Can I upgrade or request RAID?</summary><p class="mt-2">Discuss upgrade paths and RAID requirements with our team before ordering.</p></details><details class="ds-faq"><summary>Can I request BGP or custom networking?</summary><p class="mt-2">Include networking requirements in your enquiry so we can confirm feasibility.</p></details>
</section>
<dialog class="ds-dialog" id="ds-enquiry" aria-labelledby="ds-title">
<div class="d-flex justify-content-between align-items-start"><h2 id="ds-title">Request your dedicated server</h2><button type="button" class="btn-close" aria-label="Close" data-ds-close></button></div>
<form method="post" action="<?= e(url('/dedicated-server')) ?>">
<?= csrf_field() ?>
<input type="hidden" name="plan" id="ds-selected">
<div class="ds-tile mb-3" id="ds-summary" aria-live="polite"></div>
<div class="ds-fields">
<label>Full name *<input class="form-control" name="name" required maxlength="100" autocomplete="name"></label>
<label>Email *<input class="form-control" type="email" name="email" required maxlength="254" autocomplete="email"></label>
<label>Phone *<input class="form-control" type="tel" name="phone" required maxlength="25" autocomplete="tel"></label>
<label>Company<input class="form-control" name="company" maxlength="150" autocomplete="organization"></label>
<label>Preferred location<select class="form-select" name="location" required><option value="">Select location</option><option>India</option><option>USA</option><option>Europe</option></select></label>
<label>Management<select class="form-select" name="management"><option>Not sure</option><option>Self-managed</option><option>Managed</option></select></label>
</div>
<label class="d-block mt-3">Additional requirements<textarea class="form-control" name="details" maxlength="5000" rows="4"></textarea></label>
<div hidden aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
<?php require BASE_PATH . '/app/Views/partials/recaptcha.php'; ?>
<p class="small mt-3">Your contact and configuration details will be stored and used to respond to this enquiry.</p>
<button type="submit" class="btn btn-primary">Submit enquiry</button>
</form>
</dialog>
</article>
<script>
(() => {
const root=document.querySelector('.ds-page'), dialog=document.getElementById('ds-enquiry');
const plans=<?= json_encode($dedicatedPlans, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
let trigger;
root.querySelectorAll('[data-ds-filter]').forEach(button=>button.addEventListener('click',()=>{
root.querySelectorAll('[data-ds-filter]').forEach(b=>b.setAttribute('aria-pressed',String(b===button)));
root.querySelectorAll('[data-ds-category]').forEach(row=>row.hidden=row.dataset.dsCategory!==button.dataset.dsFilter);
}));
root.querySelectorAll('[data-ds-plan]').forEach(button=>button.addEventListener('click',()=>{
const key=button.dataset.dsPlan,p=plans[key];if(!p)return;
trigger=button;document.getElementById('ds-selected').value=key;
document.getElementById('ds-summary').textContent=p.slice(1).join(' · ')+' · Request a quote';
dialog.showModal();
}));
dialog.querySelector('[data-ds-close]').addEventListener('click',()=>dialog.close());
dialog.addEventListener('close',()=>trigger?.focus());
})();
</script>
