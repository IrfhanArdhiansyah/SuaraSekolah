import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { animate, hover, inView } from 'motion';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const lenis = new Lenis({
    autoRaf: false,
    lerp: 0.1,
    wheelMultiplier: 1,
    touchMultiplier: 1.4,
    smoothWheel: true,
    syncTouch: false,
    respectReducedMotion: true,
});

lenis.on('scroll', ScrollTrigger.update);
gsap.ticker.add((time) => lenis.raf(time * 1000));
gsap.ticker.lagSmoothing(0);
window.__lenis = lenis;

const headerHeight = () => {
    const header = document.getElementById('siteHeader');

    return header?.getBoundingClientRect().height ?? 0;
};

const scrollToHash = (hash, immediate = false) => {
    if (!hash || hash === '#') {
        return;
    }

    const target = document.querySelector(hash);

    if (!target) {
        return;
    }

    const targetScrollY = Math.max(
        0,
        target.getBoundingClientRect().top + lenis.scroll - headerHeight(),
    );

    lenis.scrollTo(targetScrollY, {
        duration: immediate ? 0 : 1.1,
    });
};

document.querySelectorAll('a[href*="#"]').forEach((link) => {
    link.addEventListener('click', (event) => {
        const url = new URL(link.href, window.location.href);

        if (url.pathname !== window.location.pathname || !url.hash) {
            return;
        }

        event.preventDefault();
        scrollToHash(url.hash);
        history.pushState(null, '', url.hash);
    });
});

if (window.location.hash) {
    window.addEventListener('load', () => {
        window.setTimeout(() => scrollToHash(window.location.hash, true), 250);
    }, { once: true });
}

const revealElements = document.querySelectorAll('.reveal-up, .reveal-left, .reveal-right, .reveal-fade');

if (prefersReducedMotion) {
    revealElements.forEach((element) => element.classList.add('is-visible'));
} else {
    inView(Array.from(revealElements), (element) => {
        element.classList.add('is-visible');
    }, { amount: 0.12, margin: '0px 0px -8% 0px' });
}

const headings = document.querySelectorAll('.home-section h1, main > section h2');

if (!prefersReducedMotion) {
    headings.forEach((heading) => {
        const accessibleLabel = heading.innerText.replace(/\s+/g, ' ').trim();
        const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
        const textNodes = [];

        while (walker.nextNode()) {
            textNodes.push(walker.currentNode);
        }

        textNodes.forEach((textNode) => {
            const fragment = document.createDocumentFragment();
            const tokens = textNode.textContent.match(/\s+|\S+/g) ?? [];
            const textStyle = window.getComputedStyle(textNode.parentElement);
            const hasTransparentGradient = textStyle.backgroundImage !== 'none'
                && (textStyle.color === 'rgba(0, 0, 0, 0)' || textStyle.webkitTextFillColor === 'rgba(0, 0, 0, 0)');

            tokens.forEach((token) => {
                if (/^\s+$/.test(token)) {
                    fragment.append(document.createTextNode(token));
                    return;
                }

                const word = document.createElement('span');
                word.className = 'gsap-word';
                word.setAttribute('aria-hidden', 'true');
                word.textContent = token;

                if (hasTransparentGradient) {
                    word.style.backgroundImage = textStyle.backgroundImage;
                    word.style.backgroundClip = 'text';
                    word.style.webkitBackgroundClip = 'text';
                    word.style.color = 'transparent';
                    word.style.webkitTextFillColor = 'transparent';
                }

                fragment.append(word);
            });

            textNode.replaceWith(fragment);
        });

        heading.setAttribute('aria-label', accessibleLabel);

        gsap.fromTo(heading.querySelectorAll('.gsap-word'), {
            autoAlpha: 0,
            y: 18,
        }, {
            autoAlpha: 1,
            y: 0,
            duration: 0.45,
            stagger: 0.045,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: heading,
                start: 'top 86%',
                once: true,
            },
        });
    });
}

const motionCards = document.querySelectorAll(
    'main > section .stat-card, main > section .category-card, main > section .step-card, main > section .aspiration-row, main > section .testimonial-card, main > section .faq-item',
);

motionCards.forEach((card, index) => {
    if (prefersReducedMotion) {
        return;
    }

    inView(card, (element) => {
        const entrance = animate(element, {
            opacity: [0, 1],
            y: [22, 0],
        }, {
            duration: 0.55,
            delay: (index % 5) * 0.055,
            ease: [0.22, 1, 0.36, 1],
        });

        return () => entrance.stop();
    }, { amount: 0.18, margin: '0px 0px -36px 0px' });

    hover(card, (element) => {
        const lift = animate(element, { y: -4 }, {
            type: 'spring',
            stiffness: 320,
            damping: 24,
        });

        return () => {
            lift.stop();
            animate(element, { y: 0 }, {
                type: 'spring',
                stiffness: 320,
                damping: 24,
            });
        };
    });
});
