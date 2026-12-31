const { chromium } = require('playwright');
const assert = require('node:assert/strict');
(async () => {
  const browser = await chromium.launch({headless:true});
  try {
    const context = await browser.newContext({reducedMotion:'reduce'});
    await context.route(/https?:\/\/(?!127\.0\.0\.1:8000\/)/, route => route.abort());
    const page = await context.newPage();
    for (const width of [320,375,768,1024,1440]) {
      await page.setViewportSize({width,height:900});
      const response = await page.goto('http://127.0.0.1:8000/republic-day-offer');
      assert.equal(response.status(),200);
      await page.locator('h1').waitFor();
      assert.equal(await page.locator('h1').count(),1);
      assert.match(await page.locator('h1').innerText(),/Republic Day/);
      const metrics = await page.evaluate(() => ({body:document.documentElement.scrollWidth, viewport:innerWidth, wraps:[...document.querySelectorAll('.rd-wrap')].map(x=>x.getBoundingClientRect().width), phase:document.querySelector('.rd-page').dataset.rdPhase, form:!!document.querySelector('form[data-pml-trial-form]')}));
      assert.ok(metrics.body <= metrics.viewport+1,'overflow at '+width);
      assert.ok(metrics.wraps.every(x=>x<=1024.1),'wrapper wider than 1024');
      if (metrics.phase !== 'active') assert.equal(metrics.form,false);
      if (metrics.form) {
        for (const field of ['name','email','phone','company','service','details','agreement']) assert.equal(await page.locator('form [name="'+field+'"]').count(),1);
        assert.equal(await page.locator('form [name="_csrf"]').count(),1);
      }
      assert.equal(await page.locator('link[rel="canonical"]').getAttribute('href'),'http://127.0.0.1:8000/republic-day-offer');
      const tag=page.locator('script[data-ga-id]');
      assert.equal(await tag.getAttribute('data-trial-funnel'),'1');
      assert.equal(await tag.getAttribute('data-gtm-id'),'');
      assert.equal(await tag.getAttribute('data-clarity-id'),'');
    }
    await page.locator('#faq details summary').first().click();
    assert.equal(await page.locator('#faq details').first().getAttribute('open'),'');
    console.log('Republic Day responsive layout and privacy checks passed');
  } finally { await browser.close(); }
})().catch(e=>{console.error(e);process.exitCode=1;});
