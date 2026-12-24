import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();

/*
|--------------------------------------------------------------------------
| Motion: scroll reveal and count-up numbers
|--------------------------------------------------------------------------
| [data-reveal]               fades the element up when it enters the viewport
| [data-reveal-delay="120"]   optional delay in ms (useful for staggered grids)
| [data-count="25"]           counts from 0 to the number when visible
| Everything stays visible if JavaScript is off or the visitor prefers reduced motion.
*/
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initReveal() {
    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length) {
        return;
    }
    if (reducedMotion || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    items.forEach((el) => {
        if (el.dataset.revealDelay) {
            el.style.setProperty('--reveal-delay', `${el.dataset.revealDelay}ms`);
        }
    });
    const pending = new Set(items);
    const reveal = (el) => {
        el.classList.add('is-visible');
        pending.delete(el);
    };
    const revealVisibleOrPassed = () => {
        const triggerBottom = window.innerHeight * 0.96;
        pending.forEach((el) => {
            if (el.getBoundingClientRect().top <= triggerBottom) {
                reveal(el);
            }
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    reveal(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -20px 0px', threshold: 0.01 },
    );
    items.forEach((el) => observer.observe(el));

    let ticking = false;
    const onScroll = () => {
        if (ticking || !pending.size) {
            return;
        }
        ticking = true;
        requestAnimationFrame(() => {
            revealVisibleOrPassed();
            ticking = false;
            if (!pending.size) {
                window.removeEventListener('scroll', onScroll);
            }
        });
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    revealVisibleOrPassed();
}

function initCounters() {
    const counters = document.querySelectorAll('[data-count]');
    if (!counters.length) {
        return;
    }
    const run = (el) => {
        const target = Number(el.dataset.count);
        const suffix = el.dataset.countSuffix ?? '';
        if (reducedMotion || Number.isNaN(target)) {
            el.textContent = `${target}${suffix}`;
            return;
        }
        const duration = 1400;
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = `${Math.round(target * eased)}${suffix}`;
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };
        requestAnimationFrame(step);
    };
    if (!('IntersectionObserver' in window)) {
        counters.forEach(run);
        return;
    }
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                run(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.6 });
    counters.forEach((el) => observer.observe(el));
}

function initWordReveals() {
    if (reducedMotion) {
        return;
    }

    const headings = document.querySelectorAll('h1.display-xl, h2.display-lg');
    headings.forEach((heading) => {
        if (heading.dataset.wordsInit) {
            return;
        }
        heading.dataset.wordsInit = '1';

        let wordIndex = 0;
        const wrapTextNodes = (node) => {
            const children = Array.from(node.childNodes);
            children.forEach((child) => {
                if (child.nodeType === Node.TEXT_NODE) {
                    const parts = child.textContent.split(/(\s+)/);
                    const frag = document.createDocumentFragment();
                    parts.forEach((part) => {
                        if (!part) {
                            return;
                        }
                        if (/^\s+$/.test(part)) {
                            frag.appendChild(document.createTextNode(part));
                            return;
                        }
                        const mask = document.createElement('span');
                        mask.className = 'word-mask';
                        const inner = document.createElement('span');
                        inner.className = 'word-inner';
                        inner.style.setProperty('--w', String(wordIndex++));
                        inner.textContent = part;
                        mask.appendChild(inner);
                        frag.appendChild(mask);
                    });
                    child.replaceWith(frag);
                } else if (child.nodeType === Node.ELEMENT_NODE && child.tagName !== 'BR') {
                    wrapTextNodes(child);
                }
            });
        };

        wrapTextNodes(heading);
        if (!heading.hasAttribute('data-reveal')) {
            heading.setAttribute('data-reveal', 'fade');
        }
    });
}

function initScrollScrub() {
    if (reducedMotion) {
        return;
    }
    const targets = document.querySelectorAll('[data-scroll-scrub]');
    if (!targets.length) {
        return;
    }

    let rafId = 0;
    const update = () => {
        rafId = 0;
        const vh = window.innerHeight || 900;
        targets.forEach((el) => {
            const rect = el.getBoundingClientRect();
            const progress = Math.min(1, Math.max(0, (vh - rect.top) / (vh * 0.75)));
            const scale = 0.94 + progress * 0.06;
            const y = (1 - progress) * 24;
            el.style.transform = `translate3d(0, ${y.toFixed(1)}px, 0) scale(${scale.toFixed(4)})`;
        });
    };

    const onScroll = () => {
        if (!rafId) {
            rafId = requestAnimationFrame(update);
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    update();
}

window.__juktiMotion = true;
initWordReveals();
initReveal();
initCounters();
initScrollScrub();
