(() => {
  const root = document.querySelector('[data-pml-slider]');
  if (!root) return;
  const slides = [...root.querySelectorAll('.pml-slider-slide')];
  const dots = [...root.querySelectorAll('[data-pml-dot]')];
  const controls = root.querySelector('.pml-slider-controls');
  const pause = root.querySelector('[data-pml-pause]');
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  let index = 0, timer, paused = motion.matches, hovered = false;
  function show(next) {
    index = (next + slides.length) % slides.length;
    slides.forEach((slide, i) => { slide.inert = i !== index; slide.setAttribute('aria-hidden', String(i !== index)); slide.classList.toggle('is-active', i === index); });
    dots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === index)));
  }
  function schedule() {
    clearInterval(timer);
    if (!paused && !hovered && !document.hidden && !root.contains(document.activeElement)) timer = setInterval(() => show(index + 1), 7000);
  }
  function updatePause() {
    pause.textContent = paused ? 'Play' : 'Pause';
    pause.setAttribute('aria-label', paused ? 'Start automatic rotation' : 'Pause automatic rotation');
    root.querySelector('.pml-slider-track').setAttribute('aria-live', paused ? 'polite' : 'off');
  }
  function manual(next) { paused = true; show(next); updatePause(); schedule(); }
  root.querySelector('[data-pml-prev]').addEventListener('click', () => manual(index - 1));
  root.querySelector('[data-pml-next]').addEventListener('click', () => manual(index + 1));
  dots.forEach((dot, i) => dot.addEventListener('click', () => manual(i)));
  pause.addEventListener('click', () => { paused = !paused; updatePause(); schedule(); });
  root.addEventListener('mouseenter', () => { hovered = true; schedule(); });
  root.addEventListener('mouseleave', () => { hovered = false; schedule(); });
  root.addEventListener('focusin', schedule);
  root.addEventListener('focusout', () => setTimeout(schedule, 0));
  document.addEventListener('visibilitychange', schedule);
  motion.addEventListener('change', () => { if (motion.matches) paused = true; updatePause(); schedule(); });
  show(0); root.classList.add('is-enhanced'); controls.hidden = false; updatePause(); schedule();
})();
