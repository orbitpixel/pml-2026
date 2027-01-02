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
    // Respect consent: reject optional cookies before exercising the hero controls.
    const reject=page.locator('[data-cookie-reject]');
    if(await reject.isVisible()) {
      await reject.click();
      await reject.waitFor({state:'hidden'});
    }
    await page.mouse.move(0,0);
    // Exercise keyboard activation; the focused control also pauses rotation.
    await page.locator('[data-pml-dot="0"]').press('Enter');
    for (const width of [320,360,390,414,575,576,767,768,820,991,992,1024,1440]) {
      await page.setViewportSize({width,height:900});
      for (let index=0; index<3; index++) {
        await page.locator('[data-pml-dot="'+index+'"]').press('Enter');
        const slide=hero.locator('.pml-slider-slide.is-active');
        const dimensions=await slide.evaluate(el => {
          const box=el.querySelector('.marketing-hero-box'), copy=el.querySelector('.marketing-hero-copy');
          const heading=el.querySelector('h1,h2'), art=el.querySelector('.pml-hero-art');
          const r=box.getBoundingClientRect(), c=copy.getBoundingClientRect(), a=art.getBoundingClientRect();
          return {pageScroll:document.documentElement.scrollWidth,pageClient:document.documentElement.clientWidth,
            font:parseFloat(getComputedStyle(heading).fontSize), columns:getComputedStyle(box).gridTemplateColumns.split(' ').length,
            copyScroll:copy.scrollWidth,copyClient:copy.clientWidth, headingScroll:heading.scrollWidth,headingClient:heading.clientWidth,
            boxLeft:r.left,boxRight:r.right,boxTop:r.top,boxBottom:r.bottom,copyLeft:c.left,copyRight:c.right,copyBottom:c.bottom,
            artTop:a.top,artRight:a.right,artBottom:a.bottom,artDisplay:getComputedStyle(art).display,
            buttons:[...el.querySelectorAll('.store-hero-actions a')].map(btn=>{
              const b=btn.getBoundingClientRect(), s=getComputedStyle(btn);
              return {left:b.left,right:b.right,top:b.top,bottom:b.bottom,height:b.height,color:s.color,background:s.backgroundColor};
            })};
        });
        const msg=width+'px, slide '+(index+1)+' '+JSON.stringify(dimensions);
        const d=dimensions;
        assert.ok(d.pageScroll<=d.pageClient+2,'page overflow '+msg);
        assert.ok(d.copyScroll<=d.copyClient+2 && d.headingScroll<=d.headingClient+2,'text overflow '+msg);
        assert.ok(d.copyLeft>=d.boxLeft-1 && d.copyRight<=d.boxRight+1,'hero copy clipped '+msg);
        if(width<=767) {
          assert.equal(d.artDisplay,'none','mobile decorative art hidden '+msg);
          assert.equal(d.columns,1,'mobile uses full width '+msg);
        } else {
          assert.notEqual(d.artDisplay,'none','tablet/desktop art retained '+msg);
          assert.ok(d.artRight<=d.boxRight+1 && d.artBottom<=d.boxBottom+1,'hero art clipped '+msg);
        }
        if(width>=992) assert.equal(d.font,70,'desktop headline '+msg);
        else if(width<=575) {
          assert.ok(d.font>=32 && d.font<=40,'mobile headline '+msg);
          assert.equal(d.columns,1,'mobile stack '+msg);
          assert.equal(d.artDisplay,'none','art removed on mobile '+msg);
        } else {
          assert.ok(d.font>=40 && d.font<=56,'tablet headline '+msg);
        }
        assert.ok(d.buttons.every(b=>b.height>=44 && b.left>=d.copyLeft-1 && b.right<=d.copyRight+1 && b.bottom<=d.boxBottom+1),'CTA touch targets '+msg);
        assert.equal(d.buttons[0].background,'rgb(255, 138, 50)','brand CTA '+msg);
        if(index===0) assert.equal(d.buttons[1].color,'rgb(255, 247, 232)','secondary CTA contrast '+msg);
      }
    }
    await page.locator('[data-pml-dot="0"]').press('Enter');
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
