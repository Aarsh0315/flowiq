/**
 * Detects WebGL support and user reduced-motion preferences.
 * Supports deterministic testing overrides via URL query parameters:
 *   ?webgl=fallback   -> forces WebGL fallback illustration
 *   ?motion=reduced   -> forces reduced-motion mode
 */
export function evaluateVisualCapabilities() {
    const params = new URLSearchParams(window.location.search);
    const forceFallback = params.get('webgl') === 'fallback' || params.get('webgl') === '0';
    const forceReducedMotion = params.get('motion') === 'reduced';

    const mediaReducedMotion =
        window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const prefersReducedMotion = Boolean(forceReducedMotion || mediaReducedMotion);

    if (forceFallback) {
        return {
            webglSupported: false,
            prefersReducedMotion,
            reason: 'forced-fallback',
        };
    }

    try {
        const canvas = document.createElement('canvas');
        const gl =
            canvas.getContext('webgl2', { failIfMajorPerformanceCaveat: false }) ||
            canvas.getContext('webgl', { failIfMajorPerformanceCaveat: false }) ||
            canvas.getContext('experimental-webgl');

        const supported = Boolean(gl && typeof gl.getParameter === 'function');
        return {
            webglSupported: supported,
            prefersReducedMotion,
            reason: supported ? 'webgl-ready' : 'context-unavailable',
        };
    } catch {
        return {
            webglSupported: false,
            prefersReducedMotion,
            reason: 'context-exception',
        };
    }
}
