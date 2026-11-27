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
import { MeshBasicMaterial } from 'three/src/materials/MeshBasicMaterial.js';
import { MeshPhysicalMaterial } from 'three/src/materials/MeshPhysicalMaterial.js';
import { PerspectiveCamera } from 'three/src/cameras/PerspectiveCamera.js';
import { Scene } from 'three/src/scenes/Scene.js';
import { WebGLRenderer } from 'three/src/renderers/WebGLRenderer.js';
import { getActiveTheme } from '../ui/themeToggle';

/**
 * FlowIQ "Intelligence in Motion" Sculptural 3D Hero Engine (Milestone B).
 *
 * Combines:
 *   - Central sculptural clearcoat core & precision intersecting orbital rings
 *   - Four interwoven 3D flowing ribbons (TubeGeometry along harmonic Catmull-Rom curves)
 *   - Floating glass/metallic signal spheres and geometric satellites gliding in 3D space
 *   - 4-point studio lighting balanced for both Light (#FFFFFF/#F8FAFC) and Navy Dark (#0B1120) themes
 *   - Smooth cursor parallax, IntersectionObserver off-screen pausing, and WebGL resource disposal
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

        const width = this.container.clientWidth || 640;
        const height = this.container.clientHeight || 480;
        const isMobile = width < 768;
        const maxPixelRatio = isMobile ? 1.5 : 1.85;

        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, maxPixelRatio));
        this.renderer.setSize(width, height, false);
        this.canvas.style.width = '100%';
        this.canvas.style.height = '100%';
        this.renderer.toneMapping = ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.15;

        this.scene = new Scene();

        this.camera = new PerspectiveCamera(36, width / height, 0.1, 100);
        this.camera.position.set(0, 0.15, isMobile ? 14.2 : 12.0);

        this.rootGroup = new Group();
        this.scene.add(this.rootGroup);

        this.setupStudioLights();
        this.buildSculpturalCore();
        this.buildFlowingRibbons(isMobile);
        this.buildFloatingSatellites();

        this.applyThemePalette(getActiveTheme());
        this.bindEvents();

        if (this.fallbackEl) {
            this.fallbackEl.classList.add('hidden');
        }
        this.canvas.classList.remove('opacity-0', 'hidden');
        this.canvas.classList.add('opacity-100');

        if (this.statusBadgeEl) {
            this.statusBadgeEl.textContent = 'Interactive 3D Visual Active';
        }

        this.renderSingleFrame(0.6);

        if (!this.prefersReducedMotion) {
            this.start();
        }

        return true;
    }

    setupStudioLights() {
        this.ambientLight = new AmbientLight(0xffffff, 1.85);
        this.scene.add(this.ambientLight);

        this.keyLight = new DirectionalLight(0xffffff, 2.5);
        this.keyLight.position.set(5, 7, 8);
        this.scene.add(this.keyLight);

        this.rimLight = new DirectionalLight(0x93c5fd, 1.6);
        this.rimLight.position.set(-6, -4, 5);
        this.scene.add(this.rimLight);

        this.bluePointLight = new PointLight(0x2563eb, 14, 24, 1.4);
        this.bluePointLight.position.set(-3.2, 2.6, 4.8);
        this.scene.add(this.bluePointLight);

        this.softPointLight = new PointLight(0x60a5fa, 12, 24, 1.4);
        this.softPointLight.position.set(3.5, -2.4, 4.5);
        this.scene.add(this.softPointLight);
    }

    buildSculpturalCore() {
        this.coreGroup = new Group();
        this.rootGroup.add(this.coreGroup);

        // Inner faceted sculptural jewel
        const coreGeo = new IcosahedronGeometry(0.92, 1);
        this.coreMat = new MeshPhysicalMaterial({
            color: 0x2563eb,
            emissive: 0x1d4ed8,
            emissiveIntensity: 0.22,
            roughness: 0.14,
            metalness: 0.25,
            clearcoat: 1.0,
            clearcoatRoughness: 0.08,
            flatShading: true,
        });
        this.coreMesh = new Mesh(coreGeo, this.coreMat);
        this.coreGroup.add(this.coreMesh);

        // Translucent outer glass shell
        const shellGeo = new SphereGeometry(1.24, 32, 32);
        this.shellMat = new MeshPhysicalMaterial({
            color: 0x60a5fa,
            roughness: 0.1,
            metalness: 0.05,
            clearcoat: 1.0,
            transparent: true,
            opacity: 0.18,
        });
        this.shellMesh = new Mesh(shellGeo, this.shellMat);
        this.coreGroup.add(this.shellMesh);

        // Two precision sculptural orbital rings
        const ringGeo1 = new TorusGeometry(1.75, 0.028, 16, 100);
        const ringGeo2 = new TorusGeometry(2.18, 0.02, 16, 100);

        this.ringMat1 = new MeshPhysicalMaterial({
            color: 0x2563eb,
            roughness: 0.2,
            metalness: 0.3,
            clearcoat: 0.9,
            transparent: true,
            opacity: 0.72,
        });

        this.ringMat2 = new MeshPhysicalMaterial({
            color: 0x60a5fa,
            roughness: 0.2,
            metalness: 0.25,
            clearcoat: 0.9,
            transparent: true,
            opacity: 0.52,
        });

        this.ring1 = new Mesh(ringGeo1, this.ringMat1);
        this.ring1.rotation.set(Math.PI * 0.34, Math.PI * 0.14, 0);

        this.ring2 = new Mesh(ringGeo2, this.ringMat2);
        this.ring2.rotation.set(-Math.PI * 0.28, -Math.PI * 0.2, Math.PI * 0.18);

        this.coreGroup.add(this.ring1, this.ring2);
        this.disposables.push(coreGeo, shellGeo, ringGeo1, ringGeo2, this.coreMat, this.shellMat, this.ringMat1, this.ringMat2);
    }

    buildFlowingRibbons(isMobile) {
        const ribbonConfigs = [
            {
                points: [
                    [-5.3, -1.1, -0.7],
                    [-2.5, 1.55, 0.75],
                    [0.0, 0.0, 1.25],
                    [2.5, 1.35, 0.45],
                    [5.3, 0.35, -0.55],
                ],
                radius: 0.105,
                color: 0x2563eb,
                gliderCount: isMobile ? 2 : 3,
                speed: 0.13,
            },
            {
                points: [
                    [-5.1, 1.3, -0.45],
                    [-2.2, -1.25, 0.55],
                    [0.15, 0.85, 0.95],
                    [2.7, -1.05, 0.55],
                    [5.2, -0.25, -0.45],
                ],
                radius: 0.08,
                color: 0x3b82f6,
                gliderCount: 2,
                speed: 0.105,
            },
            {
                points: [
                    [-4.9, 0.15, -1.1],
                    [-1.8, 0.45, -0.2],
                    [0.0, -1.45, 0.5],
                    [2.1, 0.35, 0.95],
                    [4.95, 1.15, -0.7],
                ],
                radius: 0.06,
                color: 0x60a5fa,
                gliderCount: 2,
                speed: 0.16,
            },
            {
                points: [
                    [-4.7, -0.45, 0.4],
                    [-1.5, -0.35, 1.1],
                    [0.3, 1.5, -0.2],
                    [2.4, -0.25, -0.5],
                    [4.8, -1.15, 0.3],
                ],
                radius: 0.048,
                color: 0x0f172a,
                gliderCount: isMobile ? 1 : 2,
                speed: 0.12,
            },
        ];

        const gliderGeo = new SphereGeometry(0.17, 24, 24);
        this.disposables.push(gliderGeo);

        ribbonConfigs.forEach((cfg, idx) => {
            const vectors = cfg.points.map((p) => new Vector3(p[0], p[1], p[2]));
            const curve = new CatmullRomCurve3(vectors);
            const tubeSegments = isMobile ? 64 : 92;
            const tubeGeo = new TubeGeometry(curve, tubeSegments, cfg.radius, 16, false);

            const tubeMat = new MeshPhysicalMaterial({
                color: cfg.color,
                roughness: 0.2,
                metalness: 0.18,
                clearcoat: 0.9,
                clearcoatRoughness: 0.12,
                transparent: true,
                opacity: idx === 0 ? 0.94 : idx === 3 ? 0.55 : 0.8,
            });

            const mesh = new Mesh(tubeGeo, tubeMat);
            this.rootGroup.add(mesh);
            this.ribbons.push({ mesh, mat: tubeMat, curve, idx });
            this.disposables.push(tubeGeo, tubeMat);

            for (let g = 0; g < cfg.gliderCount; g++) {
                const gliderMat = new MeshPhysicalMaterial({
                    color: 0xffffff,
                    emissive: idx === 3 ? 0x2563eb : cfg.color,
                    emissiveIntensity: 0.55,
                    roughness: 0.12,
                    metalness: 0.1,
                    clearcoat: 1.0,
                });
                const gliderMesh = new Mesh(gliderGeo, gliderMat);
                const progress = (idx * 0.21 + g / cfg.gliderCount) % 1;
                gliderMesh.position.copy(curve.getPointAt(progress));

                this.rootGroup.add(gliderMesh);
                this.gliders.push({
                    mesh: gliderMesh,
                    mat: gliderMat,
                    curve,
                    progress,
                    speed: cfg.speed * (0.92 + g * 0.11),
                });
                this.disposables.push(gliderMat);
            }
        });
    }

    buildFloatingSatellites() {
        const nodePositions = [
            { pos: [-2.45, 1.35, 0.75], size: 0.32, type: 'sphere', primary: true, phase: 0.4 },
            { pos: [2.5, 1.05, 0.55], size: 0.34, type: 'sphere', primary: false, phase: 1.8 },
            { pos: [-1.85, -1.1, 0.55], size: 0.27, type: 'octa', primary: false, phase: 2.9 },
            { pos: [2.25, -0.9, 0.65], size: 0.29, type: 'sphere', primary: true, phase: 3.7 },
            { pos: [-3.6, 0.15, 0.2], size: 0.22, type: 'octa', primary: true, phase: 4.5 },
            { pos: [3.65, 0.1, 0.2], size: 0.24, type: 'octa', primary: false, phase: 5.2 },
        ];

        const sphereGeo = new SphereGeometry(1, 28, 28);
        const octaGeo = new OctahedronGeometry(1, 0);
        const haloGeo = new SphereGeometry(1.36, 20, 20);
        this.disposables.push(sphereGeo, octaGeo, haloGeo);

        nodePositions.forEach((n) => {
            const mat = new MeshPhysicalMaterial({
                color: n.primary ? 0x2563eb : 0x60a5fa,
                roughness: 0.16,
                metalness: 0.18,
                clearcoat: 0.95,
                clearcoatRoughness: 0.1,
                flatShading: n.type === 'octa',
            });

            const mesh = new Mesh(n.type === 'octa' ? octaGeo : sphereGeo, mat);
            mesh.scale.setScalar(n.size);
            mesh.position.set(n.pos[0], n.pos[1], n.pos[2]);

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
                type: n.type,
                primary: n.primary,
                phase: n.phase,
            });
            this.disposables.push(mat, haloMat);
        });
    }

    applyThemePalette(theme) {
        const isDark = theme === 'dark';

        if (this.coreMat && this.shellMat) {
            this.coreMat.color.setHex(isDark ? 0x3b82f6 : 0x2563eb);
            this.coreMat.emissive.setHex(isDark ? 0x2563eb : 0x1d4ed8);
            this.shellMat.color.setHex(isDark ? 0x93c5fd : 0x60a5fa);
            this.shellMat.opacity = isDark ? 0.22 : 0.16;
        }

        if (this.ringMat1 && this.ringMat2) {
            this.ringMat1.color.setHex(isDark ? 0x60a5fa : 0x2563eb);
            this.ringMat2.color.setHex(isDark ? 0x93c5fd : 0x3b82f6);
        }

        this.ribbons.forEach((r) => {
            if (r.idx === 0) {
                r.mat.color.setHex(isDark ? 0x3b82f6 : 0x2563eb);
            } else if (r.idx === 1) {
                r.mat.color.setHex(isDark ? 0x60a5fa : 0x3b82f6);
            } else if (r.idx === 2) {
                r.mat.color.setHex(isDark ? 0x93c5fd : 0x60a5fa);
            } else {
                r.mat.color.setHex(isDark ? 0x1e293b : 0x0f172a);
                r.mat.opacity = isDark ? 0.7 : 0.45;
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
            this.renderSingleFrame(this.elapsed || 0.6);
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
        const height = this.container.clientHeight || 480;

        this.camera.aspect = width / height;
        this.camera.position.z = width < 640 ? 14.2 : 12.0;
        this.camera.updateProjectionMatrix();

        this.renderer.setSize(width, height, false);
        if (!this.isRunning) {
            this.renderSingleFrame(this.elapsed || 0.6);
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
        this.pointer.lerp(this.targetPointer, 0.055);

        if (this.rootGroup) {
            this.rootGroup.rotation.y = this.pointer.x * 0.18 + Math.sin(this.elapsed * 0.32) * 0.05;
            this.rootGroup.rotation.x = -this.pointer.y * 0.11 + Math.cos(this.elapsed * 0.25) * 0.035;
        }

        if (this.coreMesh && this.ring1 && this.ring2) {
            this.coreMesh.rotation.y += delta * 0.35;
            this.coreMesh.rotation.x += delta * 0.18;
            this.ring1.rotation.z += delta * 0.38;
            this.ring2.rotation.z -= delta * 0.28;
        }

        this.anchorNodes.forEach((node) => {
            node.mesh.position.y = node.basePos.y + Math.sin(this.elapsed * 1.25 + node.phase) * 0.12;
            if (node.type === 'octa') {
                node.mesh.rotation.y += delta * 0.55;
                node.mesh.rotation.x += delta * 0.25;
            }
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

    dispose() {
        this.stop();
        window.removeEventListener('resize', this.handleResize);
        window.removeEventListener('flowiq:theme-changed', this.handleThemeChange);
        document.removeEventListener('visibilitychange', this.handleVisibilityChange);
        if (this.observer) this.observer.disconnect();
        this.disposables.forEach((item) => {
            if (item && typeof item.dispose === 'function') item.dispose();
        });
        if (this.renderer) this.renderer.dispose();
    }
}
