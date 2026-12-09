<style>
.pml-paas{padding-top:0}
.pml-paas .paas-hero{background:radial-gradient(ellipse at 85% 0%,#34343d,transparent 65%),#191b1f;color:#fff;padding:clamp(36px,7vw,96px) clamp(20px,5vw,64px);border-radius:24px;text-align:center}
.pml-paas .paas-hero h1{color:inherit;font-size:clamp(2.1rem,5vw,4.3rem);line-height:1.08;max-width:20ch;margin:1rem auto}
.pml-paas .paas-hero p{color:#e4e0d9;max-width:65ch;margin:1rem auto}
.pml-paas .paas-hero .site-eyebrow{color:#ffc36b}
.pml-paas .paas-actions{display:flex;justify-content:center;flex-wrap:wrap;gap:12px;margin-top:24px}
.pml-paas .paas-hero .btn-outline-secondary{color:#fff;border-color:#b7b4af}
.pml-paas .paas-section{margin-block:clamp(40px,7vw,90px)}
.pml-paas .paas-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.pml-paas .paas-card{padding:24px;border:1px solid var(--bs-border-color,#ddd);border-radius:16px;min-width:0;background:var(--bs-body-bg,#fff)}
.pml-paas .paas-card h3{font-size:1.15rem;margin:0 0 10px}
.pml-paas .paas-card p{margin:0;line-height:1.65}
.pml-paas .paas-index{display:inline-block;color:#9a620d;font-weight:700;font-size:.8rem;letter-spacing:.08em;margin-bottom:12px}
.pml-paas .paas-table-wrap{overflow-x:auto}
.pml-paas .paas-table{width:100%;min-width:640px;border-collapse:collapse;text-align:left}
.pml-paas .paas-table th,.pml-paas .paas-table td{padding:16px;border-bottom:1px solid var(--bs-border-color,#ddd);vertical-align:top}
.pml-paas .paas-table thead{background:#252a31;color:#fff}
.pml-paas .paas-feature{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,2fr);gap:20px;padding:20px 0;border-bottom:1px solid var(--bs-border-color,#ddd)}
.pml-paas .paas-feature h3{font-size:1.1rem;margin:0}
.pml-paas .paas-feature p{margin:0}
.pml-paas .paas-stack{display:flex;flex-wrap:wrap;gap:12px}
.pml-paas .paas-stack span{border:1px solid var(--bs-border-color,#ddd);padding:12px 18px;border-radius:10px}
.pml-paas .paas-callout{background:#191b1f;color:#fff;border-radius:20px;padding:clamp(24px,5vw,48px)}
.pml-paas .paas-callout h2{color:inherit}
.pml-paas .paas-faq{border-bottom:1px solid var(--bs-border-color,#ddd);padding:18px 0}
.pml-paas .paas-faq summary{font-weight:700;cursor:pointer}
.pml-paas .paas-faq p{margin:12px 0 0}
@media(max-width:991px){.pml-paas .paas-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:575px){.pml-paas .paas-grid,.pml-paas .paas-feature{grid-template-columns:1fr}.pml-paas .paas-feature{gap:8px}.pml-paas .paas-actions .btn{width:100%}}
</style>
<article class="web-hosting-page pml-paas">
<header class="paas-hero">
<p class="site-eyebrow">PAPER MUG LAB / APPLICATION PLATFORMS</p>
<h1>Deploy applications. Not infrastructure.</h1>
<p>Explore Platform as a Service (PaaS) for your next website, API or software product. Discuss managed runtimes, deployment workflows and scaling requirements with Paper Mug Lab.</p>
<div class="paas-actions"><a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Request a PaaS quote</a><a class="btn btn-outline-secondary" href="#paas-how">Explore how it works</a></div>
<p class="small">Application-first infrastructure · Tailored configuration · Deployment guidance</p>
</header>
<section class="marketing-plans paas-section"><div class="marketing-section-heading"><h2>How PaaS fits into Paper Mug Lab</h2><p>Choose the level of infrastructure control that suits your team.</p></div><div class="paas-grid">
<article class="paas-card"><span class="paas-index">01 / HOSTING</span><h3>Web hosting</h3><p>For websites that need a straightforward hosting environment.</p><a href="<?= e(url('/web-hosting')) ?>">Explore web hosting</a></article>
<article class="paas-card"><span class="paas-index">02 / INFRASTRUCTURE</span><h3>Cloud &amp; dedicated</h3><p>For teams that need virtual resources or physical server control.</p><a href="<?= e(url('/cloud')) ?>">Explore cloud hosting</a></article>
<article class="paas-card"><span class="paas-index">03 / PLATFORM</span><h3>Platform as a Service</h3><p>For teams that want to focus on application code and discuss platform-managed operations.</p></article>
</div></section>
<section class="marketing-plans paas-section"><div class="marketing-section-heading"><h2>Dedicated server, cloud or PaaS?</h2><p>Compare typical service models. Actual responsibilities depend on the agreed configuration.</p></div><div class="paas-table-wrap" tabindex="0" role="region" aria-label="Hosting comparison"><table class="paas-table"><thead><tr><th scope="col">Compare</th><th scope="col">Dedicated server</th><th scope="col">Cloud hosting</th><th scope="col">PaaS</th></tr></thead><tbody>
<tr><th scope="row">Control</th><td>Physical hardware</td><td>Virtual infrastructure</td><td>Application environment</td></tr>
<tr><th scope="row">Deployment</th><td>Configure server and runtime</td><td>Configure virtual resources</td><td>Deploy to a supported runtime</td></tr>
<tr><th scope="row">Scaling</th><td>Hardware or additional servers</td><td>Resize or add resources</td><td>Platform-dependent scaling</td></tr>
<tr><th scope="row">Best for</th><td>Hardware isolation</td><td>Infrastructure flexibility</td><td>Application-focused teams</td></tr>
</tbody></table></div></section>
<section class="marketing-plans paas-section"><div class="marketing-section-heading"><h2>What to look for in a PaaS platform</h2><p>Explore these capabilities during your configuration discussion. Availability is confirmed in your quote.</p></div>
<?php foreach ([
'Application deployment'=>'Discuss source-based or container-based deployment and supported build workflows.',
'Flexible scaling'=>'Evaluate vertical and horizontal scaling, resource limits and traffic requirements.',
'Isolated environments'=>'Plan development, staging and production environments with appropriate access controls.',
'DevOps workflows'=>'Discuss Git integration, CI/CD, logs, monitoring and rollback requirements.',
'Application stacks'=>'Evaluate runtime and database compatibility before choosing a platform.',
'Container security'=>'Review isolation, secrets management, patching responsibilities and network access.',
'Assisted migration'=>'Discuss application dependencies, data migration, testing and cutover planning.',
'Operational support'=>'Confirm backup, recovery, support and service responsibilities before ordering.'
] as $heading=>$description): ?><div class="paas-feature"><h3><?= e($heading) ?></h3><p><?= e($description) ?></p></div><?php endforeach; ?>
</section>
<section class="marketing-plans paas-section"><div class="marketing-section-heading"><h2>Application stacks to explore</h2><p>Tell us your preferred runtime, framework and database. Supported versions and availability require confirmation.</p></div><div class="paas-stack"><?php foreach (['PHP / Laravel','Node.js','Python','Java','WordPress','Magento','Docker containers','Kubernetes','MySQL / PostgreSQL'] as $stack): ?><span><?= e($stack) ?></span><?php endforeach; ?></div></section>
<section class="marketing-plans paas-section" id="paas-how"><div class="marketing-section-heading"><h2>How it works</h2></div><div class="paas-grid"><article class="paas-card"><span class="paas-index">01</span><h3>Choose your runtime</h3><p>Share your application stack, dependencies, region and resource needs.</p></article><article class="paas-card"><span class="paas-index">02</span><h3>Plan your deployment</h3><p>Agree on the platform, build process, configuration and migration approach.</p></article><article class="paas-card"><span class="paas-index">03</span><h3>Launch and scale</h3><p>Validate the deployment and review monitoring, capacity and ongoing support.</p></article></div></section>
<section class="marketing-plans paas-section"><div class="marketing-section-heading"><h2>How pricing works</h2><p>Request a tailored estimate based on your application rather than a generic server specification.</p></div><div class="paas-grid"><article class="paas-card"><h3>Compute &amp; runtime</h3><p>CPU, memory, instances and runtime duration.</p></article><article class="paas-card"><h3>Storage &amp; network</h3><p>Database capacity, backups and data transfer.</p></article><article class="paas-card"><h3>Platform &amp; support</h3><p>Management scope, optional services and billing terms.</p></article></div><p class="mt-3">Rates, billing units, taxes and any minimum commitments are confirmed in your quote.</p></section>
<section class="marketing-plans paas-section"><div class="marketing-section-heading"><h2>Who is it for?</h2></div><div class="paas-grid"><article class="paas-card"><h3>Developers &amp; startups</h3><p>Focus on building APIs, web applications and new products.</p></article><article class="paas-card"><h3>Agencies &amp; site owners</h3><p>Discuss repeatable deployment and maintenance workflows.</p></article><article class="paas-card"><h3>Teams migrating to cloud</h3><p>Evaluate a platform-based approach to existing applications.</p></article></div></section>
<section class="paas-callout paas-section"><h2>Build with Paper Mug Lab.</h2><p>Tell us what you want to deploy. We will discuss your requirements, platform options and next steps.</p><a class="btn btn-light" href="<?= e(url('/lets-discuss')) ?>">Talk to us</a></section>
<section class="marketing-plans paas-section"><div class="marketing-section-heading"><h2>Frequently asked questions</h2></div><?php foreach ([
'What is PaaS?'=>'Platform as a Service provides an application environment that abstracts some infrastructure management. The provider and customer responsibilities depend on the service.',
'Which languages and frameworks are supported?'=>'Share your stack and required versions. Compatibility is confirmed before ordering.',
'Can I deploy from Git?'=>'Git-based deployment can be discussed as part of your platform requirements.',
'Can my application scale automatically?'=>'Scaling depends on the selected platform and application architecture. We confirm available options during configuration.',
'Can I migrate an existing application?'=>'Yes, you can request a migration assessment covering dependencies, data and cutover requirements.',
'How is PaaS priced?'=>'Pricing is quoted based on resources, platform features and support requirements.',
'Is a free trial available?'=>'Trial availability has not been established. Ask about evaluation options during your enquiry.',
'Should I choose PaaS or cloud hosting?'=>'Choose PaaS when application-focused workflows are the priority, or cloud hosting when you need greater infrastructure control.'
] as $q=>$a): ?><details class="paas-faq"><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details><?php endforeach; ?></section>
</article>
