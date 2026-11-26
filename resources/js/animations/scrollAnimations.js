import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/**
 * Scroll-triggered section reveals and Section 08 (How We Work) timeline progress bar.
 * Honors prefers-reduced-motion and ensures all content remains visible even if
 * ScrollTrigger or requestAnimationFrame is throttled.
 */
export function initScrollAnimations(prefersReducedMotion = false) {
    const revealEls = Array.from(document.querySelectorAll('[data-gsap-reveal]'));
    const processBar = document.querySelector('[data-process-progress-bar]');

    if (prefersReducedMotion) {
        gsap.set(revealEls, { clearProps: 'all', autoAlpha: 1, y: 0 });
        if (processBar) {
            gsap.set(processBar, { scaleX: 1 });
        }
        return;
    }

    const mm = gsap.matchMedia();

    mm.add('(prefers-reduced-motion: no-preference)', () => {
        revealEls.forEach((el) => {
            gsap.fromTo(
                el,
                { y: 18, autoAlpha: 0.92 },
                {
                    y: 0,
                    autoAlpha: 1,
                    duration: 0.65,
                    ease: 'power2.out',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 90%',
                        toggleActions: 'play none none none',
                        once: true,
                    },
                }
            );
        });

        const processSection = document.querySelector('[data-process-section]');
        if (processSection && processBar) {
            gsap.fromTo(
                processBar,
                { scaleX: 0.15 },
                {
                    scaleX: 1,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: processSection,
                        start: 'top 75%',
                        end: 'bottom 45%',
                        scrub: 0.4,
                    },
                }
            );
        }
    });
}
