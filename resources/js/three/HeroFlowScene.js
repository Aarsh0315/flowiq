import { ACESFilmicToneMapping, DoubleSide } from 'three/src/constants.js';
import { AmbientLight } from 'three/src/lights/AmbientLight.js';
import { PointLight } from 'three/src/lights/PointLight.js';
import { BufferAttribute } from 'three/src/core/BufferAttribute.js';
import { BufferGeometry } from 'three/src/core/BufferGeometry.js';
import { Clock } from 'three/src/core/Clock.js';
import { Color } from 'three/src/math/Color.js';
import { MathUtils } from 'three/src/math/MathUtils.js';
import { Vector2 } from 'three/src/math/Vector2.js';
import { Vector3 } from 'three/src/math/Vector3.js';
import { CubicBezierCurve3 } from 'three/src/extras/curves/CubicBezierCurve3.js';
import { Group } from 'three/src/objects/Group.js';
import { Line } from 'three/src/objects/Line.js';
import { Mesh } from 'three/src/objects/Mesh.js';
import { Points } from 'three/src/objects/Points.js';
import { IcosahedronGeometry } from 'three/src/geometries/IcosahedronGeometry.js';
import { OctahedronGeometry } from 'three/src/geometries/OctahedronGeometry.js';
import { RingGeometry } from 'three/src/geometries/RingGeometry.js';
import { SphereGeometry } from 'three/src/geometries/SphereGeometry.js';
import { TorusGeometry } from 'three/src/geometries/TorusGeometry.js';
import { LineBasicMaterial } from 'three/src/materials/LineBasicMaterial.js';
import { MeshBasicMaterial } from 'three/src/materials/MeshBasicMaterial.js';
import { MeshPhysicalMaterial } from 'three/src/materials/MeshPhysicalMaterial.js';
import { PointsMaterial } from 'three/src/materials/PointsMaterial.js';
import { PerspectiveCamera } from 'three/src/cameras/PerspectiveCamera.js';
import { Scene } from 'three/src/scenes/Scene.js';
import { WebGLRenderer } from 'three/src/renderers/WebGLRenderer.js';
import { getActiveTheme } from '../ui/themeToggle';

/**
 * FlowIQ "Intelligence in Motion" Interactive 3D Hero Engine.
 *
 * Uses explicit named Three.js ESM imports for maximum Rollup tree-shaking.
 * Visualizes a 3-tier cognitive automation topology:
 *   Tier 1 (Left/Ingress)  : Enterprise Signals & Connected Systems
 *   Tier 2 (Center/Core)   : FlowIQ Cognitive Reasoning & AI Hub
 *   Tier 3 (Right/Output)  : Automated Execution & Business Scale
 */
