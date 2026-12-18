(() => {
  const form = document.querySelector('[data-insight-like-form]');
  if (!form || !window.fetch) return;
  const button = form.querySelector('button');
  const desired = form.querySelector('[name="liked"]');
  const count = form.querySelector('[data-like-count]');
  const status = form.querySelector('[data-like-status]');
  let pending = false;

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (pending) return;
    pending = true;
    button.disabled = true;
    form.setAttribute('aria-busy', 'true');
    status.textContent = '';
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
        body: new URLSearchParams(new FormData(form)),
        cache: 'no-store',
      });
      if (response.status === 419) {
        throw new Error('Your session expired. Refresh the page and try again.');
      }
      if (!response.ok) throw new Error('Could not save your reaction. Please try again.');
      const data = await response.json();
      if (typeof data.liked !== 'boolean' || !Number.isSafeInteger(data.count) || data.count < 0) {
        throw new Error('Could not confirm your reaction. Please try again.');
      }
      button.setAttribute('aria-pressed', String(data.liked));
      desired.value = data.liked ? '0' : '1';
      count.dataset.likeCount = String(data.count);
      count.textContent = data.count + (data.count === 1 ? ' like' : ' likes');
      status.textContent = data.liked ? 'Liked.' : 'Like removed.';
    } catch (error) {
      status.textContent = error instanceof Error ? error.message : 'Could not save your reaction. Please try again.';
    } finally {
      pending = false;
      button.disabled = false;
      form.removeAttribute('aria-busy');
    }
  });
})();
