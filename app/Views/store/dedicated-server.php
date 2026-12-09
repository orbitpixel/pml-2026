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
@media(max-width:991px){.ds-page .ds-plan{grid-template-columns:repeat(3,minmax(0,1fr))}.ds-page .ds-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:575px){.ds-page .ds-grid,.ds-page .ds-fields{grid-template-columns:1fr}.ds-page .ds-plan{grid-template-columns:repeat(2,minmax(0,1fr))}}

.ds-page .ds-hero{position:relative;display:grid;grid-template-columns:1.25fr 1fr;align-items:center;gap:2rem;padding:clamp(1.5rem,5vw,4rem);border-radius:24px;background:radial-gradient(ellipse at 90% 15%,#243b48,transparent 65%),#14191f;color:#fff;overflow:hidden}
.ds-page .ds-hero h1{color:inherit;font-size:clamp(2rem,4.5vw,4rem);line-height:1.08}
.ds-page .ds-hero p{color:#d5dce4;max-width:55ch}
.ds-page .ds-hero .btn-outline-secondary{color:#fff;border-color:#aeb9c5}
.ds-page .ds-rack{display:block;width:100%;max-width:440px;margin:auto}
.ds-page .ds-section{margin-block:clamp(2rem,5vw,4rem)}
.ds-page .ds-tile{position:relative;overflow:hidden;background:var(--bs-body-bg,#fff);transition:transform .2s,box-shadow .2s}
.ds-page .ds-number{font-size:.75rem;letter-spacing:.12em}
.ds-page .ds-icon{display:grid;place-items:center;width:48px;height:48px;border-radius:13px;background:rgba(13,148,136,.12);color:#0d9488;margin-bottom:1rem}
.ds-page .ds-icon svg{width:25px;height:25px}
.ds-page .ds-grid .ds-tile:nth-child(3n+2) .ds-icon{background:rgba(99,102,241,.12);color:#6366f1}
.ds-page .ds-grid .ds-tile:nth-child(3n) .ds-icon{background:rgba(217,119,6,.12);color:#b45309}
.ds-page .ds-steps .ds-number{font-size:2rem;line-height:1;color:#0d9488;opacity:1}
.ds-page .ds-steps .ds-tile{border-top:3px solid #0d9488}
.ds-page .ds-workloads .ds-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
.ds-page .ds-locations .ds-tile{border-top:3px solid #6366f1}
.ds-page .ds-options .ds-tile{border-left:3px solid #0d9488}
.ds-page .ds-catalogue{border:1px solid var(--bs-border-color,#ddd);border-radius:20px;padding:clamp(.75rem,2vw,1.5rem)}
.ds-page .ds-filters{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.75rem;margin:1.5rem 0}
.ds-page .ds-filter{display:flex;flex-direction:column;align-items:flex-start;gap:.35rem;padding:1rem;border:1px solid var(--bs-border-color,#ddd);border-radius:14px;background:transparent;color:inherit;text-align:left;min-width:0}
.ds-page .ds-filter strong{font-size:1.1rem}
.ds-page .ds-filter small{font-size:.75rem}
.ds-page .ds-filter[aria-pressed="true"]{border-color:#0d9488;box-shadow:inset 0 -3px #0d9488;background:rgba(13,148,136,.08)}
.ds-page .ds-filter:focus-visible{outline:2px solid currentColor;outline-offset:3px}
.ds-page .ds-plan{border:1px solid var(--bs-border-color,#ddd);border-radius:12px;margin-bottom:.65rem;background:var(--bs-body-bg,#fff)}
.ds-page .ds-plan:last-child{margin-bottom:0}
.ds-page .ds-plan small{font-size:.7rem;text-transform:uppercase;letter-spacing:.04em;margin-bottom:.25rem}
.ds-page .ds-plan>*{min-width:0;overflow-wrap:anywhere}
.ds-page .ds-plan .btn{white-space:normal}
@media(hover:hover){.ds-page .ds-grid .ds-tile:hover{transform:translateY(-3px);box-shadow:0 8px 22px rgba(0,0,0,.09)}}
@media(max-width:767px){.ds-page .ds-hero{grid-template-columns:1fr}.ds-page .ds-rack{max-width:280px}.ds-page .ds-filter{padding:.65rem}.ds-page .ds-filter strong{font-size:.9rem}}
@media(max-width:575px){.ds-page .ds-workloads .ds-grid,.ds-page .ds-filters{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){.ds-page .ds-tile{transition:none}.ds-page .ds-grid .ds-tile:hover{transform:none}}
.ds-page .ds-hero{box-sizing:border-box;width:100%;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);text-align:left;margin:0 0 2rem;min-height:0}
.ds-page .ds-hero-copy{min-width:0}
.ds-page .ds-hero h1{margin:.75rem 0 1rem;max-width:15ch;overflow-wrap:break-word}
.ds-page .ds-hero-actions{display:flex;flex-wrap:wrap;gap:.75rem;margin-top:1.5rem}
.ds-page .ds-hero-actions .btn-primary{background:#fff;color:#14191f;border-color:#fff}
.ds-page .ds-rack{height:auto;min-width:0}
@media(max-width:767px){.ds-page .ds-hero{grid-template-columns:minmax(0,1fr);gap:1rem}.ds-page .ds-hero h1{max-width:none}}
.ds-page .ds-price{font-size:26px;font-weight:800;line-height:1.15;letter-spacing:-.035em}
.ds-page .ds-plan{grid-template-columns:1.15fr repeat(4,minmax(0,1fr)) minmax(155px,1.4fr)}
@media(max-width:991px){.ds-page .ds-plan{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:575px){.ds-page .ds-plan{grid-template-columns:repeat(2,minmax(0,1fr))}}
.ds-page .ds-plan{grid-template-columns:1.15fr repeat(4,minmax(0,1fr)) minmax(270px,2.2fr)}
.ds-page .ds-price-action{display:flex;align-items:center;justify-content:space-between;gap:.75rem}
.ds-page .ds-price-copy{display:flex;flex-direction:column;align-items:flex-start;min-width:0}
.ds-page .ds-price-copy .ds-price,.ds-page .ds-price-copy .ds-period,.ds-page .ds-price-action .btn{white-space:nowrap;overflow-wrap:normal}
.ds-page .ds-price-copy .ds-period{margin:0;text-transform:none;letter-spacing:normal}
.ds-page .ds-price-action .btn{flex-shrink:0}
@media(max-width:1199px){.ds-page .ds-plan{grid-template-columns:repeat(3,minmax(0,1fr))}.ds-page .ds-price-action{grid-column:1/-1}}
@media(max-width:575px){.ds-page .ds-plan{grid-template-columns:repeat(2,minmax(0,1fr))}.ds-page .ds-price-action{flex-wrap:wrap}}
.site-main:has(> .ds-page){padding-top:30px}
@media(max-width:767.98px){.site-main:has(> .ds-page){padding-top:16px}}
.web-hosting-page.ds-page{padding-top:0}
.ds-page .ds-hero{margin-top:0}
.ds-page .ds-plan-list{--ds-columns:1.15fr repeat(4,minmax(0,1fr)) minmax(270px,2.2fr);--ds-sticky-top:80px}
.ds-page .ds-plan-header,.ds-page .ds-plan{grid-template-columns:var(--ds-columns);gap:1rem;padding:1rem;box-sizing:border-box}
.ds-page .ds-plan-header{display:grid;position:sticky;top:var(--ds-sticky-top);z-index:10;align-items:center;background:#252a31;color:#fff;border:1px solid #252a31;border-radius:10px;margin-bottom:.65rem;font-size:.85rem;font-weight:700}
.ds-page .ds-plan-header>*{min-width:0}
.ds-page .ds-plan .ds-mobile-label{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap}
@media(max-width:1199px){.ds-page .ds-plan-header{display:none}.ds-page .ds-plan{grid-template-columns:repeat(3,minmax(0,1fr))}.ds-page .ds-plan .ds-mobile-label{position:static;width:auto;height:auto;margin:0 0 .25rem;overflow:visible;clip-path:none;white-space:normal}}
@media(max-width:575px){.ds-page .ds-plan{grid-template-columns:repeat(2,minmax(0,1fr))}}
</style>
<article class="web-hosting-page ds-page">
<header class="ds-hero"><div class="ds-hero-copy">
<p class="site-eyebrow"><span></span> PAPER MUG LAB / DEDICATED INFRASTRUCTURE</p>
<h1>Dedicated server hosting. Unlimited ambition.</h1>
<p>Explore dedicated server configurations for your applications, websites and demanding workloads. Get a tailored quote based on your hardware, location and management requirements.</p>
<div class="ds-hero-actions"><a class="btn btn-primary" href="#dedicated-plans">Explore plans</a>
<button type="button" class="btn btn-outline-secondary" data-ds-plan="custom">Request a quote</button></div>
</div><svg class="ds-rack" viewBox="0 0 360 300" fill="none" aria-hidden="true"><defs><linearGradient id="ds-rack-fill" x2="1" y2="1"><stop stop-color="#344453"/><stop offset="1" stop-color="#19232d"/></linearGradient></defs><rect x="35" y="15" width="290" height="270" rx="20" stroke="#526677" stroke-dasharray="4 8"/><rect x="58" y="45" width="244" height="54" rx="9" fill="url(#ds-rack-fill)" stroke="#728698"/><rect x="74" y="58" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="105" y="58" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="136" y="58" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="167" y="58" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="198" y="58" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><circle cx="273" cy="65" r="4" fill="#5eead4"/><circle cx="273" cy="79" r="3" fill="#93c5fd"/><rect x="58" y="110" width="244" height="54" rx="9" fill="url(#ds-rack-fill)" stroke="#728698"/><rect x="74" y="123" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="105" y="123" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="136" y="123" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="167" y="123" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="198" y="123" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><circle cx="273" cy="130" r="4" fill="#5eead4"/><circle cx="273" cy="144" r="3" fill="#93c5fd"/><rect x="58" y="175" width="244" height="54" rx="9" fill="url(#ds-rack-fill)" stroke="#728698"/><rect x="74" y="188" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="105" y="188" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="136" y="188" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="167" y="188" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><rect x="198" y="188" width="23" height="28" rx="3" fill="#14191f" stroke="#526677"/><circle cx="273" cy="195" r="4" fill="#5eead4"/><circle cx="273" cy="209" r="3" fill="#93c5fd"/><path d="M180 239v24m-60 0h120" stroke="#728698" stroke-width="2"/><circle cx="180" cy="263" r="5" fill="#5eead4"/></svg></header>
<section class="marketing-plans ds-section ds-infra"><div class="marketing-section-heading"><h2>Configure your infrastructure</h2></div><div class="ds-grid"><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M9 9h6v6H9zM9 2v3m6-3v3M9 19v3m6-3v3M2 9h3m-3 6h3m14-6h3m-3 6h3"/></svg></span><span class="ds-number">01</span><h3>Processor options</h3><p>Explore AMD EPYC, Intel Xeon and AMD Ryzen configurations.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 10h12M6 14h12"/></svg></span><span class="ds-number">02</span><h3>Memory</h3><p>Discuss RAM capacity for your workload.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M3 14h18m-5 3h2"/></svg></span><span class="ds-number">03</span><h3>Storage</h3><p>Request NVMe, SSD or HDD configurations.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c-6 6-6 12 0 18 6-6 6-12 0-18"/></svg></span><span class="ds-number">04</span><h3>Network</h3><p>Discuss transfer and port speed requirements.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m7 9 4 3-4 3m7 0h3"/></svg></span><span class="ds-number">05</span><h3>Access</h3><p>Specify root access and remote management needs.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/><circle cx="8" cy="6" r="2" fill="currentColor"/><circle cx="16" cy="12" r="2" fill="currentColor"/></svg></span><span class="ds-number">06</span><h3>Management</h3><p>Request managed or self-managed options.</p></article></div></section>
<section class="marketing-plans ds-section ds-steps"><div class="marketing-section-heading"><h2>Configure. Deploy. Scale.</h2></div><div class="ds-grid"><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M9 9h6v6H9zM9 2v3m6-3v3M9 19v3m6-3v3M2 9h3m-3 6h3m14-6h3m-3 6h3"/></svg></span><span class="ds-number">01</span><h3>01 / Configure</h3><p>Select a processor and hardware configuration.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 10h12M6 14h12"/></svg></span><span class="ds-number">02</span><h3>02 / Choose management</h3><p>Tell us how you want to manage your infrastructure.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M3 14h18m-5 3h2"/></svg></span><span class="ds-number">03</span><h3>03 / Get your quote</h3><p>We confirm availability, pricing and deployment timelines.</p></article></div></section>
<section class="marketing-plans ds-section ds-catalogue" id="dedicated-plans">
<div class="marketing-section-heading"><h2>Find your dedicated server.</h2><p>Example configurations for quotation. All specifications, availability and pricing are subject to confirmation.</p></div>
<div class="ds-filters" role="group" aria-label="Processor filter">
<?php foreach (['AMD EPYC','Intel Xeon','AMD Ryzen'] as $category): ?>
<button type="button" class="ds-filter" data-ds-filter="<?= e($category) ?>" aria-pressed="<?= $category === 'AMD EPYC' ? 'true' : 'false' ?>"><strong><?= e($category) ?></strong><small><?= $category === 'AMD EPYC' ? 'Explore configurations' : 'Custom configurations' ?></small></button>
<?php endforeach; ?>
</div>
<div class="ds-plan-list" role="table" aria-label="Dedicated server configurations">
<div class="ds-plan-header" role="row"><?php foreach (['Plan','Cores','RAM','Storage','Transfer','Price'] as $heading): ?><span role="columnheader"><?= e($heading) ?></span><?php endforeach; ?></div>
<?php foreach ($dedicatedPlans as $key => $plan): if ($key === 'custom') continue; ?>
<div class="ds-plan" role="row" data-ds-category="<?= e($plan[0]) ?>" <?= $plan[0] !== 'AMD EPYC' ? 'hidden' : '' ?>>
<strong role="cell"><?= e($plan[1]) ?></strong>
<?php foreach (['Cores','RAM','Storage','Transfer'] as $i => $label): ?><div role="cell"><small class="ds-mobile-label"><?= e($label) ?></small><?= e($plan[$i+2]) ?></div><?php endforeach; ?>
<div class="ds-price-action" role="cell"><div class="ds-price-copy"><?php if (isset($dedicatedPrices[$key])): ?><strong class="ds-price" data-ds-inr="<?= e((string) $dedicatedPrices[$key]) ?>">₹<?= e(number_format($dedicatedPrices[$key], 2)) ?></strong><small class="ds-period">/ month</small><?php else: ?><small>Request a quote</small><?php endif; ?></div><button type="button" class="btn btn-primary" data-ds-plan="<?= e($key) ?>">Buy Now</button></div>
</div>
<?php endforeach; ?>
</div>
<p class="mt-3">Buy Now opens an enquiry; no payment is collected. USD amounts are indicative conversions of INR monthly prices. Final pricing and availability are confirmed in your quote.</p>
<button type="button" class="btn btn-outline-secondary" data-ds-plan="custom">Request a custom configuration</button>
</section>
<section class="marketing-plans ds-section ds-workloads"><div class="marketing-section-heading"><h2>Dedicated infrastructure for demanding workloads</h2></div><div class="ds-grid"><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c-6 6-6 12 0 18 6-6 6-12 0-18"/></svg></span><span class="ds-number">01</span><h3>High-traffic websites</h3><p>Dedicated resources for busy websites and commerce.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m7 9 4 3-4 3m7 0h3"/></svg></span><span class="ds-number">02</span><h3>Resellers and MSPs</h3><p>Infrastructure for your own hosting services.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/><circle cx="8" cy="6" r="2" fill="currentColor"/><circle cx="16" cy="12" r="2" fill="currentColor"/></svg></span><span class="ds-number">03</span><h3>Isolated workloads</h3><p>Discuss single-tenant requirements and compliance needs.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M9 9h6v6H9zM9 2v3m6-3v3M9 19v3m6-3v3M2 9h3m-3 6h3m14-6h3m-3 6h3"/></svg></span><span class="ds-number">04</span><h3>Data and analytics</h3><p>Configure resources for databases and processing.</p></article></div></section>
<section class="marketing-plans ds-section ds-locations"><div class="marketing-section-heading"><h2>Dedicated server location options: India, USA and Europe</h2></div><div class="ds-grid"><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 10h12M6 14h12"/></svg></span><span class="ds-number">01</span><h3>India</h3><p>Request an India-based server.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M3 14h18m-5 3h2"/></svg></span><span class="ds-number">02</span><h3>USA</h3><p>Request a US-based server.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c-6 6-6 12 0 18 6-6 6-12 0-18"/></svg></span><span class="ds-number">03</span><h3>Europe</h3><p>Request a Europe-based server.</p></article></div></section>
<section class="marketing-plans ds-section ds-options"><div class="marketing-section-heading"><h2>Optional services to discuss</h2></div><div class="ds-grid"><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m7 9 4 3-4 3m7 0h3"/></svg></span><span class="ds-number">01</span><h3>IP and networking</h3><p>Discuss IP allocation and peering requirements.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/><circle cx="8" cy="6" r="2" fill="currentColor"/><circle cx="16" cy="12" r="2" fill="currentColor"/></svg></span><span class="ds-number">02</span><h3>Managed services</h3><p>Request hardware, network and OS support.</p></article><article class="ds-tile"><span class="ds-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M9 9h6v6H9zM9 2v3m6-3v3M9 19v3m6-3v3M2 9h3m-3 6h3m14-6h3m-3 6h3"/></svg></span><span class="ds-number">03</span><h3>Backup and recovery</h3><p>Discuss backup options and retention.</p></article></div></section>
<section class="marketing-plans pml-faq-layout"><div class="marketing-section-heading"><span class="pml-faq-kicker">QUESTIONS / DEDICATED SERVERS</span><h2>Frequently asked questions</h2></div><div>
<details class="pml-faq"><summary>What is a dedicated server?</summary><p class="mt-2">A physical server allocated to a single customer rather than shared among unrelated hosting accounts.</p></details><details class="pml-faq"><summary>What is managed versus self-managed?</summary><p class="mt-2">Managed services may include agreed infrastructure or operating system support. Self-managed customers administer their own software. Scope is confirmed in your quote.</p></details><details class="pml-faq"><summary>Which operating systems and control panels are available?</summary><p class="mt-2">Tell us your preferred OS and panel; compatibility and licensing will be confirmed.</p></details><details class="pml-faq"><summary>How long does activation take?</summary><p class="mt-2">Deployment timelines depend on configuration and availability and will be confirmed before ordering.</p></details><details class="pml-faq"><summary>Can I upgrade or request RAID?</summary><p class="mt-2">Discuss upgrade paths and RAID requirements with our team before ordering.</p></details><details class="pml-faq"><summary>Can I request BGP or custom networking?</summary><p class="mt-2">Include networking requirements in your enquiry so we can confirm feasibility.</p></details></div>
</section>
<section class="marketing-plans ds-section"><h2>Compare hosting options</h2><p>Need flexible virtual resources? Explore <a href="<?= e(url('/cloud')) ?>">usage-based cloud hosting</a>. For smaller websites, compare <a href="<?= e(url('/web-hosting')) ?>">shared web hosting plans</a>.</p></section>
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
const monthlyPrices=<?= json_encode($dedicatedPrices, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const country=<?= json_encode(preg_match('/^[A-Z]{2}$/D', (string) ($_SERVER['HTTP_CF_IPCOUNTRY'] ?? '')) ? $_SERVER['HTTP_CF_IPCOUNTRY'] : '', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
let rate=0, trigger;
const nav=document.querySelector('.site-navbar'), list=root.querySelector('.ds-plan-list');
const syncStickyTop=()=>list.style.setProperty('--ds-sticky-top',Math.ceil(nav?.getBoundingClientRect().height||0)+'px');
syncStickyTop();window.addEventListener('resize',syncStickyTop);if(nav&&typeof ResizeObserver!=='undefined')new ResizeObserver(syncStickyTop).observe(nav);
const displayPrice=amount=>rate>0?'≈ '+new Intl.NumberFormat('en-US',{style:'currency',currency:'USD'}).format(amount*rate):'₹'+new Intl.NumberFormat('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2}).format(amount);
const updateSummary=()=>{const key=document.getElementById('ds-selected').value,p=plans[key];if(!p)return;const amount=monthlyPrices[key];document.getElementById('ds-summary').textContent=p.slice(1).join(' · ')+' · '+(amount===undefined?'Request a quote':displayPrice(amount)+' / month'+(rate>0?' (USD estimate; INR '+amount.toFixed(2)+' / month)':''));};
if(country&&!['IN','XX','T1'].includes(country)){
fetch('https://api.frankfurter.dev/v1/latest?base=INR&symbols=USD',{credentials:'omit',signal:AbortSignal.timeout(5000)}).then(r=>{if(!r.ok)throw Error('FX unavailable');return r.json();}).then(data=>{const fx=Number(data.rates?.USD);if(!Number.isFinite(fx)||fx<=0)return;rate=fx;root.querySelectorAll('[data-ds-inr]').forEach(el=>{el.textContent=displayPrice(Number(el.dataset.dsInr));});updateSummary();}).catch(()=>{});
}
root.querySelectorAll('[data-ds-filter]').forEach(button=>button.addEventListener('click',()=>{
root.querySelectorAll('[data-ds-filter]').forEach(b=>b.setAttribute('aria-pressed',String(b===button)));
root.querySelectorAll('[data-ds-category]').forEach(row=>row.hidden=row.dataset.dsCategory!==button.dataset.dsFilter);
}));
root.querySelectorAll('[data-ds-plan]').forEach(button=>button.addEventListener('click',()=>{
const key=button.dataset.dsPlan,p=plans[key];if(!p)return;
trigger=button;document.getElementById('ds-selected').value=key;
updateSummary();
dialog.showModal();
}));
dialog.querySelector('[data-ds-close]').addEventListener('click',()=>dialog.close());
dialog.addEventListener('close',()=>trigger?.focus());
})();
</script>
