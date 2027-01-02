const assert = require('node:assert/strict');
const {chromium} = require('playwright');
const base = process.env.APP_URL || 'http://127.0.0.1:8000';
const paths = ['/web-hosting','/web-hosting/wordpress-hosting','/web-hosting/starter-hosting','/web-hosting/small-business-hosting','/web-hosting/php-hosting','/web-hosting/startup-hosting','/cloud','/dedicated-server'];
(async () => {
  const browser = await chromium.launch({headless:true});
  try {
    const context = await browser.newContext({viewport:{width:1440,height:900}});
    const page = await context.newPage();
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    const titles = new Set(), descriptions = new Set(), headings = new Set();
    const sitemap = await (await context.request.get(base+'/sitemap.xml')).text();
    const robots = await (await context.request.get(base+'/robots.txt')).text();
    assert.match(robots,/Allow: \/\s/);
    for (const path of paths) {
      assert.ok(sitemap.includes(base+path+'</loc>'),path+' sitemap');
      const response = await page.goto(base+path,{waitUntil:'domcontentloaded'});
      assert.equal(response.status(),200,path);
      const root = page.locator('.pml-hosting-v2');
      assert.equal(await root.count(),1,path);
      const h1 = root.locator('h1');
      assert.equal(await h1.count(),1,path+' H1');
      titles.add(await page.title()); headings.add(await h1.innerText());
      const description = await page.locator('meta[name=description]').getAttribute('content');
      assert.ok(description && description.length <= 165,path+' description length');
      descriptions.add(description);
      assert.equal(await page.locator('link[rel=canonical]').getAttribute('href'),base+path);
      assert.match(await page.locator('meta[name=robots]').getAttribute('content'),/index, follow/);
      assert.equal(await page.locator('meta[property="og:image"]').getAttribute('content'),base+'/assets/pml-social.png');
      const graph=JSON.parse(await page.locator('script[type="application/ld+json"]').first().textContent())['@graph'];
      assert.ok(graph.some(node=>node['@type']==='Service'));
      assert.ok(graph.some(node=>node['@type']==='BreadcrumbList'));
      assert.ok(await root.locator('details summary').count()>0,path+' FAQ');
      const reject=page.locator('[data-cookie-reject]');
      if (await reject.isVisible()) await reject.click();
      for (const width of [360,390,768,1024,1440]) {
        await page.setViewportSize({width,height:900});
        const art=root.locator('.pml-hero-art,.cl-art,.ds-rack').first();
        assert.equal(await art.count(),1,path+' decorative art exists');
        assert.equal(await art.evaluate(el=>getComputedStyle(el).display)==='none',width<=767,path+' mobile-only art '+width);
        const dimensions = await root.evaluate(el => {
          const container = el.closest('.site-main.container');
          const style = getComputedStyle(container);
          const box = container.getBoundingClientRect();
          const page = el.getBoundingClientRect();
          const left = parseFloat(style.paddingLeft);
          const right = parseFloat(style.paddingRight);
          return {width:page.width, expectedWidth:container.clientWidth-left-right,
            left:page.left, expectedLeft:box.left+container.clientLeft+left,
            scroll:el.scrollWidth,client:el.clientWidth};
        });
        assert.ok(Math.abs(dimensions.width-dimensions.expectedWidth)<=1, path+' brand container width '+width+' '+JSON.stringify(dimensions));
        assert.ok(Math.abs(dimensions.left-dimensions.expectedLeft)<=1, path+' brand gutter alignment '+width);
        assert.ok(dimensions.scroll<=dimensions.client+2,path+' content overflows at '+width+'px: '+JSON.stringify(dimensions));
      }
      if (path.startsWith('/web-hosting')) {
        assert.ok(await root.locator('a[href*="/checkout/"]').count()>0,path+' checkout');
      }
      if (path==='/web-hosting/starter-hosting') {
        assert.match(await h1.innerText(),/₹500/);
        assert.equal(await root.locator('a[href*="/checkout/"]').count(),1);
      }
      for (const [route,prefix] of [['/cloud','cl'],['/dedicated-server','ds']]) {
        if(path!==route) continue;
        const button=root.locator('button[data-'+prefix+'-plan]').first();
        await button.click();
        const dialog=root.locator('#'+prefix+'-enquiry');
        assert.ok(await dialog.evaluate(el=>el.open),path+' open');
        assert.ok(await dialog.locator('input[name=plan]').inputValue(),path+' selected plan');
        assert.equal(await dialog.locator('form').getAttribute('method'),'post');
        await page.keyboard.press('Escape');
        assert.equal(await dialog.evaluate(el=>el.open),false,path+' close');
      }
      console.log('PASS '+path+' (five viewports, metadata and key controls)');
    }
    // Trial uses the existing site shell, but an isolated privacy-aware application form.
    const trialPath='/web-hosting/spark-trial';
    assert.ok(sitemap.includes(base+trialPath+'</loc>'),'Spark trial sitemap');
    assert.equal((await page.goto(base+trialPath,{waitUntil:'domcontentloaded'})).status(),200);
    const trial=page.locator('.spark-trial-page');
    assert.equal(await trial.locator('h1').count(),1);
    assert.match(await trial.locator('h1').innerText(),/15 days free/i);
    assert.match(await trial.locator('h1').innerText(),/web hosting trial in India/i);
    assert.match(await trial.locator('.spark-trial-price-card').innerText(),/₹500/);
    assert.equal(await page.locator('link[rel=canonical]').getAttribute('href'),base+trialPath);
    const form=trial.locator('form');
    assert.equal(await form.getAttribute('method'),'post');
    assert.equal(await form.locator('input[name="_csrf"]').count(),1);
    assert.equal(await form.locator('input[name="agreement"][required]').count(),1);
    assert.equal(await form.locator('input[type="file"], input[name="aadhaar"], input[name="pan"]').count(),0);
    assert.equal(await form.locator('a[href*="/terms-and-conditions"]').count(),1);
    assert.equal(await form.locator('a[href*="/privacy-policy"]').count(),1);
    for (const width of [360,390,768,1024,1440]) {
      await page.setViewportSize({width,height:900});
      const size=await trial.evaluate(el=>({scroll:el.scrollWidth,client:el.clientWidth}));
      assert.ok(size.scroll<=size.client+2,'Spark trial content overflow at '+width+'px '+JSON.stringify(size));
    }
    // Campaign source is visible/editable; unknown raw values are never echoed or stored.
    await page.goto(base+trialPath+'?utm_source=linkedin&utm_medium=organic_social&utm_campaign=spark_trial_2027',{waitUntil:'domcontentloaded'});
    assert.equal(await form.locator('select[name=source]').inputValue(),'linkedin');
    assert.equal(await page.locator('link[rel=canonical]').getAttribute('href'),base+trialPath);
    const xCampaign='?utm_source=x&utm_medium=organic_social&utm_campaign=spark_trial_2027';
    await page.goto(base+trialPath+xCampaign+'&private=ignored@example.test',{waitUntil:'domcontentloaded'});
    assert.equal(await form.locator('select[name=source]').inputValue(),'x');
    assert.equal(await form.getAttribute('action'),base+trialPath+xCampaign);
    assert.equal(await page.locator('link[rel=canonical]').getAttribute('href'),base+trialPath);
    await page.goto(base+trialPath+xCampaign+'&utm_source=linkedin',{waitUntil:'domcontentloaded'});
    assert.equal(await form.locator('select[name=source]').inputValue(),'');
    await page.goto(base+trialPath+xCampaign.replace('organic_social','other'),{waitUntil:'domcontentloaded'});
    assert.equal(await form.locator('select[name=source]').inputValue(),'');
    const facebookCampaign='?utm_source=facebook&utm_medium=organic_social&utm_campaign=spark_trial_2027';
    await page.goto(base+trialPath+facebookCampaign+'&private=ignored@example.test',{waitUntil:'domcontentloaded'});
    assert.equal(await form.locator('select[name=source]').inputValue(),'facebook');
    assert.equal(await form.getAttribute('action'),base+trialPath+facebookCampaign);
    assert.equal(await page.locator('link[rel=canonical]').getAttribute('href'),base+trialPath);
    await form.locator('select[name=source]').selectOption('instagram');
    assert.equal(await form.locator('select[name=source]').inputValue(),'instagram');
    await page.goto(base+trialPath+facebookCampaign+'&utm_source=linkedin',{waitUntil:'domcontentloaded'});
    assert.equal(await form.locator('select[name=source]').inputValue(),'');
    await page.goto(base+trialPath+facebookCampaign.replace('organic_social','other'),{waitUntil:'domcontentloaded'});
    assert.equal(await form.locator('select[name=source]').inputValue(),'');
    await page.goto(base+trialPath+'?utm_source=unknown@example.test&utm_medium=organic_social&utm_campaign=spark_trial_2027',{waitUntil:'domcontentloaded'});
    assert.equal(await form.locator('select[name=source]').inputValue(),'');
    // Use only an invalid submission within the CI instance (no real notifications).
    const csrf=await form.locator('input[name="_csrf"]').getAttribute('value');
    const invalid=await context.request.post(base+trialPath,{form:{_csrf:csrf,name:'',email:'invalid',website:''},maxRedirects:0});
    assert.equal(invalid.status(),302);
    assert.match(invalid.headers()['location'],/spark-trial/);
    await page.goto(base+trialPath,{waitUntil:'domcontentloaded'});
    assert.match(await trial.innerText(),/Enter your name/);
    assert.match(await trial.innerText(),/Please confirm the trial conditions/);
    assert.equal(await trial.locator('input[name="agreement"]').isChecked(),false);
    // Privacy logic consumes/removes the marker when consent is denied, so either 0 or null is expected.
    assert.notEqual(await page.locator('script[data-ga-id]').getAttribute('data-trial-saved'),'1'); // invalid cannot become a saved conversion
    assert.equal(await page.locator('script[data-ga-id]').getAttribute('data-trial-funnel'),'1');
    assert.equal(await page.locator('script[data-ga-id]').getAttribute('data-clarity-id'),'');
    assert.equal(await page.locator('script[data-ga-id]').getAttribute('data-gtm-id'),'');
    console.log('PASS Spark trial page (five viewports, privacy, form validation)');
    // The existing Products route lists the newest built product first.
    assert.equal((await page.goto(base+'/work',{waitUntil:'domcontentloaded'})).status(),200);
    const products=page.locator('.work-projects > article');
    assert.equal(await products.count(),5);
    assert.equal(await products.first().locator('h2').innerText(),'LaundryPro');
    assert.equal(await products.nth(1).locator('h2').innerText(),'SupSub');
    assert.equal(await products.locator('.badge').count(),1);
    assert.equal(await products.first().locator('.badge').innerText(),'Latest product built');
    assert.match(await page.locator('meta[name=description]').getAttribute('content'),/LaundryPro/);
    for (const width of [360,390,768,1024,1440]) {
      await page.setViewportSize({width,height:900});
      const card=await products.first().evaluate(el=>({scroll:el.scrollWidth,client:el.clientWidth}));
      assert.ok(card.scroll<=card.client+2,'LaundryPro card overflow at '+width+'px');
      assert.ok(await products.first().locator('.badge').isVisible());
    }
    console.log('PASS Products page (latest LaundryPro, five viewports)');
    assert.equal(titles.size,8); assert.equal(headings.size,8); assert.equal(descriptions.size,8);
    assert.deepEqual(errors,[]);
  } finally { await browser.close(); }
})().catch(error=>{console.error(error);process.exitCode=1;});
