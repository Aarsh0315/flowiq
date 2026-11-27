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
import { BoxGeometry } from 'three/src/geometries/BoxGeometry.js';
import { SphereGeometry } from 'three/src/geometries/SphereGeometry.js';
import { TorusGeometry } from 'three/src/geometries/TorusGeometry.js';
import { TubeGeometry } from 'three/src/geometries/TubeGeometry.js';
import { MeshBasicMaterial } from 'three/src/materials/MeshBasicMaterial.js';
import { MeshPhysicalMaterial } from 'three/src/materials/MeshPhysicalMaterial.js';
import { PerspectiveCamera } from 'three/src/cameras/PerspectiveCamera.js';
import { Scene } from 'three/src/scenes/Scene.js';
import { WebGLRenderer } from 'three/src/renderers/WebGLRenderer.js';

/**
 * FlowIQ "Intelligence in Motion" Connected Five-Channel 3D Hero Scene (Phase E1).
 *
 * Architectural composition:
 *   - Five floating dark-slate channel interface tiles (representing WhatsApp, Instagram,
 *     AI Chatbots, Email, and AI Voice Agents) with restrained channel accent bars
 *   - Central dark-metallic FlowIQ orchestration hub with warm coral (#FF6D5A) rim trim
 *   - Smooth harmonic connection tubes carrying calm signal pulses from channels -> hub -> business outcome plates
 *   - Gentle cursor parallax, off-screen IntersectionObserver pausing, reduced-motion static frame, and WebGL disposal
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

        this.channelTiles = [];
        this.outcomeTiles = [];
        this.pulses = [];
        this.disposables = [];

        this.handleResize = this.onResize.bind(this);
        this.handlePointerMove = this.onPointerMove.bind(this);
        this.handlePointerLeave = this.onPointerLeave.bind(this);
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
        const isMobile = window.matchMedia('(max-width: 767px)').matches;
        const maxPixelRatio = isMobile ? 1.5 : 1.85;

        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, maxPixelRatio));
        this.renderer.setSize(width, height, false);
        this.canvas.style.width = '100%';
        this.canvas.style.height = '100%';
        this.renderer.toneMapping = ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.18;

        this.scene = new Scene();

        this.camera = new PerspectiveCamera(35, width / height, 0.1, 100);
        this.camera.position.set(0, 0.1, Math.max(11.8, 18 / this.camera.aspect));

        this.rootGroup = new Group();
        this.rootGroup.rotation.set(0.08, -0.14, 0);
        this.scene.add(this.rootGroup);

        this.setupStudioLights();
        this.buildCentralHub();
        this.buildChannelNetwork(isMobile);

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
        const ambient = new AmbientLight(0xf8f8fc, 1.45);
        this.scene.add(ambient);

        const keyLight = new DirectionalLight(0xffffff, 2.4);
        keyLight.position.set(5, 7, 8);
        this.scene.add(keyLight);

        const rimCoral = new DirectionalLight(0xff6d5a, 1.9);
        rimCoral.position.set(-6, 3, 5);
        this.scene.add(rimCoral);

        const coralPoint = new PointLight(0xff6d5a, 16, 22, 1.45);
        coralPoint.position.set(0.2, 0.4, 3.6);
        this.scene.add(coralPoint);

        const coolFill = new PointLight(0x818cf8, 11, 22, 1.5);
        coolFill.position.set(3.8, -2.4, 4.2);
        this.scene.add(coolFill);
    }

    buildCentralHub() {
        this.hubGroup = new Group();
        this.rootGroup.add(this.hubGroup);

        // Sleek dark-metallic central orchestration tile
        const baseGeo = new BoxGeometry(2.15, 2.15, 0.34);
        const baseMat = new MeshPhysicalMaterial({
            color: 0x222231,
            roughness: 0.18,
            metalness: 0.42,
            clearcoat: 1.0,
            clearcoatRoughness: 0.1,
        });
        const baseMesh = new Mesh(baseGeo, baseMat);
        baseMesh.rotation.z = Math.PI * 0.25;
        this.hubGroup.add(baseMesh);

        // Inner raised coral-lit core plate
        const innerGeo = new BoxGeometry(1.32, 1.32, 0.42);
        const innerMat = new MeshPhysicalMaterial({
            color: 0x181825,
            emissive: 0xff6d5a,
            emissiveIntensity: 0.16,
            roughness: 0.14,
            metalness: 0.35,
            clearcoat: 1.0,
        });
        const innerMesh = new Mesh(innerGeo, innerMat);
        innerMesh.rotation.z = Math.PI * 0.25;
        this.hubGroup.add(innerMesh);

        // Center coral focal emblem ring
        const ringGeo = new TorusGeometry(0.42, 0.045, 16, 64);
        const ringMat = new MeshBasicMaterial({
            color: 0xff6d5a,
        });
        this.hubRing = new Mesh(ringGeo, ringMat);
        this.hubRing.position.z = 0.24;
        this.hubGroup.add(this.hubRing);

        // Subtle outer architectural halo ring
        const outerRingGeo = new TorusGeometry(1.78, 0.018, 14, 96);
        const outerRingMat = new MeshPhysicalMaterial({
            color: 0x434358,
            roughness: 0.25,
            metalness: 0.3,
            transparent: true,
            opacity: 0.65,
        });
        this.outerRing = new Mesh(outerRingGeo, outerRingMat);
        this.outerRing.rotation.x = 0.22;
        this.hubGroup.add(this.outerRing);

        this.disposables.push(
            baseGeo,
            baseMat,
            innerGeo,
            innerMat,
            ringGeo,
            ringMat,
            outerRingGeo,
            outerRingMat
        );
    }

    buildChannelNetwork(isMobile) {
        // 5 Public Product Communication Channels (Left / Perimeter)
        const channels = [
            { pos: [-4.15, 2.05, 0.55], accent: 0x10b981, phase: 0.2, speed: 0.16 }, // WhatsApp
            { pos: [-4.45, 0.72, 0.85], accent: 0xff6d5a, phase: 1.1, speed: 0.19 }, // Instagram
            { pos: [-4.35, -0.68, 0.7], accent: 0x60a5fa, phase: 2.2, speed: 0.15 }, // AI Chatbots
            { pos: [-3.95, -1.98, 0.45], accent: 0xf59e0b, phase: 3.1, speed: 0.17 }, // Email
            { pos: [-2.45, 2.55, 0.25], accent: 0x818cf8, phase: 4.2, speed: 0.14 }, // AI Voice
        ];

        // 3 Connected Business Outcome Interfaces (Right)
        const outcomes = [
            { pos: [4.05, 1.55, 0.6], accent: 0xff6d5a, phase: 0.8, speed: 0.16 },
            { pos: [4.35, 0.0, 0.85], accent: 0xf8f8fc, phase: 1.9, speed: 0.18 },
            { pos: [3.95, -1.55, 0.55], accent: 0x10b981, phase: 2.9, speed: 0.15 },
        ];

        const cardGeo = new BoxGeometry(1.42, 0.78, 0.14);
        const stripGeo = new BoxGeometry(0.92, 0.08, 0.17);
        const subStripGeo = new BoxGeometry(0.62, 0.05, 0.165);
        const pulseGeo = new SphereGeometry(0.085, 18, 18);
        this.disposables.push(cardGeo, stripGeo, subStripGeo, pulseGeo);

        const createInterfaceTile = (cfg) => {
            const tileGroup = new Group();
            tileGroup.position.set(cfg.pos[0], cfg.pos[1], cfg.pos[2]);

            const cardMat = new MeshPhysicalMaterial({
                color: 0x222231,
                roughness: 0.22,
                metalness: 0.32,
                clearcoat: 0.9,
                clearcoatRoughness: 0.14,
            });
            const cardMesh = new Mesh(cardGeo, cardMat);
            tileGroup.add(cardMesh);

            const accentMat = new MeshBasicMaterial({ color: cfg.accent });
            const accentMesh = new Mesh(stripGeo, accentMat);
            accentMesh.position.set(-0.12, 0.14, 0.01);
            tileGroup.add(accentMesh);

            const mutedMat = new MeshBasicMaterial({ color: 0x434358 });
            const mutedMesh = new Mesh(subStripGeo, mutedMat);
            mutedMesh.position.set(-0.27, -0.1, 0.01);
            tileGroup.add(mutedMesh);

            this.rootGroup.add(tileGroup);
            this.disposables.push(cardMat, accentMat, mutedMat);

            return {
                group: tileGroup,
                baseY: cfg.pos[1],
                phase: cfg.phase,
            };
        };

        const createConnectionCurve = (startVec, midVec, endVec, colorHex, speed, offset) => {
            const curve = new CatmullRomCurve3([startVec, midVec, endVec]);
            const tubeGeo = new TubeGeometry(curve, isMobile ? 40 : 64, 0.028, 12, false);
            const tubeMat = new MeshPhysicalMaterial({
                color: colorHex,
                roughness: 0.25,
                metalness: 0.2,
                transparent: true,
                opacity: colorHex === 0xff6d5a ? 0.58 : 0.38,
            });
            const tubeMesh = new Mesh(tubeGeo, tubeMat);
            this.rootGroup.add(tubeMesh);
            this.disposables.push(tubeGeo, tubeMat);

            const pulseMat = new MeshBasicMaterial({
                color: colorHex === 0xff6d5a ? 0xff897a : 0xf8f8fc,
            });
            const pulseMesh = new Mesh(pulseGeo, pulseMat);
            pulseMesh.position.copy(curve.getPointAt(offset));
            this.rootGroup.add(pulseMesh);
            this.disposables.push(pulseMat);

            this.pulses.push({
                mesh: pulseMesh,
                curve,
                progress: offset,
                speed,
            });
        };

        // Build 5 Channel Tiles + Inbound Connection Paths to Hub
        channels.forEach((ch, idx) => {
            const tile = createInterfaceTile(ch);
            this.channelTiles.push(tile);

            const start = new Vector3(ch.pos[0] + 0.68, ch.pos[1], ch.pos[2]);
            const mid = new Vector3(ch.pos[0] * 0.42, ch.pos[1] * 0.52, ch.pos[2] * 0.6 + 0.25);
            const end = new Vector3(-0.75, ch.pos[1] * 0.16, 0.1);
            const pathColor = idx === 1 ? 0xff6d5a : 0x4b4b66;

            createConnectionCurve(start, mid, end, pathColor, ch.speed, (idx * 0.19) % 1);
        });

        // Build 3 Connected Business Outcome Tiles + Outbound Coral Paths from Hub
        outcomes.forEach((out, idx) => {
            const tile = createInterfaceTile(out);
            this.outcomeTiles.push(tile);

            const start = new Vector3(0.75, out.pos[1] * 0.18, 0.12);
            const mid = new Vector3(out.pos[0] * 0.46, out.pos[1] * 0.58, out.pos[2] * 0.65 + 0.2);
            const end = new Vector3(out.pos[0] - 0.68, out.pos[1], out.pos[2]);
            const pathColor = idx === 0 ? 0xff6d5a : 0x5c5c78;

            createConnectionCurve(start, mid, end, pathColor, out.speed, (0.35 + idx * 0.27) % 1);
        });
    }

    bindEvents() {
        window.addEventListener('resize', this.handleResize, { passive: true });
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

    onVisibilityChange() {
        this.evaluateRunState();
    }

    onResize() {
        if (!this.renderer || !this.camera || !this.container) return;
        const width = this.container.clientWidth || 640;
        const height = this.container.clientHeight || 480;

        this.camera.aspect = width / height;
        this.camera.position.z = Math.max(11.8, 18 / this.camera.aspect);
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
        this.pointer.lerp(this.targetPointer, 0.05);

        if (this.rootGroup) {
            this.rootGroup.rotation.y = -0.14 + this.pointer.x * 0.14 + Math.sin(this.elapsed * 0.28) * 0.035;
            this.rootGroup.rotation.x = 0.08 - this.pointer.y * 0.09 + Math.cos(this.elapsed * 0.22) * 0.025;
        }

        if (this.outerRing) {
            this.outerRing.rotation.z += delta * 0.12;
        }

        this.channelTiles.forEach((tile) => {
            tile.group.position.y = tile.baseY + Math.sin(this.elapsed * 1.05 + tile.phase) * 0.07;
        });

        this.outcomeTiles.forEach((tile) => {
            tile.group.position.y = tile.baseY + Math.cos(this.elapsed * 0.95 + tile.phase) * 0.07;
        });

        this.pulses.forEach((p) => {
            p.progress = (p.progress + delta * p.speed) % 1;
            p.mesh.position.copy(p.curve.getPointAt(p.progress));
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
        document.removeEventListener('visibilitychange', this.handleVisibilityChange);
        if (this.observer) this.observer.disconnect();
        this.disposables.forEach((item) => {
            if (item && typeof item.dispose === 'function') item.dispose();
        });
        if (this.renderer) this.renderer.dispose();
    }
}
