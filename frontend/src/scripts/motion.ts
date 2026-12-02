// Scroll reveals, staggered card rows and the header's scrolled state.
// Runs on every page load, including client-side navigations.
const reduce = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let observer: IntersectionObserver | undefined;

function settle(el: HTMLElement) {
  // Once revealed, drop the reveal classes so hover transitions take over cleanly.
  const done = () => {
    el.classList.remove('reveal', 'in');
    el.style.removeProperty('--d');
    el.removeEventListener('transitionend', done);
  };
  el.addEventListener('transitionend', done);
  window.setTimeout(done, 1000);
}

export function initMotion() {
  const header = document.querySelector<HTMLElement>('.site-header');
  let queued = false;
  // Safety net: anything jumped past (anchor links, fast flicks) is shown rather than left hidden.
  const sweep = () => {
    queued = false;
    document.querySelectorAll<HTMLElement>('.reveal:not(.in)').forEach((el) => {
      if (el.getBoundingClientRect().top < window.innerHeight) {
        el.classList.add('in');
        settle(el);
        observer?.unobserve(el);
      }
    });
  };
  const onScroll = () => {
    header?.classList.toggle('scrolled', window.scrollY > 8);
    if (!queued) { queued = true; window.requestAnimationFrame(sweep); }
  };
  window.removeEventListener('scroll', (window as any).__stScroll);
  (window as any).__stScroll = onScroll;
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (reduce() || !('IntersectionObserver' in window)) return;

  observer?.disconnect();
  observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target as HTMLElement;
        el.classList.add('in');
        settle(el);
        observer?.unobserve(el);
      });
    },
    { rootMargin: '0px 0px -8% 0px', threshold: 0.08 },
  );

  const targets: HTMLElement[] = [];
  document.querySelectorAll<HTMLElement>('main section > .wrap > *:not(script):not(style)').forEach((el) => {
    const kids = Array.from(el.children) as HTMLElement[];
    const isRow = kids.length >= 2 && getComputedStyle(el).display === 'flex' && !el.matches('form, ul, nav');
    if (isRow) {
      kids.filter((kid) => !kid.matches('script, style')).forEach((kid, i) => {
        kid.style.setProperty('--d', `${Math.min(i, 5) * 50}ms`);
        targets.push(kid);
      });
    } else {
      targets.push(el);
    }
  });

  // Anything already on screen when the page opens is shown straight away.
  // Only content further down the page animates in as it is scrolled to.
  const fold = window.innerHeight * 0.95;
  targets.forEach((el) => {
    if (el.dataset.revealed) return;
    el.dataset.revealed = 'true';
    if (el.getBoundingClientRect().top < fold) {
      el.style.removeProperty('--d');
      return;
    }
    el.classList.add('reveal');
    observer?.observe(el);
  });
}
