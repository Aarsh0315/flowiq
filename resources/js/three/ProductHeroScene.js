import { ACESFilmicToneMapping } from 'three/src/constants.js';
import { AmbientLight } from 'three/src/lights/AmbientLight.js';
import { DirectionalLight } from 'three/src/lights/DirectionalLight.js';
import { PointLight } from 'three/src/lights/PointLight.js';
import { Clock } from 'three/src/core/Clock.js';
import { MathUtils } from 'three/src/math/MathUtils.js';
import { Vector2 } from 'three/src/math/Vector2.js';
import { Vector3 } from 'three/src/math/Vector3.js';
import { CatmullRomCurve3 } from 'three/src/extras/curves/CatmullRomCurve3.js';
import { Group } from 'three/src/objects/Group.js';
import { Mesh } from 'three/src/objects/Mesh.js';
import { IcosahedronGeometry } from 'three/src/geometries/IcosahedronGeometry.js';
import { OctahedronGeometry } from 'three/src/geometries/OctahedronGeometry.js';
import { SphereGeometry } from 'three/src/geometries/SphereGeometry.js';
import { TorusGeometry } from 'three/src/geometries/TorusGeometry.js';
import { TubeGeometry } from 'three/src/geometries/TubeGeometry.js';
import { MeshPhysicalMaterial } from 'three/src/materials/MeshPhysicalMaterial.js';
import { PerspectiveCamera } from 'three/src/cameras/PerspectiveCamera.js';
import { Scene } from 'three/src/scenes/Scene.js';
import { WebGLRenderer } from 'three/src/renderers/WebGLRenderer.js';
import { getActiveTheme } from '../ui/themeToggle';

/**
 * Refined Configurable 3D Product Hero Backdrop (Milestone E).
 * Uses studio 4-point lighting, clearcoat physical materials, and perimeter-framed
 * 3D trajectories so sculptural accents visibly frame the product mockup card.
 */
export class ProductHeroScene {
    constructor(container, options = {}) {
        this.container = container;
        this.canvas = container.querySelector('[data-product-hero-canvas]');
        this.statusLabel = container.querySelector('[data-product-webgl-label]');

        this.variant = container.getAttribute('data-product-scene-variant') || 'whatsapp';
        const rawAccent = (container.getAttribute('data-product-accent') || '#10B981').replace('#', '');
        this.accentHex = Number.parseInt(rawAccent, 16) || 0x10b981;

        this.prefersReducedMotion = Boolean(options.prefersReducedMotion);
        this.isRunning = false;
        this.isInViewport = true;
        this.animationFrameId = null;

        this.pointer = new Vector2(0, 0);
        this.targetPointer = new Vector2(0, 0);
        this.clock = new Clock();
        this.elapsed = 0;

        this.ribbons = [];
        this.orbs = [];
        this.sculptures = [];
        this.disposables = [];

        this.handleResize = this.onResize.bind(this);
        this.handlePointerMove = this.onPointerMove.bind(this);
        this.handlePointerLeave = this.onPointerLeave.bind(this);
        this.handleThemeChange = this.onThemeChange.bind(this);
        this.handleVisibilityChange = this.onVisibilityChange.bind(this);
        this.animate = this.renderLoop.bind(this);
    }

