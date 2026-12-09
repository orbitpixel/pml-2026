<style>
.pml-paas{--paas-ink:#191b1f;--paas-gold:#ffc36b;--paas-paper:#f6f3ed;--paas-line:#dedad2;padding-top:0}
.pml-paas .paas-hero{position:relative;isolation:isolate;overflow:hidden;display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,1fr);align-items:center;gap:32px;background:#191b1f;color:#fff;padding:clamp(28px,6vw,80px);border-radius:24px;text-align:left}
.pml-paas .paas-hero::before{content:"";position:absolute;inset:0;z-index:-1;background:radial-gradient(ellipse at 85% 40%,#58452d66,transparent 55%),linear-gradient(#ffffff09 1px,transparent 1px),linear-gradient(90deg,#ffffff09 1px,transparent 1px);background-size:auto,36px 36px,36px 36px}
.pml-paas .paas-hero h1{color:inherit;font-size:clamp(2.4rem,5vw,4.8rem);line-height:1.02;letter-spacing:-.055em;max-width:14ch;margin:1rem 0}
.pml-paas .paas-hero h1 em{font-style:normal;color:var(--paas-gold)}
.pml-paas .paas-hero p{color:#e4e0d9;max-width:60ch;margin:1rem 0}
.pml-paas .paas-hero .site-eyebrow{color:var(--paas-gold)}
.pml-paas .paas-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px}
.pml-paas .paas-hero .btn-outline-secondary{color:#fff;border-color:#b7b4af}
.pml-paas .paas-art{display:block;width:100%;max-width:500px;margin:auto}
.pml-paas .paas-section{margin-block:clamp(48px,8vw,104px)}
.pml-paas .marketing-section-heading{display:block;text-align:left;margin-bottom:28px;max-width:75ch}
.pml-paas .marketing-section-heading h2{font-size:clamp(1.8rem,3.5vw,3.2rem);letter-spacing:-.045em;line-height:1.1;margin:10px 0}
.pml-paas .paas-kicker,.pml-paas .paas-index{display:inline-block;color:#82500b;font:600 .75rem/1.5 "IBM Plex Mono",monospace;letter-spacing:.09em;margin-bottom:12px}
.pml-paas .paas-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.pml-paas .paas-card{position:relative;overflow:hidden;display:flex;flex-direction:column;align-items:flex-start;gap:10px;padding:clamp(20px,3vw,32px);border:1px solid var(--paas-line);border-radius:18px;min-width:0;background:#fff;color:#191b1f}
.pml-paas .paas-card h3{font-size:1.3rem;margin:0;letter-spacing:-.025em}
.pml-paas .paas-card p{margin:0;line-height:1.65;color:#4c4b49}
.pml-paas .paas-card a{margin-top:auto;padding-top:12px}
.pml-paas .paas-fit .paas-grid{grid-template-columns:repeat(2,minmax(0,1fr)) minmax(0,1.3fr)}
.pml-paas .paas-fit .paas-card:last-child{background:var(--paas-ink);color:white;border-color:var(--paas-ink)}
.pml-paas .paas-fit .paas-card:last-child p{color:#e4e0d9}
.pml-paas .paas-fit .paas-card:last-child .paas-index{color:var(--paas-gold)}
.pml-paas .paas-table-wrap{overflow-x:auto;border:1px solid var(--paas-line);border-radius:18px;background:white;color:#191b1f}
.pml-paas .paas-table{width:100%;min-width:640px;border-collapse:collapse;text-align:left}
.pml-paas .paas-table th,.pml-paas .paas-table td{padding:clamp(14px,2vw,24px);border-bottom:1px solid var(--paas-line);vertical-align:top}
.pml-paas .paas-table thead{background:#191b1f;color:#fff}
.pml-paas .paas-table thead th:last-child{background:var(--paas-gold);color:#191b1f}
.pml-paas .paas-table tbody td:last-child{background:#fff3df;font-weight:600}
.pml-paas .paas-table tbody tr:last-child>*{border-bottom:0}
.pml-paas .paas-feature-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
.pml-paas .paas-feature{display:flex;flex-direction:column;gap:12px;padding:24px;border:1px solid var(--paas-line);border-radius:18px;background:white;color:#191b1f;min-width:0}
.pml-paas .paas-feature:nth-child(1),.pml-paas .paas-feature:nth-child(6){grid-column:span 2;background:#f6f3ed}
.pml-paas .paas-feature h3{font-size:1.15rem;margin:0}
.pml-paas .paas-feature p{margin:0;color:#4c4b49;line-height:1.6}
.pml-paas .paas-feature svg{width:36px;height:36px;padding:7px;border-radius:10px;background:#fff0d8;color:#82500b;box-sizing:content-box}
.pml-paas .paas-stacks{background:#191b1f;color:white;border-radius:24px;padding:clamp(24px,5vw,56px)}
.pml-paas .paas-stacks h2{color:white}
.pml-paas .paas-stacks .marketing-section-heading p{color:#e4e0d9}
.pml-paas .paas-stacks .paas-kicker{color:var(--paas-gold)}
.pml-paas .paas-stack{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
.pml-paas .paas-stack span{display:flex;align-items:center;gap:12px;border:1px solid #515158;background:#25272c;padding:18px;border-radius:12px;color:white;min-width:0;overflow-wrap:anywhere}
.pml-paas .paas-stack svg{flex:none;width:38px;height:38px;padding:7px;box-sizing:border-box;border-radius:8px;background:#ffc36b;color:#191b1f}
.pml-paas .paas-workflow .paas-card{border-top:3px solid #a36b22}
.pml-paas .paas-workflow .paas-index{font-size:2.4rem;letter-spacing:-.06em;line-height:1}
.pml-paas .paas-pricing{background:var(--paas-paper);color:#191b1f;border-radius:24px;padding:clamp(24px,5vw,56px)}
.pml-paas .paas-pricing .paas-card{border:0;border-top:2px solid #a36b22;border-radius:0;background:transparent;padding:20px 0}
.pml-paas .paas-audience .paas-card{background:#f6f3ed}
.pml-paas .paas-audience .paas-card:nth-child(2){background:#e8efec}
.pml-paas .paas-audience .paas-card:nth-child(3){background:#eceaf3}
.pml-paas .paas-callout{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:24px;background:radial-gradient(ellipse at 100% 0%,#664c2d,transparent 65%),#191b1f;color:white;border-radius:24px;padding:clamp(28px,6vw,64px)}
.pml-paas .paas-callout h2{color:inherit;font-size:clamp(1.8rem,4vw,3.4rem);letter-spacing:-.045em}
.pml-paas .paas-callout p{color:#e4e0d9;margin-bottom:0}
.pml-paas .paas-faq-layout{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.7fr);gap:32px;align-items:start}
.pml-paas .paas-faq{border:1px solid var(--paas-line);border-radius:12px;padding:18px 20px;margin-bottom:10px;background:white;color:#191b1f}
.pml-paas .paas-faq summary{display:flex;align-items:center;justify-content:space-between;gap:16px;font-weight:700;cursor:pointer;list-style:none}
.pml-paas .paas-faq summary::-webkit-details-marker{display:none}
.pml-paas .paas-faq summary::after{content:"+";font-size:1.4rem;color:#82500b;flex:none}
.pml-paas .paas-faq[open] summary::after{content:"−"}
.pml-paas .paas-faq p{margin:12px 0 0;color:#4c4b49}
.pml-paas :is(a,summary,[tabindex]):focus-visible{outline:3px solid #a36b22;outline-offset:4px}
@media(max-width:991px){.pml-paas .paas-hero,.pml-paas .paas-faq-layout{grid-template-columns:1fr}.pml-paas .paas-art{max-width:360px}.pml-paas .paas-grid,.pml-paas .paas-fit .paas-grid,.pml-paas .paas-feature-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.pml-paas .paas-fit .paas-card:last-child{grid-column:1/-1}}
@media(max-width:575px){.pml-paas .paas-grid,.pml-paas .paas-fit .paas-grid,.pml-paas .paas-feature-grid,.pml-paas .paas-callout{grid-template-columns:1fr}.pml-paas .paas-feature:nth-child(n){grid-column:auto}.pml-paas .paas-stack{grid-template-columns:1fr}.pml-paas .paas-actions .btn{width:100%}}
</style>
<article class="web-hosting-page pml-paas">
<header class="paas-hero"><div>
<p class="site-eyebrow">PAPER MUG LAB / APPLICATION PLATFORMS</p>
<h1>Deploy applications. <em>Not infrastructure.</em></h1>
<p>Explore Platform as a Service (PaaS) for your next website, API or software product. Discuss managed runtimes, deployment workflows and scaling requirements with Paper Mug Lab.</p>
<div class="paas-actions"><a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Request a PaaS quote</a><a class="btn btn-outline-secondary" href="#paas-how">Explore how it works</a></div>
<p class="small">Application-first infrastructure · Tailored configuration · Deployment guidance</p>
</div><svg class="paas-art" viewBox="0 0 460 380" fill="none" aria-hidden="true" focusable="false"><g stroke="#ffc36b" stroke-width="1.5"><path d="M230 28 425 125 230 222 35 125Z" fill="#ffc36b" fill-opacity=".08"/><path d="M35 125v48l195 97 195-97v-48M230 222v48"/><path d="M35 195 230 292 425 195M35 195v42l195 97 195-97v-42M230 292v42" stroke-opacity=".65"/><path d="M230 28v-18M425 125h25M35 125H10" stroke-dasharray="4 5"/><rect x="146" y="83" width="168" height="82" rx="12" fill="#25272c"/><path d="m195 108-18 16 18 16m70-32 18 16-18 16m-25-38-20 44" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="230" cy="334" r="6" fill="#ffc36b"/></g><g fill="#e4e0d9" font-family="monospace" font-size="12"><text x="230" y="365" text-anchor="middle">CODE / RUNTIME / INFRASTRUCTURE</text><text x="52" y="166">01</text><text x="52" y="229">02</text></g></svg></header>
<section class="marketing-plans paas-section paas-fit"><div class="marketing-section-heading"><span class="paas-kicker">01 / THE ECOSYSTEM</span><h2>How PaaS fits into Paper Mug Lab</h2><p>Choose the level of infrastructure control that suits your team.</p></div><div class="paas-grid">
<article class="paas-card"><span class="paas-index">01 / HOSTING</span><h3>Web hosting</h3><p>For websites that need a straightforward hosting environment.</p><a href="<?= e(url('/web-hosting')) ?>">Explore web hosting</a></article>
<article class="paas-card"><span class="paas-index">02 / INFRASTRUCTURE</span><h3>Cloud &amp; dedicated</h3><p>For teams that need virtual resources or physical server control.</p><a href="<?= e(url('/cloud')) ?>">Explore cloud hosting</a></article>
<article class="paas-card"><span class="paas-index">03 / PLATFORM</span><h3>Platform as a Service</h3><p>For teams that want to focus on application code and discuss platform-managed operations.</p></article>
</div></section>
<section class="marketing-plans paas-section paas-compare"><div class="marketing-section-heading"><span class="paas-kicker">02 / COMPARE</span><h2>Dedicated server, cloud or PaaS?</h2><p>Compare typical service models. Actual responsibilities depend on the agreed configuration.</p></div><div class="paas-table-wrap" tabindex="0" role="region" aria-label="Hosting comparison"><table class="paas-table"><thead><tr><th scope="col">Compare</th><th scope="col">Dedicated server</th><th scope="col">Cloud hosting</th><th scope="col">PaaS</th></tr></thead><tbody>
<tr><th scope="row">Control</th><td>Physical hardware</td><td>Virtual infrastructure</td><td>Application environment</td></tr>
<tr><th scope="row">Deployment</th><td>Configure server and runtime</td><td>Configure virtual resources</td><td>Deploy to a supported runtime</td></tr>
<tr><th scope="row">Scaling</th><td>Hardware or additional servers</td><td>Resize or add resources</td><td>Platform-dependent scaling</td></tr>
<tr><th scope="row">Best for</th><td>Hardware isolation</td><td>Infrastructure flexibility</td><td>Application-focused teams</td></tr>
</tbody></table></div></section>
<section class="marketing-plans paas-section paas-capabilities"><div class="marketing-section-heading"><span class="paas-kicker">03 / CAPABILITIES</span><h2>What to look for in a PaaS platform</h2><p>Explore these capabilities during your configuration discussion. Availability is confirmed in your quote.</p></div><div class="paas-feature-grid">
<?php foreach ([
'Application deployment'=>'Discuss source-based or container-based deployment and supported build workflows.',
'Flexible scaling'=>'Evaluate vertical and horizontal scaling, resource limits and traffic requirements.',
'Isolated environments'=>'Plan development, staging and production environments with appropriate access controls.',
'DevOps workflows'=>'Discuss Git integration, CI/CD, logs, monitoring and rollback requirements.',
'Application stacks'=>'Evaluate runtime and database compatibility before choosing a platform.',
'Container security'=>'Review isolation, secrets management, patching responsibilities and network access.',
'Assisted migration'=>'Discuss application dependencies, data migration, testing and cutover planning.',
'Operational support'=>'Confirm backup, recovery, support and service responsibilities before ordering.'
] as $heading=>$description): ?><div class="paas-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="M7 12h10M12 7v10"/></svg><h3><?= e($heading) ?></h3><p><?= e($description) ?></p></div><?php endforeach; ?></div>
</section>
<section class="marketing-plans paas-section paas-stacks"><div class="marketing-section-heading"><span class="paas-kicker">04 / TECHNOLOGY</span><h2>Application stacks to explore</h2><p>Tell us your preferred runtime, framework and database. Supported versions and availability require confirmation.</p></div><div class="paas-stack"><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><ellipse cx='12' cy='12' rx='11' ry='7'/><path d='m4 15 1-6h3q3 0 2 3t-5 1m6 2 2-8m-1 4h3l-1 4m3 2 1-8h3q2 0 1 3t-4 1'/></svg>PHP / Laravel</span>
<span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d='m12 2 9 5v10l-9 5-9-5V7z'/><path d='M9 9v6q0 2-3 1m11-6q-5-3-5 0c0 2 5 1 5 4q0 3-5 1'/></svg>Node.js</span>
<span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d='M12 3H7a3 3 0 0 0-3 3v4h8v2H5a3 3 0 0 0-3 3v2h6m4 4h5a3 3 0 0 0 3-3v-4h-8v-2h7a3 3 0 0 0 3-3V7h-6V6a3 3 0 0 0-3-3zM8 6h.1M16 18h.1'/></svg>Python</span>
<span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d='M6 13h11v3a5 5 0 0 1-5 5H11a5 5 0 0 1-5-5zm11 1h2a2 2 0 0 1 0 4h-2M3 23h18M10 10c-4-4 5-4 2-9m3 9c-2-3 4-4 3-7'/></svg>Java</span>
<span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx='12' cy='12' r='10'/><path d='m5 8 4 10 3-8 3 8 4-10M4 8h4m2 0h5m2 0h3'/></svg>WordPress</span>
<span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d='m12 2 9 5v10l-3 2V9l-6-4-6 4v10l-3-2V7zM9 11v9l3 2 3-2v-9l-3 2z'/></svg>Magento</span>
<span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d='M2 13h16l2-3 3 2-2 3c-2 5-7 7-12 6-5-1-7-4-7-8zM4 10h3V7H4zm4 0h3V7H8zm4 0h3V7h-3zm0-4h3V3h-3z'/></svg>Docker containers</span>
<span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d='m12 2 8 4 2 9-6 7H8l-6-7 2-9z'/><circle cx='12' cy='12' r='5'/><path d='M12 5v14M5 12h14M7 7l10 10M7 17 17 7'/></svg>Kubernetes</span>
<span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><ellipse cx='12' cy='5' rx='8' ry='3'/><path d='M4 5v14c0 4 16 4 16 0V5M4 12c0 4 16 4 16 0'/></svg>MySQL / PostgreSQL</span></div></section>
<section class="marketing-plans paas-section paas-workflow" id="paas-how"><div class="marketing-section-heading"><span class="paas-kicker">05 / DEPLOYMENT</span><h2>How it works</h2></div><div class="paas-grid"><article class="paas-card"><span class="paas-index">01</span><h3>Choose your runtime</h3><p>Share your application stack, dependencies, region and resource needs.</p></article><article class="paas-card"><span class="paas-index">02</span><h3>Plan your deployment</h3><p>Agree on the platform, build process, configuration and migration approach.</p></article><article class="paas-card"><span class="paas-index">03</span><h3>Launch and scale</h3><p>Validate the deployment and review monitoring, capacity and ongoing support.</p></article></div></section>
<section class="marketing-plans paas-section paas-pricing"><div class="marketing-section-heading"><span class="paas-kicker">06 / PRICING</span><h2>How pricing works</h2><p>Request a tailored estimate based on your application rather than a generic server specification.</p></div><div class="paas-grid"><article class="paas-card"><h3>Compute &amp; runtime</h3><p>CPU, memory, instances and runtime duration.</p></article><article class="paas-card"><h3>Storage &amp; network</h3><p>Database capacity, backups and data transfer.</p></article><article class="paas-card"><h3>Platform &amp; support</h3><p>Management scope, optional services and billing terms.</p></article></div><p class="mt-3">Rates, billing units, taxes and any minimum commitments are confirmed in your quote.</p></section>
<section class="marketing-plans paas-section paas-audience"><div class="marketing-section-heading"><span class="paas-kicker">07 / BUILT FOR</span><h2>Who is it for?</h2></div><div class="paas-grid"><article class="paas-card"><h3>Developers &amp; startups</h3><p>Focus on building APIs, web applications and new products.</p></article><article class="paas-card"><h3>Agencies &amp; site owners</h3><p>Discuss repeatable deployment and maintenance workflows.</p></article><article class="paas-card"><h3>Teams migrating to cloud</h3><p>Evaluate a platform-based approach to existing applications.</p></article></div></section>
<section class="paas-callout paas-section"><div><p class="site-eyebrow" style="color:#ffc36b">08 / YOUR NEXT DEPLOYMENT</p><h2>Build with Paper Mug Lab.</h2><p>Tell us what you want to deploy. We will discuss your requirements, platform options and next steps.</p></div><a class="btn btn-light" href="<?= e(url('/lets-discuss')) ?>">Talk to us</a></section>
<section class="marketing-plans paas-section paas-faq-layout"><div class="marketing-section-heading"><span class="paas-kicker">09 / QUESTIONS</span><h2>Frequently asked questions</h2><p>Everything you need to know before planning your application platform.</p></div><div><?php foreach ([
'What is PaaS?'=>'Platform as a Service provides an application environment that abstracts some infrastructure management. The provider and customer responsibilities depend on the service.',
'Which languages and frameworks are supported?'=>'Share your stack and required versions. Compatibility is confirmed before ordering.',
'Can I deploy from Git?'=>'Git-based deployment can be discussed as part of your platform requirements.',
'Can my application scale automatically?'=>'Scaling depends on the selected platform and application architecture. We confirm available options during configuration.',
'Can I migrate an existing application?'=>'Yes, you can request a migration assessment covering dependencies, data and cutover requirements.',
'How is PaaS priced?'=>'Pricing is quoted based on resources, platform features and support requirements.',
'Is a free trial available?'=>'Trial availability has not been established. Ask about evaluation options during your enquiry.',
'Should I choose PaaS or cloud hosting?'=>'Choose PaaS when application-focused workflows are the priority, or cloud hosting when you need greater infrastructure control.'
] as $q=>$a): ?><details class="paas-faq"><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details><?php endforeach; ?></div></section>
</article>
