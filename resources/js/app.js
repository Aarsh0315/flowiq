import './bootstrap';
import { initThemeToggle } from './ui/themeToggle';
import { initIcons } from './ui/icons';
import { initNavigation } from './ui/navigation';
import { initAutomationLab } from './ui/automationLab';
import { initSectionInteractions } from './ui/sectionInteractions';
import { initProductDemo } from './ui/productDemo';
import { evaluateVisualCapabilities } from './three/webglDetector';
import { initHeroAnimations } from './animations/heroAnimations';
import { initScrollAnimations } from './animations/scrollAnimations';

document.addEventListener('DOMContentLoaded', async () => {
    // 1. Initialize persistent theme controller and Lucide icons
    initThemeToggle();
    initIcons();

    // 2. Evaluate WebGL & Reduced Motion capabilities
    const { webglSupported, prefersReducedMotion, reason } = evaluateVisualCapabilities();

    // 3. Initialize responsive navigation, dropdowns, mobile drawer, section interactions & product demo
    initNavigation();
    initAutomationLab();
    initSectionInteractions();
    initProductDemo(prefersReducedMotion);

    // 4. Run GSAP entrance & scroll-triggered animations (skipped if prefersReducedMotion is true)
    initHeroAnimations(prefersReducedMotion);
    initScrollAnimations(prefersReducedMotion);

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
