import { initHomepageExperience } from './ui/homepageExperience';
import { initThemeToggle } from './ui/themeToggle';
import { initIcons } from './ui/icons';
import { initNavigation } from './ui/navigation';
import { initSectionInteractions } from './ui/sectionInteractions';
import { initProductDemo } from './ui/productDemo';
import { evaluateVisualCapabilities } from './three/webglDetector';

document.addEventListener('DOMContentLoaded', async () => {
    // Initialize the shared theme and homepage controls.
    initThemeToggle();
    initIcons();
    initHomepageExperience();
    if (document.querySelector('[data-ig-demo]')) {
        import('./ui/instagramDemo').then(({ initInstagramDemo }) => initInstagramDemo());
    }
    if (document.querySelector('[data-bot-demo]')) {
        import('./ui/chatbotDemo').then(({ initChatbotDemo }) => initChatbotDemo());
    }
    if (document.querySelector('[data-em-demo]')) {
        import('./ui/emailDemo').then(({ initEmailDemo }) => initEmailDemo());
    }
    if (document.querySelector('[data-voice-demo]')) {
        import('./ui/voiceDemo').then(({ initVoiceDemo }) => initVoiceDemo());
    }

    // Probe WebGL only on pages with a 3D canvas.
    const hasWebGLVisual = document.querySelector('[data-hero-stage], [data-product-hero-stage]');
    const { webglSupported, prefersReducedMotion, reason } = hasWebGLVisual
        ? evaluateVisualCapabilities()
        : { prefersReducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches };

    // 3. Initialize responsive navigation, dropdowns, mobile drawer, section interactions & product demo
    initNavigation();
    if (document.querySelector('[data-automation-lab]')) {
        import('./ui/automationLab').then(({ initAutomationLab }) => initAutomationLab());
    }
    initSectionInteractions();
    initProductDemo(prefersReducedMotion);

    // 4. Run GSAP entrance & scroll-triggered animations (skipped if prefersReducedMotion is true)
    if (!prefersReducedMotion && document.querySelector('[data-gsap-hero], [data-gsap-nav]')) {
        import('./animations/heroAnimations').then(({ initHeroAnimations }) => initHeroAnimations());
    }
    if (!prefersReducedMotion && document.querySelector('[data-gsap-reveal], [data-process-progress-bar]')) {
        import('./animations/scrollAnimations').then(({ initScrollAnimations }) => initScrollAnimations());
    }

    // 5. Initialize Homepage Three.js Hero scene (when present)
    const heroStage = document.querySelector('[data-hero-stage]');
    if (heroStage) {
        const canvas = heroStage.querySelector('[data-hero-canvas]');
        const fallback = heroStage.querySelector('[data-hero-fallback]');
        const statusLabel = document.querySelector('[data-webgl-status-label]');

        if (!webglSupported) {
            if (canvas) canvas.classList.add('hidden');
            if (fallback) fallback.classList.remove('hidden');
            if (statusLabel) {
                statusLabel.textContent = 'Vector Topology Schematic · WebGL Fallback';
            }
        } else {
            try {
                const { HeroFlowScene } = await import('./three/HeroFlowScene');
                const scene = new HeroFlowScene(heroStage, {
                    prefersReducedMotion,
                    reason,
                });
                const mounted = scene.init();
                if (!mounted) {
                    scene.activateFallback('mount-failed');
                }
            } catch {
                if (canvas) canvas.classList.add('hidden');
                if (fallback) fallback.classList.remove('hidden');
                if (statusLabel) {
                    statusLabel.textContent = 'Vector Topology Schematic · WebGL Fallback';
                }
            }
        }
    }

    // 6. Initialize Product Landing Page Three.js Backdrop (when present)
    const productHeroStage = document.querySelector('[data-product-hero-stage]');
    if (productHeroStage) {
        const productCanvas = productHeroStage.querySelector('[data-product-hero-canvas]');
        const productStatusLabel = productHeroStage.querySelector('[data-product-webgl-label]');

        if (!webglSupported) {
            if (productCanvas) productCanvas.classList.add('hidden');
            if (productStatusLabel) {
                productStatusLabel.textContent = 'Static Preview · WebGL Fallback';
            }
        } else {
            try {
                const { ProductHeroScene } = await import('./three/ProductHeroScene');
                const productScene = new ProductHeroScene(productHeroStage, {
                    prefersReducedMotion,
                    reason,
                });
                const mounted = productScene.init();
                if (!mounted) {
                    productScene.activateFallback();
                }
            } catch {
                if (productCanvas) productCanvas.classList.add('hidden');
                if (productStatusLabel) {
                    productStatusLabel.textContent = 'Static Preview · WebGL Fallback';
                }
            }
        }
    }
});
