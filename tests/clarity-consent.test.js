// Run: node tests/clarity-consent.test.js
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(new URL('../public/assets/cookie-consent.js', 'file://' + __filename), 'utf8');

function page({id = 'zwfpr5d7j5', ga = '', gtm = '', saved = {}, search = '', hash = '', referrer = '', trial = false, offer = true, trialSaved = false, pathname = '/insights', lead = '', duplicate = false} = {}) {
  const storage = new Map(Object.entries(saved));
  const tags = [], cookies = [], masks = [];
  const button = () => ({addEventListener(_, fn) { this.click = fn; }, focus() {}});
  const accept = button(), reject = button(), banner = {hidden: true};
  const script = {dataset: {clarityId:id, gaId:ga, gtmId:gtm, trialFunnel:trial?'1':'0', trialOffer:offer?'1':'0', trialSaved:trialSaved?'1':'0', lead}};
  const listeners = {};
  const form = {setAttribute(name,value) { masks.push([name,value]); }, addEventListener(name,fn) { listeners[name]=fn; }};
  class Element { constructor(marked, secret) { this.marked=marked; this.secret=secret; } matches(selector) {return selector==='[data-pml-trial-field]' && this.marked;} }
  const location = {origin:'https://papermuglab.com',hostname:'papermuglab.com',pathname:trial?'/web-hosting/spark-trial':pathname,search,hash, reload() { this.reloaded = true; }};
  const document = {
    referrer, title:'Insights',
    querySelector(selector) { return {'[data-cookie-consent]':banner,'[data-cookie-accept]':accept,'[data-cookie-reject]':reject,'script[data-ga-id]':script,'[data-pml-trial-form]':trial?form:null}[selector]; },
    querySelectorAll(selector) { return selector === 'form' ? [form] : []; },
    addEventListener(name,fn) { listeners['document:'+name]=fn; },
    createElement() { return {}; },
    head: {appendChild(tag) { tags.push(tag.src); }},
    get cookie() { return '_clck=abc; _clsk=def; pml_insight_reaction=keep'; },
    set cookie(value) { cookies.push(value); }
  };
  const window = {addEventListener() {}};
  const context = {document,window,location,URL,URLSearchParams,Element,sessionStorage:{getItem:key=>storage.get(key) || null,setItem:(key,value)=>storage.set(key,value),removeItem:key=>storage.delete(key)},setTimeout:()=>1,clearTimeout:()=>{}};
  vm.runInNewContext(source,context);
  if (duplicate) vm.runInNewContext(source,context);
  return {tags,cookies,masks,accept,reject,banner,window,location,storage,clickLink:(href)=>{const element=new Element(false,''); element.closest=selector=>selector==='a[href]'?{href,dataset:{},matches:()=>false,getAttribute:()=>href,hasAttribute:()=>false}:null;listeners['document:click']({target:element});},interact:(type='input',marked=true,secret='NeverSendPerson@example.test')=>listeners[type]?.({target:new Element(marked,secret)}),script};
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
p=page({saved:{pml_consent_v4:consent('accepted')},ga:'G-TEST'});
assert(p.tags.includes(tag));
assert(p.tags.includes('https://www.googletagmanager.com/gtag/js?id=G-TEST'));
p=page({saved:{pml_consent_v4:consent('rejected')}});
assert.deepEqual(p.tags,[]);
for (const options of [{id:''},{search:'?email=test@example.com'},{hash:'#private'},{referrer:'https://papermuglab.com/reset-password/token'}]) {
  p=page({...options,saved:{pml_consent_v4:consent('accepted')}});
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
p = page({id:'',ga:measurement,saved:{pml_consent_v4:consent('rejected')}});
assert.deepEqual(p.tags,[]);
console.log('GA4 property, single direct page view, consent, and GTM deduplication passed.');

const events = p => Array.from(p.window.dataLayer || []).filter(a=>a[0]==='event').map(a=>Array.from(a));
const count = (p,name)=>events(p).filter(a=>a[1]===name).length;
const approved = {pml_consent_v4:consent('accepted')};
p=page({trial:true,ga:measurement,gtm:'GTM-TEST',saved:{pml_consent_v3:consent('accepted')}});
assert.deepEqual(p.tags,[]);
assert.equal(p.storage.has('pml_consent_v3'),false);
p.interact();
assert.equal(count(p,'spark_trial_application_started'),0);
p.accept.click();
assert.deepEqual(p.tags,[googleTag]); // no GTM or Clarity in trial mode
assert.equal(count(p,'spark_trial_offer_viewed'),1);
assert.equal(count(p,'spark_trial_application_started'),0); // no replay of pre-consent activity
p.interact('input',false); // unmarked honeypot or security control
assert.equal(count(p,'spark_trial_application_started'),0);
p.interact('input',true);
p.interact('change',true);
p.interact('input',true,'Another Secret');
assert.equal(count(p,'spark_trial_application_started'),1);
assert.equal(count(p,'spark_trial_application_saved'),0);
const serialized=JSON.stringify(events(p));
assert(!serialized.includes('NeverSendPerson')&&!serialized.includes('Another Secret'));
p.reject.click();
p.interact('input',true);
assert.equal(count(p,'spark_trial_application_started'),1);
assert(p.window['ga-disable-'+measurement]);
p=page({trial:true,ga:measurement,saved:approved,search:'?utm_source=linkedin&utm_medium=organic_social&utm_campaign=spark_trial_2027'});
const offerEvent=events(p).find(a=>a[1]==='spark_trial_offer_viewed');
assert.equal(offerEvent[2].campaign_source,'linkedin');
assert.equal(offerEvent[2].pml_campaign,'spark_trial_2027');
assert.equal(offerEvent[2].page_location,'https://papermuglab.com/web-hosting/spark-trial');
const xCampaign='?utm_source=x&utm_medium=organic_social&utm_campaign=spark_trial_2027';
p=page({trial:true,ga:measurement,search:xCampaign});
assert.deepEqual(p.tags,[]);
p.interact();
assert.equal(count(p,'spark_trial_application_started'),0);
p.accept.click();
assert.equal(events(p).find(a=>a[1]==='spark_trial_offer_viewed')[2].campaign_source,'x');
p.interact('input',true,'DoNotTrackXFormValue');
assert.equal(events(p).find(a=>a[1]==='spark_trial_application_started')[2].campaign_source,'x');
assert(!JSON.stringify(events(p)).includes('DoNotTrackXFormValue'));
p=page({trial:true,ga:measurement,saved:approved,search:xCampaign,trialSaved:true});
assert.equal(count(p,'spark_trial_application_saved'),1);
assert.equal(events(p).find(a=>a[1]==='spark_trial_application_saved')[2].campaign_source,'x');
assert.equal(count(p,'spark_trial_offer_viewed'),0);
for (const search of [xCampaign+'&utm_source=linkedin',xCampaign.replace('organic_social','paid'),xCampaign.replace('spark_trial_2027','other')]) {
  p=page({trial:true,ga:measurement,saved:approved,search});
  assert.equal(events(p).find(a=>a[1]==='spark_trial_offer_viewed')[2].campaign_source,undefined);
}
const facebookCampaign='?utm_source=facebook&utm_medium=organic_social&utm_campaign=spark_trial_2027';
p=page({trial:true,ga:measurement,search:facebookCampaign});
assert.deepEqual(p.tags,[]);
p.interact();
assert.equal(count(p,'spark_trial_application_started'),0);
p.accept.click();
assert.equal(events(p).find(a=>a[1]==='spark_trial_offer_viewed')[2].campaign_source,'facebook');
p.interact('input',true,'DoNotTrackFacebookFormValue');
assert.equal(events(p).find(a=>a[1]==='spark_trial_application_started')[2].campaign_source,'facebook');
assert(!JSON.stringify(events(p)).includes('DoNotTrackFacebookFormValue'));
p=page({trial:true,ga:measurement,saved:approved,search:facebookCampaign,trialSaved:true});
assert.equal(count(p,'spark_trial_application_saved'),1);
assert.equal(events(p).find(a=>a[1]==='spark_trial_application_saved')[2].campaign_source,'facebook');
assert.equal(count(p,'spark_trial_offer_viewed'),0);
for (const search of [facebookCampaign+'&utm_source=linkedin',facebookCampaign.replace('organic_social','paid'),facebookCampaign.replace('spark_trial_2027','other')]) {
  p=page({trial:true,ga:measurement,saved:approved,search});
  assert.equal(events(p).find(a=>a[1]==='spark_trial_offer_viewed')[2].campaign_source,undefined);
}
p=page({trial:true,ga:measurement,saved:approved,search:'?utm_source=private@example.test&utm_medium=organic_social&utm_campaign=spark_trial_2027'});
assert(!JSON.stringify(events(p)).includes('private@example.test'));
assert.equal(events(p).find(a=>a[1]==='spark_trial_offer_viewed')[2].campaign_source,undefined);
p=page({trial:true,ga:measurement,saved:approved,offer:false});
assert.equal(count(p,'spark_trial_offer_viewed'),0);
p=page({trial:true,ga:measurement,saved:approved,trialSaved:true});
assert.equal(count(p,'spark_trial_application_saved'),1);
assert.equal(count(p,'spark_trial_offer_viewed'),0);
assert.equal(p.script.dataset.trialSaved,undefined);
p.accept.click();
assert.equal(count(p,'spark_trial_application_saved'),1);
p=page({trial:true,ga:measurement,trialSaved:true});
p.accept.click();
assert.equal(count(p,'spark_trial_application_saved'),0); // no retroactive conversion on new consent
p=page({trial:true,ga:measurement,saved:{pml_consent_v4:consent('rejected')},trialSaved:true});
assert.deepEqual(p.tags,[]);
p.accept.click();
assert.equal(count(p,'spark_trial_application_saved'),0);
p=page({trial:true,ga:measurement,saved:approved,trialSaved:false});
assert.equal(count(p,'spark_trial_application_saved'),0); // refresh/invalid page: no marker
p=page({trial:false,ga:measurement,saved:approved});
p.window.pmlTrack('spark_trial_application_saved','spark_trial');
assert.equal(count(p,'spark_trial_application_saved'),0);
console.log('Spark trial consent refresh, allowlisted campaign, no PII/GTM/Clarity, offer/start/saved and deduplication passed.');


const gtmContainer = 'GTM-WTGDZMPV';
p=page({id:'',ga:measurement,gtm:gtmContainer,duplicate:true,pathname:'/web-hosting',search:'?email=private@example.test'});
p.clickLink('https://papermuglab.com/checkout/1');
assert.deepEqual(p.tags,[]);
p.accept.click();
p.accept.click();
assert.deepEqual(p.tags,['https://www.googletagmanager.com/gtm.js?id='+gtmContainer]);
const dl = name => p.window.dataLayer.filter(e=>e.event===name);
assert.equal(dl('pml_analytics_consent').length,1);
assert.equal(dl('pml_hosting_page_view').length,1);
assert.equal(dl('pml_hosting_page_view')[0].pml_category,'shared_hosting');
p.clickLink('https://papermuglab.com/checkout/1?email=private@example.test');
p.clickLink('https://papermuglab.com/checkout/1');
p.clickLink('https://papermuglab.com/checkout/2');
assert.deepEqual(Array.from(dl('pml_hosting_plan_click'),e=>e.pml_plan_id),['1','2']);
p.clickLink('https://external.example/checkout/3');
p.window.pmlTrack('hosting_plan_click','not-allowed','private@example.test');
assert.equal(dl('pml_hosting_plan_click').length,2);
assert(!JSON.stringify(p.window.dataLayer).includes('private@example.test'));
p.reject.click();
p.clickLink('https://papermuglab.com/checkout/3');
assert.equal(dl('pml_hosting_plan_click').length,2);
p=page({id:'',ga:measurement,gtm:gtmContainer,pathname:'/cloud',lead:'cloud'});
p.accept.click();
assert.equal(dl('pml_generate_lead').length,0); // no retroactive conversion
p=page({id:'',ga:measurement,gtm:gtmContainer,pathname:'/cloud',lead:'cloud',saved:approved});
assert.equal(dl('pml_generate_lead').length,1);
p.accept.click();
assert.equal(dl('pml_generate_lead').length,1);
p=page({id:'',ga:measurement,gtm:'invalid',pathname:'/web-hosting',saved:approved});
assert.deepEqual(p.tags,[googleTag]);
assert.equal(count(p,'hosting_page_view'),1);
p=page({id:'',ga:'',gtm:gtmContainer,saved:approved});
assert.deepEqual(p.tags,[]);
console.log('Hosting GTM conversion signals, plan IDs, no PII/replay, revocation and fallback passed.');
