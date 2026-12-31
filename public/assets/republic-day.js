(() => {
  const root = document.querySelector('.rd-page');
  if (!root) return;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  const stage = root.querySelector('[data-rd-stage]');
  const glass = stage?.querySelector('[data-rd-glass]');
  if (stage && glass && !reduce.matches && matchMedia('(pointer:fine)').matches) {
    stage.addEventListener('pointermove', event => {
      if (reduce.matches) return;
      const b = stage.getBoundingClientRect();
      glass.style.setProperty('--rd-ry', (((event.clientX-b.left)/b.width-.5)*24).toFixed(1)+'deg');
      glass.style.setProperty('--rd-rx', ((.5-(event.clientY-b.top)/b.height)*18).toFixed(1)+'deg');
    });
    stage.addEventListener('pointerleave', () => { glass.style.removeProperty('--rd-ry'); glass.style.removeProperty('--rd-rx'); });
  }
  const hero = root.querySelector('.rd-hero');
  if (hero && !reduce.matches) {
    let pending = false;
    const paint = () => {
      const box = hero.getBoundingClientRect();
      const progress = reduce.matches ? 0 : Math.max(0, Math.min(1, -box.top / Math.max(1, box.height * .70)));
      hero.style.setProperty('--rd-sunrise', String(progress));
      pending = false;
    };
    const schedule = () => { if (!pending) { pending = true; requestAnimationFrame(paint); } };
    window.addEventListener('scroll', schedule, {passive:true});
    schedule();
  }
  // Reveal sections once they enter the viewport. Contents remain readable
  // and interactive without JS, and no scroll-triggered hiding is used.
  if ('IntersectionObserver' in window && !reduce.matches) {
    const observer = new IntersectionObserver(entries => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        if (!reduce.matches) entry.target.dataset.rdRevealed = 'true';
        observer.unobserve(entry.target);
      }
    }, {threshold:.12});
    const groups = [
      [...root.querySelectorAll('.rd-trust .rd-feature')],
      [...root.querySelectorAll('.rd-claim-copy,.rd-form-card')],
      [...root.querySelectorAll('#benefits .rd-three>div')],
      [...root.querySelectorAll('.rd-process .rd-three>li')],
      [...root.querySelectorAll('#faq .rd-faq')],
      [...root.querySelectorAll('.rd-final .rd-wrap')]
    ];
    for (const group of groups) group.forEach((el,i) => {
      el.style.setProperty('--rd-reveal-delay', Math.min(i,3)*90+'ms');
      observer.observe(el);
    });
    reduce.addEventListener?.('change', event => {
      if (event.matches) {
        observer.disconnect();
        glass?.style.removeProperty('--rd-rx');
        glass?.style.removeProperty('--rd-ry');
        hero?.style.setProperty('--rd-sunrise','0');
      }
    });
  }
  const countdown = root.querySelector('[data-rd-countdown]');
  if (countdown) {
    const target = Date.parse(root.dataset.rdPhase === 'upcoming' ? root.dataset.rdStart : root.dataset.rdEnd);
    const cells = ['Days','Hrs','Min','Sec'].map(label => {
      const cell = document.createElement('span');
      cell.className = 'rd-countdown-cell';
      const number = document.createElement('b');
      const caption = document.createElement('small');
      caption.textContent = label;
      cell.append(number,caption);
      countdown.append(cell);
      return number;
    });
    const tick = () => {
      const left = Math.max(0, Math.floor((target-Date.now())/1000));
      [Math.floor(left/86400),Math.floor(left/3600)%24,Math.floor(left/60)%60,left%60].forEach((n,i) => {cells[i].textContent=String(n).padStart(2,'0');});
      return left > 0;
    };
    if (tick()) { const timer=setInterval(() => {if (!tick()) clearInterval(timer);},1000); }
  }
  const form = root.querySelector('form[data-pml-trial-form]');
  form?.addEventListener('submit', event => {
    if (!form.checkValidity()) return;
    const button = form.querySelector('button[type=submit]');
    if (button?.disabled) {event.preventDefault();return;}
    if (button) {button.disabled=true;button.textContent='Submitting your request…';}
  });
  window.addEventListener('pageshow', () => { const button=form?.querySelector('button[type=submit]'); if (button) {button.disabled=false;button.textContent='Claim my Republic Day offer';} });
})();
