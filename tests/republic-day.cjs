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
      const fontHref=await page.locator('link[href*="fonts.googleapis.com/css2"]').getAttribute('href');
      assert.match(fontHref,/Bricolage\+Grotesque/);
      assert.match(fontHref,/Manrope/);
      const styles=await page.evaluate(()=>({
        heading:getComputedStyle(document.querySelector('.rd-page h1')).fontFamily,
        body:getComputedStyle(document.body).fontFamily,
        motion:getComputedStyle(document.querySelector('[data-rd-stage]')).animationName
      }));
      assert.match(styles.heading,/Bricolage Grotesque/);
      assert.match(styles.body,/Manrope/);
      assert.equal(styles.motion,'none','reduced motion should disable hero motion');
      const metrics = await page.evaluate(() => ({body:document.documentElement.scrollWidth, viewport:innerWidth, wraps:[...document.querySelectorAll('.rd-wrap')].map(x=>x.getBoundingClientRect().width), phase:document.querySelector('.rd-page').dataset.rdPhase, form:!!document.querySelector('form[data-pml-trial-form]')}));
      assert.ok(metrics.body <= metrics.viewport+1,'overflow at '+width);
      assert.ok(metrics.wraps.every(x=>x<=1024.1),'wrapper wider than 1024');
      if (width===1440) assert.ok(metrics.wraps.every(x=>Math.abs(x-1024)<1),'desktop campaign width must stay 1024');
      if (width<=767) {
        assert.equal(await page.locator('.rd-orbit').evaluate(el=>getComputedStyle(el).display),'none','mobile ornament removed');
        assert.ok(await page.locator('.rd-price').isVisible(),'mobile pricing preserved');
      } else assert.notEqual(await page.locator('.rd-orbit').evaluate(el=>getComputedStyle(el).display),'none','desktop ornament retained');
      if (metrics.phase !== 'active') assert.equal(metrics.form,false);
      assert.equal(await page.locator('[data-pml-republic-bar]').count(), metrics.form ? 1 : 0);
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
    // Site-wide announcement, keyboard dismissal, no repeat during this tab session.
    // Measure the banner itself and compare document width against the same page without it:
    // an unrelated pre-existing page overflow must not mask or be mistaken for a banner regression.
    const active = await page.locator('.rd-page').getAttribute('data-rd-phase') === 'active';
    for (const width of [320, 1440]) {
      await page.setViewportSize({width,height:900});
      await page.goto('http://127.0.0.1:8000/web-hosting');
      const bar = page.locator('[data-pml-republic-bar]');
      assert.equal(await bar.count(), active ? 1 : 0);
      if (active) {
        assert.equal(await bar.locator('a').getAttribute('href'),'http://127.0.0.1:8000/republic-day-offer');
        assert.ok(await bar.isVisible());
        const widths=await bar.evaluate(el=>{
          const viewport=document.documentElement.clientWidth;
          const rect=el.getBoundingClientRect();
          const content=el.scrollWidth;
          const visible=document.documentElement.scrollWidth;
          el.hidden=true;
          const baseline=document.documentElement.scrollWidth;
          el.hidden=false;
          return {viewport,left:rect.left,right:rect.right,content,client:el.clientWidth,visible,baseline};
        });
        assert.ok(widths.left>=-1 && widths.right<=widths.viewport+1 && widths.content<=widths.client+1,'banner itself overflows '+width+' '+JSON.stringify(widths));
        assert.ok(widths.visible<=Math.max(widths.viewport,widths.baseline)+1,'banner adds page overflow '+width+' '+JSON.stringify(widths));
        if(widths.baseline>widths.viewport+1) console.log('Existing page overflow with banner hidden at '+width+': '+JSON.stringify(widths));
        assert.ok((await bar.locator('button').boundingBox()).height >= 44);
      }
    }
    if (active) {
      await page.locator('[data-pml-republic-close]').focus();
      await page.keyboard.press('Enter');
      assert.equal(await page.locator('[data-pml-republic-bar]').isVisible(),false);
      await page.goto('http://127.0.0.1:8000/about');
      assert.equal(await page.locator('[data-pml-republic-bar]').isVisible(),false);
      await page.evaluate(()=>sessionStorage.removeItem('pml-republic-day-2027-dismissed'));
      await page.reload();
      assert.ok(await page.locator('[data-pml-republic-bar]').isVisible());
    }
    await page.goto('http://127.0.0.1:8000/login');
    assert.equal(await page.locator('[data-pml-republic-bar]').count(),0);
    await page.goto('http://127.0.0.1:8000/republic-day-offer');
    await page.locator('#faq details summary').first().click();
    assert.equal(await page.locator('#faq details').first().getAttribute('open'),'');
    console.log('Republic Day responsive layout, typography and privacy checks passed');

    const animated = await browser.newContext({reducedMotion:'no-preference', viewport:{width:1440,height:900}});
    await animated.route(/https?:\/\/(?!127\.0\.0\.1:8000\/)/, route => route.abort());
    const motionPage=await animated.newPage();
    await motionPage.goto('http://127.0.0.1:8000/republic-day-offer');
    const stage=motionPage.locator('[data-rd-stage]');
    assert.equal(await stage.evaluate(el=>getComputedStyle(el).animationName),'rd-card-arrive');
    const orbit=motionPage.locator('.rd-orbit');
    assert.equal(await orbit.evaluate(el=>getComputedStyle(el).animationName),'rd-orbit-sweep');
    // Actual pointer-driven tilt, not just a class or static CSS declaration.
    const bounds=await stage.boundingBox();
    await stage.dispatchEvent('pointermove',{pointerType:'mouse',clientX:bounds.x+bounds.width*.8,clientY:bounds.y+bounds.height*.3});
    const tilt=await motionPage.locator('[data-rd-glass]').evaluate(el=>parseFloat(el.style.getPropertyValue('--rd-ry')));
    assert.ok(tilt>0,'pointer must change glass tilt');
    await motionPage.locator('#benefits .rd-three > div').first().scrollIntoViewIfNeeded();
    await motionPage.waitForFunction(()=>document.querySelector('#benefits .rd-three > div').dataset.rdRevealed==='true');
    await motionPage.waitForFunction(()=>parseFloat(document.querySelector('.rd-hero').style.getPropertyValue('--rd-sunrise'))>.5);
    await animated.close();
    console.log('Republic Day entry motion, pointer tilt, scroll revelation and sunrise passed');
  } finally { await browser.close(); }
})().catch(e=>{console.error(e);process.exitCode=1;});
