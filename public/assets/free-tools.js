(() => {
  const form = document.getElementById('pml-tool');
  if (!form) return;
  const input = document.getElementById('tool-input');
  const status = document.getElementById('tool-status');
  const result = document.getElementById('tool-result');
  const button = form.querySelector('button');
  form.addEventListener('submit', async event => {
    event.preventDefault();
    button.disabled = true;
    status.textContent = 'Working…';
    result.hidden = true;
    try {
      const value = input.value.trim();
      let data;
      switch (form.dataset.tool) {
        case 'json-formatter':
          data = JSON.parse(value);
          break;
        case 'meta-tag-checker': {
          // Template contents are inert; never attach user HTML to the document.
          const template = document.createElement('template');
          template.innerHTML = value;
          const root = template.content;
          data = {title: root.querySelector('title')?.textContent || '', description: root.querySelector('meta[name="description" i]')?.getAttribute('content') || '', canonical: root.querySelector('link[rel="canonical" i]')?.getAttribute('href') || '', robots: root.querySelector('meta[name="robots" i]')?.getAttribute('content') || ''};
          break;
        }
        case 'dns-lookup': {
          if (!/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/i.test(value)) throw new Error('Enter a valid public domain name.');
          const query = new URLSearchParams({name:value,type:document.getElementById('record-type').value});
          const response = await fetch('https://dns.google/resolve?' + query, {signal:AbortSignal.timeout(8000), credentials:'omit'});
          if (!response.ok) throw new Error('DNS resolver unavailable.');
          const dns = await response.json();
          data = {status:dns.Status, answers:dns.Answer || []};
          break;
        }
        case 'ssl-checker': {
          const response = await fetch(form.action, {method:'POST',body:new URLSearchParams(new FormData(form)),signal:AbortSignal.timeout(12000)});
          if (!response.ok && response.status !== 429) throw new Error('Check failed. Refresh the page and try again.');
          data = await response.json();
          if (data.error) throw new Error(data.error);
          break;
        }
      }
      result.textContent = JSON.stringify(data, null, 2);
      result.hidden = false;
      status.textContent = 'Check complete.';
      window.pmlTrack?.('tool_usage', form.dataset.tool);
    } catch (error) {
      status.textContent = error.message || 'Unable to complete the check.';
    } finally { button.disabled = false; }
  });
})();
