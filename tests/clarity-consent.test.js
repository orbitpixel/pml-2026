// Run: node tests/clarity-consent.test.js
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(new URL('../public/assets/cookie-consent.js', 'file://' + __filename), 'utf8');

function page({id = 'zwfpr5d7j5', ga = '', gtm = '', saved = {}, search = '', hash = '', referrer = ''} = {}) {
  const storage = new Map(Object.entries(saved));
  const tags = [], cookies = [], masks = [];
  const button = () => ({addEventListener(_, fn) { this.click = fn; }, focus() {}});
  const accept = button(), reject = button(), banner = {hidden: true};
  const script = {dataset: {clarityId:id, gaId:ga, gtmId:gtm}};
  const form = {setAttribute(name,value) { masks.push([name,value]); }};
  const location = {origin:'https://papermuglab.com',hostname:'papermuglab.com',pathname:'/insights',search,hash, reload() { this.reloaded = true; }};
  const document = {
    referrer, title:'Insights',
    querySelector(selector) { return {'[data-cookie-consent]':banner,'[data-cookie-accept]':accept,'[data-cookie-reject]':reject,'script[data-ga-id]':script}[selector]; },
    querySelectorAll(selector) { return selector === 'form' ? [form] : []; },
    addEventListener() {},
    createElement() { return {}; },
    head: {appendChild(tag) { tags.push(tag.src); }},
    get cookie() { return '_clck=abc; _clsk=def; pml_insight_reaction=keep'; },
    set cookie(value) { cookies.push(value); }
  };
  const window = {addEventListener() {}};
  const context = {document,window,location,URL,sessionStorage:{getItem:key=>storage.get(key) || null,setItem:(key,value)=>storage.set(key,value),removeItem:key=>storage.delete(key)},setTimeout:()=>1,clearTimeout:()=>{}};
  vm.runInNewContext(source,context);
  return {tags,cookies,masks,accept,reject,banner,window,location,storage};
}
const tag = 'https://www.clarity.ms/tag/zwfpr5d7j5';
const consent = choice => JSON.stringify({choice,until:Date.now()+60000});
const signals = p => Array.from(p.window.clarity.q, args=>[args[0],args[1].analytics_Storage,args[1].ad_Storage]);
let p=page();
assert.deepEqual(p.tags,[]);
assert.equal(p.banner.hidden,false);
p.accept.click();
assert.deepEqual(p.tags,[tag]);
assert.deepEqual(signals(p),[['consentv2','granted','denied']]);
assert.deepEqual(p.masks,[['data-clarity-mask','True']]);
p.accept.click();
assert.deepEqual(p.tags,[tag]);
p.reject.click();
assert.deepEqual(signals(p).slice(-1),[['consentv2','denied','denied']]);
assert.equal(p.location.reloaded,true);
assert(p.cookies.some(c=>c.startsWith('_clck=;')));
assert(p.cookies.some(c=>c.startsWith('_clsk=;')));
assert(!p.cookies.some(c=>c.startsWith('pml_insight_reaction=')));
p=page({saved:{pml_consent_v2:consent('accepted')}});
assert.deepEqual(p.tags,[]);
assert.equal(p.storage.has('pml_consent_v2'),false);
p=page({saved:{pml_consent_v3:consent('accepted')},ga:'G-TEST'});
assert(p.tags.includes(tag));
assert(p.tags.includes('https://www.googletagmanager.com/gtag/js?id=G-TEST'));
p=page({saved:{pml_consent_v3:consent('rejected')}});
assert.deepEqual(p.tags,[]);
for (const options of [{id:''},{search:'?email=test@example.com'},{hash:'#private'},{referrer:'https://papermuglab.com/reset-password/token'}]) {
  p=page({...options,saved:{pml_consent_v3:consent('accepted')}});
  assert.deepEqual(p.tags,[]);
}
console.log('Clarity consent, revocation, deduplication, old-consent reset, GA4 and privacy gates passed.');

const measurement = 'G-1L6296CN7E';
const googleTag = 'https://www.googletagmanager.com/gtag/js?id=' + measurement;
p = page({id:'',ga:measurement});
assert.deepEqual(p.tags,[]);
p.accept.click();
p.accept.click();
assert.deepEqual(p.tags,[googleTag]);
const googleCommands = Array.from(p.window.dataLayer, args=>Array.from(args));
assert.equal(googleCommands.filter(a=>a[0]==='config' && a[1]===measurement).length,1);
assert.equal(googleCommands.find(a=>a[0]==='config')[2].send_page_view,false);
assert.equal(googleCommands.filter(a=>a[0]==='event' && a[1]==='page_view').length,1);
p.reject.click();
assert.equal(p.window['ga-disable-'+measurement],true);
assert.equal(p.location.reloaded,true);
p = page({id:'',ga:measurement,gtm:'GTM-TEST'});
p.accept.click();
assert.deepEqual(p.tags,['https://www.googletagmanager.com/gtm.js?id=GTM-TEST']);
assert.equal(p.window.dataLayer.filter(a=>a.event==='pml_analytics_consent').length,1);
p = page({id:'',ga:measurement,saved:{pml_consent_v3:consent('rejected')}});
assert.deepEqual(p.tags,[]);
console.log('GA4 property, single direct page view, consent, and GTM deduplication passed.');
