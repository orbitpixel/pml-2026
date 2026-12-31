(() => {
  // Shared layout and partial must not initialize analytics twice.
  if (window.pmlConsentInitialized) return;
  window.pmlConsentInitialized = true;
  const key = 'pml_consent_v4';
  const lifetime = 24 * 60 * 60 * 1000;
  const banner = document.querySelector('[data-cookie-consent]');
  const accept = document.querySelector('[data-cookie-accept]');
  const reject = document.querySelector('[data-cookie-reject]');
  const script = document.querySelector('script[data-ga-id]');
  const isTrial = script?.dataset.trialFunnel === '1';
  const trialOffer = isTrial && script?.dataset.trialOffer === '1';
  const trialWasSaved = isTrial && script?.dataset.trialSaved === '1';
  const ga = /^G-[A-Z0-9]+$/.test(script?.dataset.gaId || '') ? script.dataset.gaId : '';
  // No arbitrary tag manager container or session recording on the application page.
  const gtm = !isTrial && ga && /^GTM-[A-Z0-9]+$/.test(script?.dataset.gtmId || '') ? script.dataset.gtmId : '';
  const clarityId = isTrial ? '' : script?.dataset.clarityId || '';
  let choice = null;
  let timer;
  let loaded = false;
  let clarityLoaded = false;
  const read = () => {
    try {
      const value = JSON.parse(sessionStorage.getItem(key));
      return value && ['accepted', 'rejected'].includes(value.choice) &&
        Number.isFinite(value.until) && value.until > Date.now() &&
        value.until <= Date.now() + lifetime ? value : null;
    } catch { return null; }
  };
  const clearCookies = () => {
    const names = document.cookie.split(';').map(c => c.split('=')[0].trim())
      .filter(n => /^(pml_cookie_consent|_ga(?:_.*)?|_gid|_gat(?:_.*)?|_gcl_.*|_clck|_clsk)$/.test(n));
    const parts = location.hostname.split('.');
    for (const name of names) {
      const base = name + '=; Path=/; Max-Age=0; SameSite=Lax';
      document.cookie = base;
      for (let i = 0; i < parts.length - 1; i++) document.cookie = base + '; Domain=' + parts.slice(i).join('.');
    }
  };
  const stop = () => {
    if (ga) window['ga-disable-' + ga] = true;
    if (loaded && window.gtag) window.gtag('consent', 'update', {
      analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied'
    });
    if (clarityLoaded && typeof window.clarity === 'function') {
      window.clarity('consentv2', {ad_Storage:'denied',analytics_Storage:'denied'});
    }
    clearCookies();
  };
  const loadClarity = () => {
    // Only the server-approved anonymous public pages, without query or fragment data.
    if (clarityLoaded || !/^[a-z0-9]+$/i.test(clarityId) || location.search || location.hash ||
        choice?.choice !== 'accepted' || choice.until <= Date.now()) return;
    // Avoid recording private or query-bearing referrers from our own site.
    try {
      if (document.referrer) {
        const ref = new URL(document.referrer);
        if (ref.origin === location.origin && (ref.search || ref.hash ||
            /\/(admin|account|checkout|pay|payment|auth|login|register|forgot-password|reset-password|report-issue|lets-discuss|support|tools)(\/|$)/.test(ref.pathname))) return;
      }
    } catch { return; }
    clarityLoaded = true;
    // Mask form content present in the DOM before loading the tag.
    document.querySelectorAll('form').forEach(form => form.setAttribute('data-clarity-mask','True'));
    window.clarity = window.clarity || function () { (window.clarity.q = window.clarity.q || []).push(arguments); };
    window.clarity('consentv2', {ad_Storage:'denied',analytics_Storage:'granted'});
    const tag = document.createElement('script');
    tag.async = true;
    tag.src = 'https://www.clarity.ms/tag/' + encodeURIComponent(clarityId);
    document.head.appendChild(tag);
  };
  const campaignParams = () => {
    const path = location.pathname.replace(/\/$/, '');
    const params = new URLSearchParams(location.search);
    const name = params.get('utm_campaign');
    if (isTrial && path.endsWith('/republic-day-offer')) {
      const fixed = {pml_campaign:'spark_republic_day_2027',campaign_name:'spark_republic_day_2027'};
      const source = params.get('utm_source');
      if (params.getAll('utm_campaign').length !== 1 || params.getAll('utm_source').length !== 1 ||
          params.getAll('utm_medium').length !== 1 || name !== 'spark_republic_day_2027' ||
          !['instagram','facebook','linkedin','x'].includes(source) || params.get('utm_medium') !== 'organic_social') return fixed;
      return {...fixed,campaign_source:source,campaign_medium:'organic_social'};
    }
    if (isTrial && path.endsWith('/web-hosting/spark-trial')) {
      const source = params.get('utm_source');
      if (params.getAll('utm_campaign').length !== 1 || params.getAll('utm_source').length !== 1 ||
          params.getAll('utm_medium').length !== 1 || name !== 'spark_trial_2027' ||
          !['instagram','facebook','linkedin','x'].includes(source) || params.get('utm_medium') !== 'organic_social') return {};
      return {pml_campaign:name,campaign_name:name,campaign_source:source,campaign_medium:'organic_social'};
    }
    if (!path.endsWith('/web-hosting/starter-hosting') && !path.endsWith('/lets-discuss')) return {};
    const known = ['spark_christmas_2026','spark_newyear_2027','spark_republic_day_2027','spark_valentines_2027','spark_womens_day_2027','spark_financial_year_2027'];
    if (params.getAll('utm_campaign').length !== 1 || params.getAll('utm_source').length !== 1 ||
        params.getAll('utm_medium').length !== 1 || !known.includes(name) ||
        params.get('utm_source') !== 'instagram' || params.get('utm_medium') !== 'organic_social') return {};
    return {pml_campaign:name,campaign_name:name,campaign_source:'instagram',campaign_medium:'organic_social'};
  };
  const load = () => {
    loadClarity();
    if (loaded || (!ga && !gtm) || choice?.choice !== 'accepted' || choice.until <= Date.now()) return;
    loaded = true;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    if (ga) window['ga-disable-' + ga] = false;
    window.gtag('consent', 'default', {analytics_storage:'denied',ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied'});
    window.gtag('consent', 'update', {analytics_storage:'granted',ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied'});
    const page = {page_title:document.title,page_location:location.origin+location.pathname,page_path:location.pathname,page_referrer:safeReferrer(),...campaignParams()};
    const tag = document.createElement('script');
    tag.async = true;
    if (gtm) {
      // Configure GA4 in the GTM container, not a second direct Google tag.
      window.dataLayer.push({'gtm.start':Date.now(),event:'gtm.js'});
      window.dataLayer.push({...page,event:'pml_analytics_consent',cookie_expires:0,cookie_update:false,allow_google_signals:false,allow_ad_personalization_signals:false});
      tag.src = 'https://www.googletagmanager.com/gtm.js?id='+encodeURIComponent(gtm);
    } else {
      window.gtag('js',new Date());
      window.gtag('config',ga,{...page,cookie_expires:0,cookie_update:false,allow_google_signals:false,allow_ad_personalization_signals:false,send_page_view:false});
      window.gtag('event','page_view',page);
      tag.src = 'https://www.googletagmanager.com/gtag/js?id='+encodeURIComponent(ga);
    }
    document.head.appendChild(tag);
    const lead = script.dataset.lead;
    delete script.dataset.lead;
    if (isTrial) {
      const saved = script.dataset.trialSaved === '1';
      delete script.dataset.trialSaved;
      if (saved) window.pmlTrack('spark_trial_application_saved','spark_trial');
      else if (trialOffer && !trialWasSaved) window.pmlTrack('spark_trial_offer_viewed','spark_trial');
    } else {
      if (lead) window.pmlTrack('generate_lead',lead);
      const category = hostingCategory();
      if (category) window.pmlTrack('hosting_page_view',category);
    }
  };
  // Only fixed event names and enumerated values are accepted; never forward form data.
  const hostingCategory = () => {
    const path = location.pathname.replace(/\/$/, '');
    if (/\/web-hosting(?:\/[^/]+)?$/.test(path)) return 'shared_hosting';
    if (path.endsWith('/cloud')) return 'cloud';
    if (path.endsWith('/dedicated-server')) return 'dedicated_server';
    if (path.endsWith('/paas')) return 'paas';
    return '';
  };
  const allowed = {
    hosting_page_view: ['shared_hosting','cloud','dedicated_server','paas'],
    hosting_plan_click: ['shared_hosting'],
    hosting_cta_click: ['compare'],
    hosting_enquiry_click: ['cloud','dedicated_server'],
    generate_lead: ['cloud','dedicated_server','partner','project'],
    spark_trial_offer_viewed: ['spark_trial'],
    spark_trial_application_started: ['spark_trial'],
    spark_trial_application_saved: ['spark_trial'],
    tool_usage: ['dns-lookup','ssl-checker','meta-tag-checker','json-formatter'],
    article_to_service_click: ['hosting','cloud','development','maintenance','other'],
    contact_click: ['contact_page','email','phone'],
    article_share_click: ['x','linkedin','instagram','email']
  };
  const recent = new Map();
  window.pmlTrack = (name, category, planId = '') => {
    if (!loaded || choice?.choice !== 'accepted' || choice.until <= Date.now() ||
        !Object.hasOwn(allowed,name) || !allowed[name].includes(category) ||
        (name.startsWith('spark_trial_') !== isTrial)) return;
    // The only extra dimension is the public catalog ID, never customer/order IDs.
    const publicPlanId = name === 'hosting_plan_click' && typeof planId === 'string' && /^[1-9][0-9]{0,8}$/.test(planId) ? planId : '';
    const signature = name + ':' + category + ':' + publicPlanId;
    const now = Date.now();
    if (now - (recent.get(signature) || 0) < 1000) return;
    recent.set(signature, now);
    const params = {pml_category:category,...(publicPlanId ? {pml_plan_id:publicPlanId} : {}),page_location:location.origin+location.pathname,page_referrer:safeReferrer(),...campaignParams()};
    if (gtm) window.dataLayer.push({event:'pml_'+name,...params});
    else window.gtag('event',name,params);
  };
  const safeReferrer = () => {
    try { return document.referrer ? new URL(document.referrer).origin : ''; } catch { return ''; }
  };
  // Only the first actual input/change of an explicitly marked trial field in this
  // document counts as a start. Do not read, serialize or send the field value/name.
  const trialForm = trialOffer && !trialWasSaved ? document.querySelector('[data-pml-trial-form]') : null;
  let trialStarted = false;
  const startTrial = event => {
    if (trialStarted || !loaded || choice?.choice !== 'accepted' || choice.until <= Date.now() ||
        !(event.target instanceof Element) || !event.target.matches('[data-pml-trial-field]')) return;
    trialStarted = true;
    window.pmlTrack('spark_trial_application_started','spark_trial');
  };
  trialForm?.addEventListener('input',startTrial);
  trialForm?.addEventListener('change',startTrial);
  document.addEventListener('click', event => {
    if (isTrial || !(event.target instanceof Element)) return;
    const enquiry = event.target.closest('button[data-cl-plan],button[data-ds-plan]');
    if (enquiry) {
      window.pmlTrack('hosting_enquiry_click', enquiry.hasAttribute('data-cl-plan') ? 'cloud' : 'dedicated_server');
      return;
    }
    const link = event.target.closest('a[href]');
    if (!link) return;
    if (link.dataset.pmlHostingCta === 'compare') { window.pmlTrack('hosting_cta_click','compare'); return; }
    if (link.matches('.insight-share-action')) { window.pmlTrack('article_share_click',link.dataset.platform); return; }
    const href = link.getAttribute('href') || '';
    if (href.startsWith('mailto:')) { window.pmlTrack('contact_click','email'); return; }
    if (href.startsWith('tel:')) { window.pmlTrack('contact_click','phone'); return; }
    const target = new URL(link.href,location.href);
    if (target.origin !== location.origin) return;
    const path = target.pathname.replace(/\/$/,'');
    const plan = path.match(/\/checkout\/([1-9][0-9]{0,8})$/);
    if (plan) window.pmlTrack('hosting_plan_click','shared_hosting',plan[1]);
    else if (path.endsWith('/lets-discuss')) window.pmlTrack('contact_click','contact_page');
    else if (link.hasAttribute('data-pml-service')) window.pmlTrack('article_to_service_click',link.dataset.pmlService);
  });
  const expire = () => {
    if (!choice || choice.until > Date.now()) return;
    choice = null;
    try { sessionStorage.removeItem(key); } catch {}
    stop();
    if (loaded || clarityLoaded) location.reload();
    else if (banner) banner.hidden = false;
  };
  const arm = () => {
    clearTimeout(timer);
    if (choice) timer = setTimeout(expire, Math.max(0,choice.until-Date.now()));
  };
  const select = (accepted) => {
    choice = {choice:accepted?'accepted':'rejected',until:Date.now()+lifetime};
    try { sessionStorage.setItem(key,JSON.stringify(choice)); } catch {}
    if (banner) banner.hidden = true;
    arm();
    if (accepted) load();
    else { delete script.dataset.lead; delete script.dataset.trialSaved; stop(); if (loaded || clarityLoaded) location.reload(); }
  };
  if (!banner || !accept || !reject) return;
  accept.addEventListener('click',()=>select(true));
  reject.addEventListener('click',()=>select(false));
  document.querySelectorAll('[data-cookie-settings]').forEach(b=>b.addEventListener('click',()=>{banner.hidden=false;accept.focus();}));
  document.addEventListener('visibilitychange',expire);
  window.addEventListener('pageshow',expire);
  // New trial analytics scope requires fresh consent; do not reuse obsolete versions.
  try { sessionStorage.removeItem('pml_consent_v2'); sessionStorage.removeItem('pml_consent_v3'); } catch {}
  choice = read();
  // No retroactive application event if analytics consent was absent or rejected
  // on entry to the saved confirmation page.
  if (choice?.choice !== 'accepted') {
    delete script.dataset.trialSaved;
    delete script.dataset.lead;
  }
  // Remove obsolete persistent consent; never use it to authorize tracking.
  document.cookie = 'pml_cookie_consent=; Path=/; Max-Age=0; SameSite=Lax';
  if (choice?.choice === 'accepted') load();
  else { stop(); if (!choice) banner.hidden=false; }
  arm();
})();

