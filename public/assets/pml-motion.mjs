/* Homepage enhancement; no tracking, no form listeners, no continuous render loop. */
const preference = matchMedia('(prefers-reduced-motion: reduce)');
const mobileArtwork = matchMedia('(max-width: 767px)');
const hero = document.querySelector('.pml-hero-slider');
const art = document.querySelector('[data-pml-3d]');
const canvas = art?.querySelector('canvas');
let cleanup = () => {};
let generation = 0;
async function enhance() {
  const version = ++generation;
  cleanup();
  cleanup = () => {};
  if (!hero || !art || !canvas || preference.matches) return;
  const cleanups = [];
  cleanup = () => { for (const dispose of cleanups.reverse()) dispose(); };
  if (window.gsap && window.ScrollTrigger) {
    const { gsap, ScrollTrigger } = window;
    gsap.registerPlugin(ScrollTrigger);
    const boxes = hero.querySelectorAll('.marketing-hero-box');
    const tween = gsap.to(boxes, { '--pml-daylight': 1, ease: 'none',
      scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
    hero.dataset.pmlScroll = 'ready';
    cleanups.push(() => { tween.scrollTrigger?.kill(); tween.kill(); boxes.forEach(box => box.style.removeProperty('--pml-daylight')); delete hero.dataset.pmlScroll; });
  }
  // The decorative canvas is not rendered or imported on mobile.
  if (mobileArtwork.matches) return;
  try {
    const THREE = await import('./vendor/three.module.min.js');
    if (version !== generation || preference.matches || mobileArtwork.matches) return;
    const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(devicePixelRatio || 1, 1.5));
    renderer.setClearColor(0x000000, 0);
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, 1, .1, 40);
    camera.position.set(5, 4, 8);
    camera.lookAt(0, 0, 0);
    scene.add(new THREE.HemisphereLight(0xfff7e8, 0x514c80, 2.8));
    const key = new THREE.DirectionalLight(0xffcc9b, 4);
    key.position.set(3, 5, 4); scene.add(key);
    const root = new THREE.Group(); scene.add(root);
    const glass = new THREE.MeshPhysicalMaterial({ color: 0xb5bde8, metalness: .35, roughness: .2,
      transparent: true, opacity: .77, transmission: .16, thickness: .3, clearcoat: 1 });
    const base = new THREE.MeshStandardMaterial({ color: 0x252a31, metalness: .5, roughness: .3 });
    const accent = new THREE.MeshStandardMaterial({ color: 0xff8a32, emissive: 0xff8a32, emissiveIntensity: .55 });
    const cardGeometry = new THREE.BoxGeometry(3.4, .26, 2.35);
    const stripGeometry = new THREE.BoxGeometry(2.78, .055, .06);
    const dotGeometry = new THREE.SphereGeometry(.055, 12, 12);
    for (let i = 0; i < 3; i++) {
      const card = new THREE.Mesh(cardGeometry, i === 0 ? base : glass);
      card.position.y = (i - 1) * .64; root.add(card);
      const strip = new THREE.Mesh(stripGeometry, accent);
      strip.position.set(0, card.position.y - .02, 1.19); root.add(strip);
      for (let j = 0; j < 3; j++) {
        const dot = new THREE.Mesh(dotGeometry, accent);
        dot.position.set(-1.15 + j * .21, card.position.y + .13, .83); root.add(dot);
      }
    }
    const orbitGeometry = new THREE.TorusGeometry(2.45, .018, 8, 80);
    const orbit = new THREE.Mesh(orbitGeometry, accent);
    orbit.rotation.x = Math.PI / 2; orbit.position.y = -.92; root.add(orbit);
    let frame = 0;
    const rotation = { x: 0, y: -.16 };
    const draw = () => { frame = 0; root.rotation.x = rotation.x; root.rotation.y = rotation.y; renderer.render(scene, camera); };
    const schedule = () => { if (!frame) frame = requestAnimationFrame(draw); };
    let visible = false;
    const resize = () => {
      const bounds = canvas.parentElement.getBoundingClientRect();
      if (!bounds.width || !bounds.height) return;
      renderer.setSize(bounds.width, bounds.height, false);
      camera.aspect = bounds.width / bounds.height; camera.updateProjectionMatrix();
      schedule();
    };
    const observer = new ResizeObserver(resize); observer.observe(canvas.parentElement);
    const visibility = new IntersectionObserver(entries => { visible = entries[0].isIntersecting; if (visible) schedule(); });
    visibility.observe(art);
    const move = event => {
      if (!visible || event.pointerType === 'touch') return;
      const bounds = art.getBoundingClientRect();
      const x = (event.clientX - bounds.left) / bounds.width - .5;
      const y = (event.clientY - bounds.top) / bounds.height - .5;
      if (window.gsap) window.gsap.to(rotation, { x: y * .35, y: -.16 + x * .65, duration: .45, overwrite: true, onUpdate: schedule });
      else { rotation.x = y * .35; rotation.y = -.16 + x * .65; schedule(); }
    };
    const reset = () => {
      if (window.gsap) window.gsap.to(rotation, { x: 0, y: -.16, duration: .5, overwrite: true, onUpdate: schedule });
      else { rotation.x = 0; rotation.y = -.16; schedule(); }
    };
    art.addEventListener('pointermove', move);
    art.addEventListener('pointerleave', reset);
    const lost = event => { event.preventDefault(); art.dataset.pmlWebgl = 'fallback'; };
    canvas.addEventListener('webglcontextlost', lost);
    art.dataset.pmlWebgl = 'ready';
    resize();
    cleanups.push(() => {
      if (frame) cancelAnimationFrame(frame);
      window.gsap?.killTweensOf(rotation);
      observer.disconnect(); visibility.disconnect();
      art.removeEventListener('pointermove', move); art.removeEventListener('pointerleave', reset);
      canvas.removeEventListener('webglcontextlost', lost);
      [cardGeometry, stripGeometry, dotGeometry, orbitGeometry, glass, base, accent].forEach(resource => resource.dispose());
      renderer.dispose();
      delete art.dataset.pmlWebgl;
    });
  } catch (error) { art.dataset.pmlWebgl = 'fallback'; }
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', enhance, { once: true });
else enhance();
preference.addEventListener('change', enhance);

mobileArtwork.addEventListener('change', enhance);
