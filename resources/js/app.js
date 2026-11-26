import './bootstrap';
import { initThemeToggle } from './ui/themeToggle';
import { initIcons } from './ui/icons';
import { initNavigation } from './ui/navigation';
import { initAutomationLab } from './ui/automationLab';
import { initSectionInteractions } from './ui/sectionInteractions';
import { evaluateVisualCapabilities } from './three/webglDetector';
import { initHeroAnimations } from './animations/heroAnimations';
import { initScrollAnimations } from './animations/scrollAnimations';

document.addEventListener('DOMContentLoaded', async () => {
    // 1. Initialize persistent theme controller and Lucide icons
    initThemeToggle();
    initIcons();

    // 2. Initialize responsive navigation, dropdowns, mobile drawer & section interactions
    initNavigation();
    initAutomationLab();
    initSectionInteractions();

    // 3. Evaluate WebGL & Reduced Motion capabilities
    const { webglSupported, prefersReducedMotion, reason } = evaluateVisualCapabilities();

    // 4. Run GSAP entrance & scroll-triggered animations (skipped if prefersReducedMotion is true)
    initHeroAnimations(prefersReducedMotion);
    initScrollAnimations(prefersReducedMotion);

    // 5. Initialize Three.js Hero scene or activate crisp SVG fallback
    const heroStage = document.querySelector('[data-hero-stage]');
    if (!heroStage) {
        return;
    }

    const canvas = heroStage.querySelector('[data-hero-canvas]');
    const fallback = heroStage.querySelector('[data-hero-fallback]');
    const statusLabel = document.querySelector('[data-webgl-status-label]');

    if (!webglSupported) {
        if (canvas) canvas.classList.add('hidden');
        if (fallback) fallback.classList.remove('hidden');
        if (statusLabel) {
            statusLabel.textContent = 'Vector Topology Schematic · WebGL Fallback';
        }
        return;
    }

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
});