export class HeroFlowScene {
    constructor(container, options = {}) {
        this.container = container;
        this.canvas = container.querySelector('[data-hero-canvas]');
        this.fallbackEl = container.querySelector('[data-hero-fallback]');
        this.statusBadgeEl = document.querySelector('[data-webgl-status-label]');
        this.motionToggleBtn = document.querySelector('[data-hero-motion-toggle]');

        this.prefersReducedMotion = Boolean(options.prefersReducedMotion);
        this.isRunning = false;
        this.isPausedByUser = false;
        this.isInViewport = true;
        this.animationFrameId = null;

        this.pointer = new Vector2(0, 0);
        this.targetPointer = new Vector2(0, 0);
        this.clock = new Clock();
        this.elapsed = 0;

        this.nodes = [];
        this.conduits = [];
        this.packets = [];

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
        const height = this.container.clientHeight || 520;
        const maxPixelRatio = width < 768 ? 1.5 : 1.75;

        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, maxPixelRatio));
        this.renderer.setSize(width, height, false);
        this.canvas.style.width = '100%';
        this.canvas.style.height = '100%';
        this.renderer.toneMapping = ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.15;

        this.scene = new Scene();

        this.camera = new PerspectiveCamera(42, width / height, 0.1, 100);
        this.camera.position.set(0, 0.2, 13.8);

        this.rootGroup = new Group();
        this.scene.add(this.rootGroup);

        this.setupLights();
        this.buildCoreHub();
        this.buildTopologyNodes(width < 768);
        this.buildConduitsAndPackets(width < 768);
        this.buildAmbientParticleField(width < 768);

        this.applyThemePalette(getActiveTheme());
        this.bindEvents();

        if (this.fallbackEl) {
            this.fallbackEl.classList.add('hidden');
        }
        this.canvas.classList.remove('opacity-0', 'hidden');
        this.canvas.classList.add('opacity-100');

        if (this.statusBadgeEl) {
            this.statusBadgeEl.textContent = this.prefersReducedMotion
                ? '3D Topology · Static Frame'
                : 'Live 3D Telemetry · 60 FPS';
        }

        this.renderSingleFrame(0.65);

        if (!this.prefersReducedMotion) {
            this.start();
        } else {
            this.isPausedByUser = true;
            this.syncMotionToggleUI();
        }

        return true;
    }

    setupLights() {
        this.ambientLight = new AmbientLight(0xffffff, 1.3);
        this.scene.add(this.ambientLight);

        this.cyanLight = new PointLight(0x22d3ee, 14, 24, 1.6);
        this.cyanLight.position.set(-4.5, 3.2, 5.0);
        this.scene.add(this.cyanLight);

        this.violetLight = new PointLight(0x818cf8, 14, 24, 1.6);
        this.violetLight.position.set(4.8, -2.5, 4.5);
        this.scene.add(this.violetLight);

        this.coreLight = new PointLight(0x38bdf8, 10, 12, 1.5);
        this.coreLight.position.set(0, 0, 2.2);
        this.scene.add(this.coreLight);
    }

    buildCoreHub() {
        this.coreGroup = new Group();
        this.rootGroup.add(this.coreGroup);

        const coreGeo = new IcosahedronGeometry(1.18, 1);
        this.coreMat = new MeshPhysicalMaterial({
            color: 0x111827,
            emissive: 0x22d3ee,
            emissiveIntensity: 0.38,
            metalness: 0.75,
            roughness: 0.22,
            clearcoat: 0.9,
            wireframe: false,
            flatShading: true,
        });
        this.coreMesh = new Mesh(coreGeo, this.coreMat);
        this.coreGroup.add(this.coreMesh);

        const cageGeo = new IcosahedronGeometry(1.52, 1);
        this.cageMat = new MeshBasicMaterial({
            color: 0x22d3ee,
            wireframe: true,
            transparent: true,
            opacity: 0.32,
        });
        this.cageMesh = new Mesh(cageGeo, this.cageMat);
        this.coreGroup.add(this.cageMesh);

        const ringGeo1 = new TorusGeometry(2.15, 0.016, 12, 96);
        const ringGeo2 = new TorusGeometry(2.65, 0.014, 12, 96);

        this.ringMat1 = new MeshBasicMaterial({
            color: 0x22d3ee,
            transparent: true,
            opacity: 0.42,
        });
        this.ringMat2 = new MeshBasicMaterial({
            color: 0x818cf8,
            transparent: true,
            opacity: 0.34,
        });

        this.ring1 = new Mesh(ringGeo1, this.ringMat1);
        this.ring1.rotation.set(Math.PI * 0.32, Math.PI * 0.12, 0);

        this.ring2 = new Mesh(ringGeo2, this.ringMat2);
        this.ring2.rotation.set(-Math.PI * 0.28, -Math.PI * 0.22, Math.PI * 0.15);

        this.coreGroup.add(this.ring1, this.ring2);
    }

    buildTopologyNodes(isCompact) {
        this.nodesGroup = new Group();
        this.rootGroup.add(this.nodesGroup);

        const layout = [
            { pos: [-4.6, 2.1, -0.4], tier: 'ingress', size: 0.28, phase: 0.2 },
            { pos: [-5.1, 0.2, 0.5], tier: 'ingress', size: 0.32, phase: 1.1 },
            { pos: [-4.3, -1.9, -0.2], tier: 'ingress', size: 0.27, phase: 2.3 },
            { pos: [-3.0, 2.7, 0.6], tier: 'ingress', size: 0.22, phase: 3.0 },
            { pos: [-3.1, -2.6, 0.4], tier: 'ingress', size: 0.22, phase: 4.2 },

            { pos: [-2.1, 1.35, 1.1], tier: 'cognitive', size: 0.34, phase: 0.8 },
            { pos: [-2.0, -1.25, 0.9], tier: 'cognitive', size: 0.33, phase: 1.9 },
            { pos: [0.0, 2.85, -0.4], tier: 'cognitive', size: 0.30, phase: 2.7 },
            { pos: [0.0, -2.8, -0.3], tier: 'cognitive', size: 0.30, phase: 3.6 },
            { pos: [2.1, 1.3, 1.0], tier: 'cognitive', size: 0.34, phase: 4.5 },
            { pos: [2.0, -1.3, 0.85], tier: 'cognitive', size: 0.33, phase: 5.1 },

            { pos: [4.5, 2.0, -0.3], tier: 'output', size: 0.30, phase: 0.5 },
            { pos: [5.1, 0.0, 0.6], tier: 'output', size: 0.35, phase: 1.7 },
            { pos: [4.4, -2.0, -0.2], tier: 'output', size: 0.29, phase: 2.9 },
            { pos: [3.2, 2.65, 0.5], tier: 'output', size: 0.23, phase: 3.9 },
            { pos: [3.2, -2.55, 0.4], tier: 'output', size: 0.23, phase: 4.8 },
        ];

        const activeLayout = isCompact ? layout.filter((_, idx) => idx % 4 !== 3) : layout;

        const nodeGeo = new OctahedronGeometry(1, 1);
        const haloGeo = new RingGeometry(1.35, 1.55, 24);

        activeLayout.forEach((item, index) => {
            const isCyan = item.tier !== 'cognitive';
            const mat = new MeshPhysicalMaterial({
                color: isCyan ? 0x22d3ee : 0x818cf8,
                emissive: isCyan ? 0x22d3ee : 0x818cf8,
                emissiveIntensity: 0.55,
                roughness: 0.25,
                metalness: 0.6,
            });

            const mesh = new Mesh(nodeGeo, mat);
            mesh.scale.setScalar(item.size);
            mesh.position.set(item.pos[0], item.pos[1], item.pos[2]);

            const haloMat = new MeshBasicMaterial({
                color: isCyan ? 0x22d3ee : 0x818cf8,
                transparent: true,
                opacity: 0.38,
                side: DoubleSide,
            });
            const halo = new Mesh(haloGeo, haloMat);
            mesh.add(halo);

            this.nodesGroup.add(mesh);
            this.nodes.push({
                id: index,
                mesh,
                halo,
                mat,
                haloMat,
                tier: item.tier,
                basePos: new Vector3(item.pos[0], item.pos[1], item.pos[2]),
                baseScale: item.size,
                phase: item.phase,
            });
        });
    }

    buildConduitsAndPackets(isCompact) {
        this.conduitsGroup = new Group();
        this.packetsGroup = new Group();
        this.rootGroup.add(this.conduitsGroup, this.packetsGroup);

        const coreOrigin = new Vector3(0, 0, 0);
        const ingressNodes = this.nodes.filter((n) => n.tier === 'ingress');
        const cognitiveNodes = this.nodes.filter((n) => n.tier === 'cognitive');
        const outputNodes = this.nodes.filter((n) => n.tier === 'output');

        const pairs = [];

        ingressNodes.forEach((ing, i) => {
            const target = cognitiveNodes[i % cognitiveNodes.length];
            if (target) {
                pairs.push({ from: ing.basePos, to: target.basePos, color: 0x22d3ee, speed: 0.34 });
            }
        });

        cognitiveNodes.forEach((cog, i) => {
            const isLeft = cog.basePos.x <= 0;
            pairs.push({
                from: isLeft ? cog.basePos : coreOrigin,
                to: isLeft ? coreOrigin : cog.basePos,
                color: i % 2 === 0 ? 0x22d3ee : 0x818cf8,
                speed: 0.42,
            });
        });

        outputNodes.forEach((out, i) => {
            const source = cognitiveNodes[(i + 2) % cognitiveNodes.length];
            if (source) {
                pairs.push({ from: source.basePos, to: out.basePos, color: 0x818cf8, speed: 0.38 });
            }
        });

        for (let i = 0; i < cognitiveNodes.length - 1; i++) {
            pairs.push({
                from: cognitiveNodes[i].basePos,
                to: cognitiveNodes[i + 1].basePos,
                color: 0x22d3ee,
                speed: 0.26,
            });
        }

        const packetGeo = new SphereGeometry(0.085, 10, 10);

        pairs.forEach((pair, idx) => {
            const mid = new Vector3().addVectors(pair.from, pair.to).multiplyScalar(0.5);
            mid.y += idx % 2 === 0 ? 0.55 : -0.55;
            mid.z += 0.45;

            const curve = new CubicBezierCurve3(
                pair.from.clone(),
                pair.from.clone().lerp(mid, 0.65),
                pair.to.clone().lerp(mid, 0.65),
                pair.to.clone()
            );

            const points = curve.getPoints(36);
            const lineGeo = new BufferGeometry().setFromPoints(points);
            const lineMat = new LineBasicMaterial({
                color: pair.color,
                transparent: true,
                opacity: 0.26,
            });

            const line = new Line(lineGeo, lineMat);
            this.conduitsGroup.add(line);
            this.conduits.push({ line, lineMat, curve, baseColor: pair.color });

            const packetsPerConduit = isCompact ? 1 : 2;
            for (let p = 0; p < packetsPerConduit; p++) {
                const packetMat = new MeshBasicMaterial({
                    color: p % 2 === 0 ? 0x22d3ee : 0x818cf8,
                    transparent: true,
                    opacity: 0.95,
                });
                const packetMesh = new Mesh(packetGeo, packetMat);
                const progress = (idx * 0.17 + p * 0.5) % 1;
                const pos = curve.getPointAt(progress);
                packetMesh.position.copy(pos);

                this.packetsGroup.add(packetMesh);
                this.packets.push({
                    mesh: packetMesh,
                    mat: packetMat,
                    curve,
                    progress,
                    speed: pair.speed * (0.85 + (idx % 3) * 0.12),
                });
            }
        });
    }

    buildAmbientParticleField(isCompact) {
        const count = isCompact ? 70 : 140;
        const positions = new Float32Array(count * 3);
        const colors = new Float32Array(count * 3);

        const colorCyan = new Color(0x22d3ee);
        const colorViolet = new Color(0x818cf8);

        for (let i = 0; i < count; i++) {
            positions[i * 3] = (Math.random() - 0.5) * 14.5;
            positions[i * 3 + 1] = (Math.random() - 0.5) * 8.5;
            positions[i * 3 + 2] = (Math.random() - 0.5) * 5.0 - 1.0;

            const c = i % 2 === 0 ? colorCyan : colorViolet;
            colors[i * 3] = c.r;
            colors[i * 3 + 1] = c.g;
            colors[i * 3 + 2] = c.b;
        }

        const particleGeo = new BufferGeometry();
        particleGeo.setAttribute('position', new BufferAttribute(positions, 3));
        particleGeo.setAttribute('color', new BufferAttribute(colors, 3));

        this.particleMat = new PointsMaterial({
            size: 0.065,
            vertexColors: true,
            transparent: true,
            opacity: 0.55,
            sizeAttenuation: true,
        });

        this.particleSystem = new Points(particleGeo, this.particleMat);
        this.rootGroup.add(this.particleSystem);
    }

    applyThemePalette(theme) {
        const isLight = theme === 'light';

        if (this.coreMat) {
            this.coreMat.color.setHex(isLight ? 0x0f172a : 0x111827);
            this.coreMat.emissive.setHex(isLight ? 0x0891b2 : 0x22d3ee);
            this.coreMat.emissiveIntensity = isLight ? 0.65 : 0.42;
        }

        if (this.cageMat) {
            this.cageMat.color.setHex(isLight ? 0x0e7490 : 0x22d3ee);
            this.cageMat.opacity = isLight ? 0.72 : 0.36;
        }

        if (this.ringMat1 && this.ringMat2) {
            this.ringMat1.color.setHex(isLight ? 0x0e7490 : 0x22d3ee);
            this.ringMat1.opacity = isLight ? 0.75 : 0.45;
            this.ringMat2.color.setHex(isLight ? 0x4338ca : 0x818cf8);
            this.ringMat2.opacity = isLight ? 0.68 : 0.38;
        }

        this.conduits.forEach((c, idx) => {
            c.lineMat.color.setHex(
                idx % 2 === 0
                    ? isLight ? 0x0e7490 : 0x22d3ee
                    : isLight ? 0x4338ca : 0x818cf8
            );
            c.lineMat.opacity = isLight ? 0.62 : 0.32;
        });

        this.nodes.forEach((n) => {
            const isCyan = n.tier !== 'cognitive';
            const hex = isCyan
                ? isLight ? 0x0e7490 : 0x22d3ee
                : isLight ? 0x4338ca : 0x818cf8;
            n.mat.color.setHex(hex);
            n.mat.emissive.setHex(hex);
            n.mat.emissiveIntensity = isLight ? 0.75 : 0.55;
            n.haloMat.color.setHex(hex);
            n.haloMat.opacity = isLight ? 0.72 : 0.42;
        });

        this.packets.forEach((p, idx) => {
            p.mat.color.setHex(
                idx % 2 === 0
                    ? isLight ? 0x0891b2 : 0x22d3ee
                    : isLight ? 0x4338ca : 0x818cf8
            );
        });

        if (this.particleMat) {
            this.particleMat.opacity = isLight ? 0.82 : 0.58;
            this.particleMat.size = isLight ? 0.085 : 0.068;
        }

        if (!this.isRunning) {
            this.renderSingleFrame(this.elapsed || 0.65);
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

        if (this.motionToggleBtn) {
            this.motionToggleBtn.addEventListener('click', () => {
                this.isPausedByUser = !this.isPausedByUser;
                this.syncMotionToggleUI();
                this.evaluateRunState();
            });
        }
    }

    syncMotionToggleUI() {
        if (!this.motionToggleBtn) {
            return;
        }

        this.motionToggleBtn.setAttribute('aria-pressed', String(this.isPausedByUser));
        this.motionToggleBtn.setAttribute(
            'aria-label',
            this.isPausedByUser ? 'Resume 3D workflow animation' : 'Pause 3D workflow animation'
        );

        const label = this.motionToggleBtn.querySelector('[data-motion-label]');
        if (label) {
            label.textContent = this.isPausedByUser ? 'Resume Motion' : 'Pause Motion';
        }

        if (this.statusBadgeEl) {
            this.statusBadgeEl.textContent = this.isPausedByUser
                ? '3D Topology · Motion Paused'
                : 'Live 3D Telemetry · Active';
        }
    }

    onPointerMove(event) {
        if (this.prefersReducedMotion || this.isPausedByUser) {
            return;
        }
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
        if (!this.renderer || !this.camera || !this.container) {
            return;
        }
        const width = this.container.clientWidth || 640;
        const height = this.container.clientHeight || 520;

        this.camera.aspect = width / height;
        this.camera.position.z = width < 640 ? 16.2 : width < 1024 ? 14.8 : 13.8;
        this.camera.updateProjectionMatrix();

        this.renderer.setSize(width, height, false);
        if (!this.isRunning) {
            this.renderSingleFrame(this.elapsed || 0.65);
        }
    }

    evaluateRunState() {
        const shouldRun =
            !this.prefersReducedMotion &&
            !this.isPausedByUser &&
            this.isInViewport &&
            !document.hidden;

        if (shouldRun && !this.isRunning) {
            this.start();
        } else if (!shouldRun && this.isRunning) {
            this.stop();
        }
    }

    start() {
        if (this.isRunning) {
            return;
        }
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
        this.pointer.lerp(this.targetPointer, 0.06);

        if (this.rootGroup) {
            this.rootGroup.rotation.y = this.pointer.x * 0.22 + Math.sin(this.elapsed * 0.25) * 0.06;
            this.rootGroup.rotation.x = -this.pointer.y * 0.14 + Math.cos(this.elapsed * 0.2) * 0.04;
        }

        if (this.coreMesh && this.cageMesh) {
            this.coreMesh.rotation.y += delta * 0.35;
            this.coreMesh.rotation.x += delta * 0.18;
            this.cageMesh.rotation.y -= delta * 0.24;
            this.cageMesh.rotation.z += delta * 0.15;
        }

        if (this.ring1 && this.ring2) {
            this.ring1.rotation.z += delta * 0.42;
            this.ring2.rotation.z -= delta * 0.32;
        }

        const pointerWorldX = this.pointer.x * 5.2;
        const pointerWorldY = this.pointer.y * 3.2;

        this.nodes.forEach((node) => {
            const floatOffset = Math.sin(this.elapsed * 1.4 + node.phase) * 0.11;
            node.mesh.position.y = node.basePos.y + floatOffset;
            node.mesh.rotation.y += delta * 0.6;

            const dx = node.mesh.position.x - pointerWorldX;
            const dy = node.mesh.position.y - pointerWorldY;
            const distSq = dx * dx + dy * dy;
            const proximityBoost = Math.max(0, 1 - distSq / 9.0);

            const pulseScale =
                node.baseScale *
                (1 + Math.sin(this.elapsed * 2.1 + node.phase) * 0.07 + proximityBoost * 0.24);
            node.mesh.scale.setScalar(pulseScale);

            node.halo.lookAt(this.camera.position);
        });

        this.packets.forEach((packet) => {
            packet.progress = (packet.progress + delta * packet.speed) % 1;
            const point = packet.curve.getPointAt(packet.progress);
            packet.mesh.position.copy(point);

            const midBoost = Math.sin(packet.progress * Math.PI);
            packet.mesh.scale.setScalar(0.85 + midBoost * 0.45);
        });

        if (this.particleSystem) {
            this.particleSystem.rotation.y = this.elapsed * 0.03;
        }
    }

    renderLoop() {
        if (!this.isRunning) {
            return;
        }

        const delta = Math.min(this.clock.getDelta(), 0.05);
        this.renderSingleFrame(delta);
        this.animationFrameId = window.requestAnimationFrame(this.animate);
    }

    activateFallback(reason = 'fallback') {
        this.stop();
        if (this.canvas) {
            this.canvas.classList.add('hidden');
        }
        if (this.fallbackEl) {
            this.fallbackEl.classList.remove('hidden');
        }
        if (this.statusBadgeEl) {
            this.statusBadgeEl.textContent =
                reason === 'reduced-motion'
                    ? 'Static Architecture Schematic · Reduced Motion'
                    : 'Vector Topology Schematic · WebGL Fallback';
        }
    }
}
