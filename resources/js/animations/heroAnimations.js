import gsap from 'gsap';

/**
 * Orchestrates FlowIQ Milestone 1 GSAP entrance animations while honoring
 * prefers-reduced-motion and providing a display-link safeguard so content
 * never stays hidden if requestAnimationFrame is throttled (e.g., background tabs or headless browsers).
 */
export function initHeroAnimations(prefersReducedMotion = false) {
    if (prefersReducedMotion) {
        gsap.set('[data-gsap-nav], [data-gsap-hero]', {
            clearProps: 'all',
            autoAlpha: 1,
            y: 0,
            x: 0,
            scale: 1,
        });
        return;
    }

    gsap.ticker.lagSmoothing(0);

    const mm = gsap.matchMedia();

    mm.add('(prefers-reduced-motion: no-preference)', () => {
        const tl = gsap.timeline({
            defaults: {
                ease: 'power3.out',
                duration: 0.7,
            },
        });

        tl.fromTo(
            '[data-gsap-nav]',
            { y: -12, autoAlpha: 0 },
            { y: 0, autoAlpha: 1, duration: 0.5 }
        )
            .fromTo(
                '[data-gsap-hero="badge"]',
                { y: 14, autoAlpha: 0 },
                { y: 0, autoAlpha: 1, duration: 0.5 },
                '-=0.30'
            )
            .fromTo(
                '[data-gsap-hero="headline"]',
                { y: 20, autoAlpha: 0 },
                { y: 0, autoAlpha: 1, duration: 0.6 },
                '-=0.38'
            )
            .fromTo(
                '[data-gsap-hero="subheadline"]',
                { y: 16, autoAlpha: 0 },
                { y: 0, autoAlpha: 1, duration: 0.55 },
                '-=0.42'
            )
            .fromTo(
                '[data-gsap-hero="description"]',
                { y: 14, autoAlpha: 0 },
                { y: 0, autoAlpha: 1, duration: 0.55 },
                '-=0.42'
            )
            .fromTo(
                '[data-gsap-hero="ctas"]',
                { y: 14, autoAlpha: 0 },
                { y: 0, autoAlpha: 1, duration: 0.5 },
                '-=0.38'
            )
            .fromTo(
                '[data-gsap-hero="trust-pillars"] > *',
                { y: 12, autoAlpha: 0 },
                { y: 0, autoAlpha: 1, stagger: 0.06, duration: 0.45 },
                '-=0.35'
            )
            .fromTo(
                '[data-gsap-hero="stage"]',
                { scale: 0.98, autoAlpha: 0 },
                { scale: 1, autoAlpha: 1, duration: 0.75, ease: 'power2.out' },
                '-=0.65'
            )
            .fromTo(
                '[data-gsap-hero="telemetry-card"]',
                { y: 14, autoAlpha: 0 },
                { y: 0, autoAlpha: 1, duration: 0.5 },
                '-=0.40'
            );

        // Display-link / background tab safeguard: ensure timeline completes even if rAF is throttled
        window.setTimeout(() => {
            if (tl.progress() < 0.25) {
                tl.progress(1);
            }
        }, 350);
    });
}
