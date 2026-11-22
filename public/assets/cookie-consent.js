(() => {
  const consentCookie = 'pml_cookie_consent';
  const consentLifetime = 60 * 60 * 24 * 180;
  const banner = document.querySelector('[data-cookie-consent]');
  const acceptButton = document.querySelector('[data-cookie-accept]');
  const rejectButton = document.querySelector('[data-cookie-reject]');
  const settingsButtons = document.querySelectorAll('[data-cookie-settings]');
  const script = document.querySelector('script[data-ga-id]');
  const analyticsId = script?.dataset.gaId || '';

  const getCookie = (name) => {
    const prefix = `${name}=`;
    const entry = document.cookie.split('; ').find((cookie) => cookie.startsWith(prefix));
    return entry ? entry.slice(prefix.length) : '';
  };

  const cookieAttributes = () => `Path=/; Max-Age=${consentLifetime}; SameSite=Lax${location.protocol === 'https:' ? '; Secure' : ''}`;

  const removeAnalyticsCookies = () => {
    const secure = location.protocol === 'https:' ? '; Secure' : '';
    document.cookie.split(';').forEach((entry) => {
      const name = entry.split('=')[0].trim();
      if (name === '_ga' || name.startsWith('_ga_')) {
        document.cookie = `${name}=; Path=/; Max-Age=0; SameSite=Lax${secure}`;
      }
    });
  };

  const loadAnalytics = () => {
    if (!analyticsId || window.pmlAnalyticsLoaded) return;
    window.pmlAnalyticsLoaded = true;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function gtag() { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', analyticsId, {
      cookie_expires: consentLifetime,
      allow_google_signals: false,
      allow_ad_personalization_signals: false,
      send_page_view: false,
      page_path: location.pathname,
      page_location: `${location.origin}${location.pathname}`,
    });
    window.gtag('event', 'page_view', {
      page_title: document.title,
      page_location: `${location.origin}${location.pathname}`,
      page_path: location.pathname,
    });
    const analyticsScript = document.createElement('script');
    analyticsScript.async = true;
    analyticsScript.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(analyticsId)}`;
    document.head.appendChild(analyticsScript);
  };

  const setChoice = (accepted) => {
    const choice = accepted ? 'accepted-v1' : 'rejected-v1';
    document.cookie = `${consentCookie}=${choice}; ${cookieAttributes()}`;
    if (accepted) loadAnalytics();
    else removeAnalyticsCookies();
    if (banner) banner.hidden = true;
  };

  const openSettings = () => {
    if (banner) {
      banner.hidden = false;
      acceptButton?.focus();
    }
  };

  if (!banner || !acceptButton || !rejectButton) return;
  acceptButton.addEventListener('click', () => setChoice(true));
  rejectButton.addEventListener('click', () => setChoice(false));
  settingsButtons.forEach((button) => button.addEventListener('click', openSettings));

  const choice = getCookie(consentCookie);
  if (choice === 'accepted-v1') loadAnalytics();
  else if (choice !== 'rejected-v1') banner.hidden = false;
})();