    init() {
        if (!this.canvas) {
            return false;
        }

        try {
            this.renderer = new WebGLRenderer({
                canvas: this.canvas,
                antialias: true,
                alpha: true,
                powerPreference: 'high-performance',
            });
        } catch {
            this.activateFallback();
            return false;
        }

        const width = this.container.clientWidth || 560;
        const height = this.container.clientHeight || 440;
        const isMobile = width < 768;

        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isMobile ? 1.4 : 1.8));
        this.renderer.setSize(width, height, false);
        this.canvas.style.width = '100%';
        this.canvas.style.height = '100%';
        this.renderer.toneMapping = ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.15;

        this.scene = new Scene();
        this.camera = new PerspectiveCamera(35, width / height, 0.1, 80);
        this.camera.position.set(0, 0, isMobile ? 13.4 : 11.4);

        this.rootGroup = new Group();
        this.scene.add(this.rootGroup);

        this.setupLights();
        this.buildVariantGeometry(isMobile);

        this.applyThemePalette(getActiveTheme());
        this.bindEvents();

        this.canvas.classList.remove('opacity-0', 'hidden');
        this.canvas.classList.add('opacity-100');

        if (this.statusLabel) {
            this.statusLabel.textContent = this.prefersReducedMotion
                ? '3D Product Stage · Static Motion'
                : '3D Product Stage Active';
        }

        this.renderSingleFrame(0.45);

        if (!this.prefersReducedMotion) {
            this.start();
        }

        return true;
    }

    setupLights() {
        const ambient = new AmbientLight(0xffffff, 1.95);
        const key = new DirectionalLight(0xffffff, 2.45);
        key.position.set(4.5, 6.5, 7.5);

        const rim = new DirectionalLight(this.accentHex, 1.55);
        rim.position.set(-5.5, -3.5, 5.2);

        const accentPoint = new PointLight(this.accentHex, 10, 22, 1.5);
        accentPoint.position.set(-4.2, 2.8, 3.8);

        this.scene.add(ambient, key, rim, accentPoint);
    }

    getCurvePresets() {
        switch (this.variant) {
            case 'voice':
                return [
                    {
                        points: [[-5.6, 2.45, -0.7], [-3.3, 3.05, -0.3], [-0.9, 2.25, -0.4], [1.5, 3.0, -0.3], [3.8, 2.3, -0.4], [5.6, 2.75, -0.7]],
                        radius: 0.072,
                        useAccent: true,
                        speed: 0.14,
                    },
                    {
                        points: [[-5.6, -2.35, -0.7], [-3.1, -2.95, -0.3], [-0.7, -2.15, -0.4], [1.7, -2.9, -0.3], [3.9, -2.25, -0.4], [5.6, -2.65, -0.7]],
                        radius: 0.066,
                        useAccent: false,
                        speed: 0.115,
                    },
                ];
            case 'email':
                return [
                    {
                        points: [[-5.6, 0.5, -0.8], [-3.8, 2.55, -0.35], [0.8, 2.95, -0.3], [5.5, 2.35, -0.7]],
                        radius: 0.074,
                        useAccent: true,
                        speed: 0.135,
                    },
                    {
                        points: [[-5.6, -0.5, -0.8], [-3.7, -2.45, -0.35], [0.9, -2.85, -0.3], [5.5, -2.25, -0.7]],
                        radius: 0.066,
                        useAccent: false,
                        speed: 0.11,
                    },
                ];
            case 'bi':
                return [
                    {
                        points: [[-5.5, -2.55, -0.7], [-3.2, -2.1, -0.4], [0.4, 2.55, -0.35], [3.4, 2.85, -0.3], [5.5, 2.95, -0.65]],
                        radius: 0.076,
                        useAccent: true,
                        speed: 0.11,
                    },
                    {
                        points: [[-5.5, 2.45, -0.8], [-1.8, 2.85, -0.4], [2.0, -2.5, -0.4], [5.5, -2.65, -0.75]],
                        radius: 0.058,
                        useAccent: false,
                        speed: 0.095,
                    },
                ];
            case 'ecommerce':
                return [
                    {
                        points: [[-5.4, 2.5, -0.65], [0.0, 3.05, -0.25], [5.4, 2.35, -0.65]],
                        radius: 0.075,
                        useAccent: true,
                        speed: 0.125,
                    },
                    {
                        points: [[5.4, -2.35, -0.65], [0.0, -2.95, -0.25], [-5.4, -2.45, -0.65]],
                        radius: 0.068,
                        useAccent: false,
                        speed: 0.125,
                    },
                ];
            default:
                return [
                    {
                        points: [[-5.5, 2.35, -0.9], [-2.5, 2.95, -0.3], [0.9, 2.45, -0.45], [3.6, 2.85, -0.25], [5.5, 1.95, -0.8]],
                        radius: 0.076,
                        useAccent: true,
                        speed: 0.12,
                    },
                    {
                        points: [[-5.5, -2.15, -0.85], [-2.6, -2.85, -0.25], [0.5, -2.35, -0.45], [3.3, -2.75, -0.3], [5.5, -1.85, -0.85]],
                        radius: 0.068,
                        useAccent: false,
                        speed: 0.1,
                    },
                ];
        }
    }

    buildVariantGeometry(isMobile) {
        const configs = this.getCurvePresets();
        const orbGeo = new SphereGeometry(0.175, 22, 22);
        this.disposables.push(orbGeo);

        configs.forEach((cfg) => {
            const curve = new CatmullRomCurve3(cfg.points.map((p) => new Vector3(p[0], p[1], p[2])));
            const geo = new TubeGeometry(curve, isMobile ? 48 : 76, cfg.radius, 16, false);
            const mat = new MeshPhysicalMaterial({
                color: cfg.useAccent ? this.accentHex : 0x2563eb,
                roughness: 0.16,
                metalness: 0.2,
                clearcoat: 1.0,
                clearcoatRoughness: 0.08,
                transparent: true,
                opacity: 0.42,
            });

            const mesh = new Mesh(geo, mat);
            this.rootGroup.add(mesh);
            this.ribbons.push({ mesh, mat, useAccent: cfg.useAccent });
            this.disposables.push(geo, mat);

            for (let i = 0; i < 2; i++) {
                const orbMat = new MeshPhysicalMaterial({
                    color: 0xffffff,
                    emissive: cfg.useAccent ? this.accentHex : 0x2563eb,
                    emissiveIntensity: 0.52,
                    roughness: 0.12,
                    clearcoat: 1.0,
                    transparent: true,
                    opacity: 0.82,
                });
                const orb = new Mesh(orbGeo, orbMat);
                const progress = (i * 0.5 + (cfg.useAccent ? 0.14 : 0.36)) % 1;
                orb.position.copy(curve.getPointAt(progress));

                this.rootGroup.add(orb);
                this.orbs.push({
                    mesh: orb,
                    mat: orbMat,
                    curve,
                    progress,
                    speed: cfg.speed * (0.9 + i * 0.18),
                    useAccent: cfg.useAccent,
                });
                this.disposables.push(orbMat);
            }
        });

        const cornerAnchors = [
            { pos: [-4.65, 2.45, -0.35], useAccent: true, phase: 0.3 },
            { pos: [4.65, -2.35, -0.35], useAccent: false, phase: 2.1 },
            { pos: [4.55, 2.35, -0.5], useAccent: true, phase: 3.6 },
        ];

        let satGeo = null;
        if (this.variant === 'appointment' || this.variant === 'voice' || this.variant === 'crm') {
            satGeo = new TorusGeometry(0.5, 0.04, 16, 52);
        } else if (this.variant === 'chatbot' || this.variant === 'bi') {
            satGeo = new IcosahedronGeometry(0.36, 0);
        } else {
            satGeo = new OctahedronGeometry(0.36, 0);
        }
        this.disposables.push(satGeo);

        cornerAnchors.forEach((anchor, idx) => {
            if (isMobile && idx === 2) return;
            const satMat = new MeshPhysicalMaterial({
                color: anchor.useAccent ? this.accentHex : 0x2563eb,
                roughness: 0.15,
                metalness: 0.22,
                clearcoat: 1.0,
                flatShading: true,
                transparent: true,
                opacity: 0.46,
            });
            const satMesh = new Mesh(satGeo, satMat);
            satMesh.position.set(anchor.pos[0], anchor.pos[1], anchor.pos[2]);
            this.rootGroup.add(satMesh);
            this.sculptures.push({
                mesh: satMesh,
                mat: satMat,
                baseY: anchor.pos[1],
                phase: anchor.phase,
                useAccent: anchor.useAccent,
            });
            this.disposables.push(satMat);
        });
    }

    applyThemePalette(theme) {
        const isDark = theme === 'dark';

        this.ribbons.forEach((r) => {
            if (r.useAccent) {
                r.mat.color.setHex(this.accentHex);
                r.mat.opacity = isDark ? 0.46 : 0.32;
            } else {
                r.mat.color.setHex(isDark ? 0x60a5fa : 0x2563eb);
                r.mat.opacity = isDark ? 0.42 : 0.28;
            }
        });

        this.orbs.forEach((o) => {
            o.mat.emissive.setHex(o.useAccent ? this.accentHex : (isDark ? 0x60a5fa : 0x2563eb));
        });

        this.sculptures.forEach((s) => {
            s.mat.color.setHex(s.useAccent ? this.accentHex : (isDark ? 0x60a5fa : 0x2563eb));
            s.mat.opacity = isDark ? 0.54 : 0.38;
        });

        if (!this.isRunning) {
            this.renderSingleFrame(this.elapsed || 0.45);
        }
    }

    bindEvents() {
        window.addEventListener('resize', this.handleResize, { passive: true });
        window.addEventListener('flowiq:theme-changed', this.handleThemeChange);
        document.addEventListener('visibilitychange', this.handleVisibilityChange);
        this.container.addEventListener('pointermove', this.handlePointerMove, { passive: true });
        this.container.addEventListener('pointerleave', this.handlePointerLeave, { passive: true });

        if ('IntersectionObserver' in window) {
            this.observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        this.isInViewport = entry.isIntersecting;
                        this.evaluateRunState();
                    });
                },
                { threshold: 0.05 }
            );
            this.observer.observe(this.container);
        }
    }

    onPointerMove(event) {
        if (this.prefersReducedMotion) return;
        const rect = this.container.getBoundingClientRect();
        const x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
        const y = -((event.clientY - rect.top) / rect.height) * 2 + 1;
        this.targetPointer.set(MathUtils.clamp(x, -1, 1), MathUtils.clamp(y, -1, 1));
    }

    onPointerLeave() {
        this.targetPointer.set(0, 0);
    }

    onThemeChange(event) {
        this.applyThemePalette(event.detail?.theme || getActiveTheme());
    }

    onVisibilityChange() {
        this.evaluateRunState();
    }

    onResize() {
        if (!this.renderer || !this.camera || !this.container) return;
        const width = this.container.clientWidth || 560;
        const height = this.container.clientHeight || 440;
        this.camera.aspect = width / height;
        this.camera.position.z = width < 640 ? 13.4 : 11.4;
        this.camera.updateProjectionMatrix();
        this.renderer.setSize(width, height, false);
        if (!this.isRunning) {
            this.renderSingleFrame(this.elapsed || 0.45);
        }
    }

    evaluateRunState() {
        const shouldRun = !this.prefersReducedMotion && this.isInViewport && !document.hidden;
        if (shouldRun && !this.isRunning) {
            this.start();
        } else if (!shouldRun && this.isRunning) {
            this.stop();
        }
    }

    start() {
        if (this.isRunning) return;
        this.isRunning = true;
        this.clock.getDelta();
        this.animationFrameId = window.requestAnimationFrame(this.animate);
    }

    stop() {
        this.isRunning = false;
        if (this.animationFrameId) {
            window.cancelAnimationFrame(this.animationFrameId);
            this.animationFrameId = null;
        }
    }

    renderSingleFrame(dt = 0.016) {
        this.elapsed += dt;
        this.pointer.lerp(this.targetPointer, 0.065);

        if (this.rootGroup) {
            this.rootGroup.rotation.y = this.pointer.x * 0.11 + Math.sin(this.elapsed * 0.34) * 0.032;
            this.rootGroup.rotation.x = -this.pointer.y * 0.085 + Math.cos(this.elapsed * 0.27) * 0.022;
        }

        this.orbs.forEach((orb) => {
            orb.progress = (orb.progress + dt * orb.speed) % 1;
            orb.mesh.position.copy(orb.curve.getPointAt(orb.progress));
        });

        this.sculptures.forEach((s) => {
            s.mesh.position.y = s.baseY + Math.sin(this.elapsed * 1.15 + s.phase) * 0.14;
            s.mesh.rotation.y += dt * 0.4;
            s.mesh.rotation.x += dt * 0.22;
        });

        if (this.renderer && this.scene && this.camera) {
            this.renderer.render(this.scene, this.camera);
        }
    }

    renderLoop() {
        if (!this.isRunning) return;
        const delta = Math.min(this.clock.getDelta(), 0.05);
        this.renderSingleFrame(delta);
        this.animationFrameId = window.requestAnimationFrame(this.animate);
    }

    activateFallback() {
        this.stop();
        if (this.canvas) {
            this.canvas.classList.add('hidden');
        }
        if (this.statusLabel) {
            this.statusLabel.textContent = 'Static Preview · WebGL Fallback';
        }
    }

    dispose() {
        this.stop();
        window.removeEventListener('resize', this.handleResize);
        window.removeEventListener('flowiq:theme-changed', this.handleThemeChange);
        document.removeEventListener('visibilitychange', this.handleVisibilityChange);
        if (this.observer) this.observer.disconnect();
        this.disposables.forEach((d) => {
            if (d && typeof d.dispose === 'function') d.dispose();
        });
        if (this.renderer) this.renderer.dispose();
    }
}
