const assert = require('node:assert/strict');
const { chromium } = require('playwright');
const base = process.env.APP_URL || 'http://127.0.0.1:8000';
(async () => {
  const browser = await chromium.launch({headless: true});
  try {
    const page = await browser.newPage({viewport:{width:1440,height:900}});
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    const response = await page.goto(base+'/',{waitUntil:'domcontentloaded'});
    assert.equal(response.status(),200);
    assert.equal(await page.locator('body.pml-design-system').count(),1);
    const hero = page.locator('.pml-hero-slider');
    await page.waitForFunction(() => document.querySelector('.pml-hero-slider')?.dataset.pmlScroll === 'ready');
    await page.waitForFunction(() => ['ready','fallback'].includes(document.querySelector('[data-pml-3d]')?.dataset.pmlWebgl));
    const tokens = await page.locator('body').evaluate(el => {
      const s = getComputedStyle(el); return [s.getPropertyValue('--pml-space-1').trim(),s.getPropertyValue('--pml-space-6').trim(),s.getPropertyValue('--pml-orange').trim()];
    });
    assert.deepEqual(tokens,['8px','48px','#ff8a32']);
    assert.match(await hero.locator('h1').evaluate(el => getComputedStyle(el).fontFamily),/Bricolage Grotesque/);
    await page.evaluate(() => window.scrollTo(0,document.querySelector('.pml-hero-slider').offsetTop + 300));
    await page.waitForFunction(() => parseFloat(getComputedStyle(document.querySelector('.marketing-hero-box')).getPropertyValue('--pml-daylight')) > 0);
    for (const width of [360,768,1024,1440]) {
      await page.setViewportSize({width,height:900});
      const dimensions = await page.evaluate(() => ({scroll:document.documentElement.scrollWidth,client:document.documentElement.clientWidth}));
      assert.ok(dimensions.scroll <= dimensions.client+2, 'homepage overflows at '+width+'px '+JSON.stringify(dimensions));
    }
    await page.emulateMedia({reducedMotion:'reduce'});
    await page.waitForFunction(() => !document.querySelector('.pml-hero-slider')?.dataset.pmlScroll);
    assert.equal(await page.locator('[data-pml-3d] canvas').evaluate(el => getComputedStyle(el).display),'none');
    assert.equal(await page.locator('[data-pml-3d] svg').evaluate(el => getComputedStyle(el).visibility),'visible');
    await page.goto(base+'/web-hosting/spark-trial',{waitUntil:'domcontentloaded'});
    assert.equal(await page.locator('body.pml-design-system').count(),0);
    assert.equal(await page.locator('script[src*="pml-motion"]').count(),0);
    assert.deepEqual(errors,[]);
    console.log('Paper Mug Lab design system, scroll motion, WebGL fallback, responsive layout and reduced motion passed.');
  } finally { await browser.close(); }
})().catch(error => {console.error(error);process.exitCode=1;});
