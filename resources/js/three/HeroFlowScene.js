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
import { SphereGeometry } from 'three/src/geometries/SphereGeometry.js';
import { TubeGeometry } from 'three/src/geometries/TubeGeometry.js';
import { MeshBasicMaterial } from 'three/src/materials/MeshBasicMaterial.js';
import { MeshPhysicalMaterial } from 'three/src/materials/MeshPhysicalMaterial.js';
import { PerspectiveCamera } from 'three/src/cameras/PerspectiveCamera.js';
import { Scene } from 'three/src/scenes/Scene.js';
import { WebGLRenderer } from 'three/src/renderers/WebGLRenderer.js';
import { getActiveTheme } from '../ui/themeToggle';

/**
 * FlowIQ "Intelligence in Motion" Sculptural 3D Ribbon & Connected Flow Engine.
 *
 * Designed for a clean, modern enterprise aesthetic:
 *   - Smooth flowing 3D ribbons (TubeGeometry along harmonic Catmull-Rom curves)
 *   - Soft glass-like connected nodes gliding smoothly along the curves
 *   - Refined corporate blue palette (#2563EB, #3B82F6, #60A5FA) that adapts to Light and Dark themes
 *   - Subtle cursor parallax and off-screen IntersectionObserver pausing
 */
export class HeroFlowScene {
    constructor(container, options = {}) {
        this.container = container;
        this.canvas = container.querySelector('[data-hero-canvas]');
        this.fallbackEl = container.querySelector('[data-hero-fallback]');
        this.statusBadgeEl = document.querySelector('[data-webgl-status-label]');

        this.prefersReducedMotion = Boolean(options.prefersReducedMotion);
        this.isRunning = false;
        this.isInViewport = true;
        this.animationFrameId = null;

        this.pointer = new Vector2(0, 0);
        this.targetPointer = new Vector2(0, 0);
        this.clock = new Clock();
        this.elapsed = 0;

        this.ribbons = [];
        this.gliders = [];
        this.anchorNodes = [];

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
            this.activateFallback('WebGL context rejected');
            return false;
        }

        const width = this.container.clientWidth || 640;
        const height = this.container.clientHeight || 460;
        const maxPixelRatio = width < 768 ? 1.5 : 1.75;

        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, maxPixelRatio));
        this.renderer.setSize(width, height, false);
        this.canvas.style.width = '100%';
        this.canvas.style.height = '100%';
        this.renderer.toneMapping = ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.1;

        this.scene = new Scene();

        this.camera = new PerspectiveCamera(38, width / height, 0.1, 100);
        this.camera.position.set(0, 0.1, 12.2);

        this.rootGroup = new Group();
        this.scene.add(this.rootGroup);

        this.setupLights();
        this.buildFlowingRibbons();
        this.buildAnchorNodes();

        this.applyThemePalette(getActiveTheme());
        this.bindEvents();

        if (this.fallbackEl) {
            this.fallbackEl.classList.add('hidden');
        }
        this.canvas.classList.remove('opacity-0', 'hidden');
        this.canvas.classList.add('opacity-100');

        if (this.statusBadgeEl) {
            this.statusBadgeEl.textContent = 'Live 3D Flow Visual Active';
        }

        this.renderSingleFrame(0.5);

        if (!this.prefersReducedMotion) {
            this.start();
        }

        return true;
    }

    setupLights() {
        this.ambientLight = new AmbientLight(0xffffff, 1.8);
        this.scene.add(this.ambientLight);

        this.dirLight = new DirectionalLight(0xffffff, 2.2);
        this.dirLight.position.set(4, 6, 7);
        this.scene.add(this.dirLight);

        this.blueLight = new PointLight(0x2563eb, 12, 22, 1.4);
        this.blueLight.position.set(-3.5, 2.5, 4.5);
        this.scene.add(this.blueLight);

        this.skyLight = new PointLight(0x60a5fa, 10, 22, 1.4);
        this.skyLight.position.set(3.8, -2.2, 4.2);
        this.scene.add(this.skyLight);
    }

    buildFlowingRibbons() {
        const ribbonConfigs = [
            {
                points: [
                    [-5.2, -0.9, -0.6],
                    [-2.4, 1.45, 0.7],
                    [0.2, -0.35, 1.1],
                    [2.6, 1.25, 0.3],
                    [5.2, 0.3, -0.5],
                ],
                radius: 0.095,
                color: 0x2563eb,
                gliderCount: 3,
                speed: 0.14,
            },
            {
                points: [
                    [-5.0, 1.2, -0.4],
                    [-2.1, -1.15, 0.5],
                    [0.4, 0.95, 0.8],
                    [2.8, -0.95, 0.5],
                    [5.1, -0.2, -0.4],
                ],
                radius: 0.075,
                color: 0x3b82f6,
                gliderCount: 2,
                speed: 0.11,
            },
            {
                points: [
                    [-4.8, 0.15, -1.1],
                    [-1.8, 0.35, -0.3],
                    [0.0, -1.35, 0.4],
                    [2.2, 0.25, 0.9],
                    [4.9, 1.1, -0.7],
                ],
                radius: 0.055,
                color: 0x60a5fa,
                gliderCount: 2,
                speed: 0.17,
            },
        ];

        const gliderGeo = new SphereGeometry(0.18, 24, 24);

        ribbonConfigs.forEach((cfg, idx) => {
            const vectors = cfg.points.map((p) => new Vector3(p[0], p[1], p[2]));
            const curve = new CatmullRomCurve3(vectors);
            const tubeGeo = new TubeGeometry(curve, 84, cfg.radius, 16, false);

            const tubeMat = new MeshPhysicalMaterial({
                color: cfg.color,
                roughness: 0.22,
                metalness: 0.15,
                clearcoat: 0.85,
                clearcoatRoughness: 0.15,
                transparent: true,
                opacity: idx === 0 ? 0.92 : 0.76,
            });

            const mesh = new Mesh(tubeGeo, tubeMat);
            this.rootGroup.add(mesh);
            this.ribbons.push({ mesh, mat: tubeMat, curve, baseColor: cfg.color, idx });

            for (let g = 0; g < cfg.gliderCount; g++) {
                const gliderMat = new MeshPhysicalMaterial({
                    color: 0xffffff,
                    emissive: cfg.color,
                    emissiveIntensity: 0.55,
                    roughness: 0.15,
                    metalness: 0.1,
                    clearcoat: 1.0,
                });
                const gliderMesh = new Mesh(gliderGeo, gliderMat);
                const progress = (idx * 0.23 + g / cfg.gliderCount) % 1;
                gliderMesh.position.copy(curve.getPointAt(progress));

                this.rootGroup.add(gliderMesh);
                this.gliders.push({
                    mesh: gliderMesh,
                    mat: gliderMat,
                    curve,
                    progress,
                    speed: cfg.speed * (0.9 + g * 0.12),
                });
            }
        });
    }

    buildAnchorNodes() {
        const nodePositions = [
            { pos: [-2.2, 1.15, 0.7], size: 0.34, primary: true, phase: 0.4 },
            { pos: [0.25, 0.3, 1.05], size: 0.46, primary: true, phase: 1.5 },
            { pos: [2.5, 0.85, 0.5], size: 0.36, primary: false, phase: 2.6 },
            { pos: [-1.7, -0.95, 0.5], size: 0.28, primary: false, phase: 3.4 },
            { pos: [2.1, -0.8, 0.6], size: 0.30, primary: true, phase: 4.2 },
        ];

        const sphereGeo = new SphereGeometry(1, 28, 28);

        nodePositions.forEach((n) => {
            const mat = new MeshPhysicalMaterial({
                color: n.primary ? 0x2563eb : 0x60a5fa,
                roughness: 0.18,
                metalness: 0.12,
                clearcoat: 0.95,
                clearcoatRoughness: 0.1,
            });

            const mesh = new Mesh(sphereGeo, mat);
            mesh.scale.setScalar(n.size);
            mesh.position.set(n.pos[0], n.pos[1], n.pos[2]);

            // Subtle outer ring halo
            const haloGeo = new SphereGeometry(1.32, 20, 20);
            const haloMat = new MeshBasicMaterial({
                color: n.primary ? 0x2563eb : 0x60a5fa,
                transparent: true,
                opacity: 0.14,
            });
            const halo = new Mesh(haloGeo, haloMat);
            mesh.add(halo);

            this.rootGroup.add(mesh);
            this.anchorNodes.push({
                mesh,
                mat,
                haloMat,
                basePos: new Vector3(n.pos[0], n.pos[1], n.pos[2]),
                baseScale: n.size,
                primary: n.primary,
                phase: n.phase,
            });
        });
    }

    applyThemePalette(theme) {
        const isDark = theme === 'dark';

        this.ribbons.forEach((r) => {
            if (r.idx === 0) {
                r.mat.color.setHex(isDark ? 0x3b82f6 : 0x2563eb);
            } else if (r.idx === 1) {
                r.mat.color.setHex(isDark ? 0x60a5fa : 0x3b82f6);
            } else {
                r.mat.color.setHex(isDark ? 0x93c5fd : 0x60a5fa);
            }
        });

        this.anchorNodes.forEach((n) => {
            const hex = n.primary
                ? isDark ? 0x3b82f6 : 0x2563eb
                : isDark ? 0x60a5fa : 0x3b82f6;
            n.mat.color.setHex(hex);
            n.haloMat.color.setHex(hex);
            n.haloMat.opacity = isDark ? 0.22 : 0.14;
        });

        this.gliders.forEach((g) => {
            g.mat.color.setHex(isDark ? 0xf8fafc : 0xffffff);
            g.mat.emissive.setHex(isDark ? 0x60a5fa : 0x2563eb);
        });

        if (!this.isRunning) {
            this.renderSingleFrame(this.elapsed || 0.5);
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

        this.targetPointer.set(
            MathUtils.clamp(x, -1, 1),
            MathUtils.clamp(y, -1, 1)
        );
    }

    onPointerLeave() {
        this.targetPointer.set(0, 0);
    }

    onThemeChange(event) {
        const nextTheme = event.detail?.theme || getActiveTheme();
        this.applyThemePalette(nextTheme);
    }

    onVisibilityChange() {
        this.evaluateRunState();
    }

    onResize() {
        if (!this.renderer || !this.camera || !this.container) return;
        const width = this.container.clientWidth || 640;
        const height = this.container.clientHeight || 460;

        this.camera.aspect = width / height;
        this.camera.position.z = width < 640 ? 14.2 : 12.2;
        this.camera.updateProjectionMatrix();

        this.renderer.setSize(width, height, false);
        if (!this.isRunning) {
            this.renderSingleFrame(this.elapsed || 0.5);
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
        this.updateScene(dt);
        if (this.renderer && this.scene && this.camera) {
            this.renderer.render(this.scene, this.camera);
        }
    }

    updateScene(delta) {
        this.elapsed += delta;
        this.pointer.lerp(this.targetPointer, 0.05);

        if (this.rootGroup) {
            this.rootGroup.rotation.y = this.pointer.x * 0.16 + Math.sin(this.elapsed * 0.35) * 0.05;
            this.rootGroup.rotation.x = -this.pointer.y * 0.10 + Math.cos(this.elapsed * 0.28) * 0.03;
        }

        this.anchorNodes.forEach((node) => {
            node.mesh.position.y = node.basePos.y + Math.sin(this.elapsed * 1.2 + node.phase) * 0.12;
            const scale = node.baseScale * (1 + Math.sin(this.elapsed * 1.6 + node.phase) * 0.05);
            node.mesh.scale.setScalar(scale);
        });

        this.gliders.forEach((glider) => {
            glider.progress = (glider.progress + delta * glider.speed) % 1;
            const pos = glider.curve.getPointAt(glider.progress);
            glider.mesh.position.copy(pos);
        });
    }

    renderLoop() {
        if (!this.isRunning) return;
        const delta = Math.min(this.clock.getDelta(), 0.05);
        this.renderSingleFrame(delta);
        this.animationFrameId = window.requestAnimationFrame(this.animate);
    }

    activateFallback() {
        this.stop();
        if (this.canvas) this.canvas.classList.add('hidden');
        if (this.fallbackEl) {
            this.fallbackEl.classList.remove('hidden');
            this.fallbackEl.classList.add('flex');
        }
    }
}
