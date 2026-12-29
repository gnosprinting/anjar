import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';

import purpleDragonUrl from '../assets/dragon/purple_dragon.glb?url';
import roarDragonUrl from '../assets/dragon/dragon_roar_purple.glb?url';

const FIRE_VERT = `
  varying vec2 vUv;
  varying vec3 vNorm;
  varying vec3 vView;
  uniform float uTime;
  uniform float uTurb;
  float hash(vec3 p){ return fract(sin(dot(p, vec3(12.9898,78.233,37.719))) * 43758.5453); }
  float noise(vec3 p){
    vec3 i = floor(p), f = fract(p);
    f = f*f*(3.0-2.0*f);
    return mix(
      mix(mix(hash(i), hash(i+vec3(1,0,0)), f.x), mix(hash(i+vec3(0,1,0)), hash(i+vec3(1,1,0)), f.x), f.y),
      mix(mix(hash(i+vec3(0,0,1)), hash(i+vec3(1,0,1)), f.x), mix(hash(i+vec3(0,1,1)), hash(i+vec3(1,1,1)), f.x), f.y), f.z
    );
  }
  void main(){
    vUv = uv;
    vec3 pos = position;
    float h = clamp(uv.y, 0.0, 1.0);
    float n1 = noise(pos * 2.6 + vec3(0.0, -uTime * 5.2, 0.0));
    float n2 = noise(pos * 5.2 + vec3(uTime * 1.4, -uTime * 8.0, -uTime * 1.1));
    float disp = ((n1 * 0.65 + n2 * 0.35) - 0.5) * uTurb * pow(h, 0.75);
    pos += normal * disp;
    pos.x += sin(h * 5.0 - uTime * 7.0) * 0.14 * h * h * uTurb;
    pos.z += cos(h * 4.2 - uTime * 6.2) * 0.10 * h * h * uTurb;
    vec4 mv = modelViewMatrix * vec4(pos, 1.0);
    vNorm = normalize(normalMatrix * normal);
    vView = normalize(-mv.xyz);
    gl_Position = projectionMatrix * mv;
  }
`;

const FIRE_FRAG = `
  varying vec2 vUv;
  varying vec3 vNorm;
  varying vec3 vView;
  uniform float uTime;
  uniform float uCore;
  uniform float uOpacity;

  float hash(vec2 p){ return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453123); }
  float noise(vec2 p){
    vec2 i = floor(p), f = fract(p);
    f = f*f*(3.0-2.0*f);
    return mix(mix(hash(i), hash(i+vec2(1,0)), f.x), mix(hash(i+vec2(0,1)), hash(i+vec2(1,1)), f.x), f.y);
  }
  float fbm(vec2 p){
    float v = 0.0, a = 0.5;
    for(int i=0;i<4;i++){ v += a * noise(p); p *= 2.05; a *= 0.5; }
    return v;
  }
  void main(){
    float h = clamp(vUv.y, 0.0, 1.0);
    float ang = vUv.x * 6.28318;
    vec2 p1 = vec2(cos(ang)*1.75 + sin(ang)*0.45, h * 4.2 - uTime * 3.8);
    vec2 p2 = vec2(sin(ang)*2.60 - cos(ang)*0.65, h * 7.8 - uTime * 6.2);
    float n1 = fbm(p1);
    float n2 = fbm(p2);
    float n = n1 * 0.62 + n2 * 0.38;

    float ndv = abs(dot(normalize(vNorm), normalize(vView)));
    float rim = pow(ndv, 0.85);

    float baseFade = smoothstep(0.0, 0.07, h);
    float tongue = smoothstep(0.20 + h * 0.42, 0.76 + h * 0.12, n + (1.0 - h) * 0.35 + uCore * 0.18);
    float topFade = smoothstep(1.0, 0.60, h);
    float alpha = clamp(baseFade * topFade * tongue * rim * uOpacity, 0.0, 1.0);
    if (alpha < 0.025) discard;

    float heat = clamp(n * 0.72 + (1.0 - h) * 0.34 + uCore * 0.38 - (1.0 - ndv) * 0.24, 0.0, 1.0);
    vec3 cPurple = vec3(0.46, 0.08, 0.88);
    vec3 cCrims  = vec3(0.92, 0.14, 0.06);
    vec3 cOrange = vec3(1.00, 0.44, 0.04);
    vec3 cGold   = vec3(1.00, 0.82, 0.20);
    vec3 cWhite  = vec3(1.00, 0.97, 0.86);

    vec3 col = mix(cPurple, cCrims, smoothstep(0.18, 0.42, heat));
    col = mix(col, cOrange, smoothstep(0.40, 0.64, heat));
    col = mix(col, cGold,   smoothstep(0.64, 0.86, heat));
    col = mix(col, cWhite,  smoothstep(0.88, 1.00, heat));
    col = mix(cPurple * 1.05, col, smoothstep(0.06, 0.56, ndv + uCore * 0.34));

    gl_FragColor = vec4(col * (0.98 + uCore * 0.28), alpha);
  }
`;

function createSoftSparkTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 64;
    canvas.height = 64;
    const ctx = canvas.getContext('2d');
    const grad = ctx.createRadialGradient(32, 32, 2, 32, 32, 30);
    grad.addColorStop(0, 'rgba(255, 255, 255, 1)');
    grad.addColorStop(0.38, 'rgba(255, 235, 200, 0.92)');
    grad.addColorStop(0.74, 'rgba(168, 85, 247, 0.45)');
    grad.addColorStop(1, 'rgba(147, 51, 234, 0)');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 64, 64);
    return new THREE.CanvasTexture(canvas);
}

/**
 * Multi-layer volumetric Eternal Flare roaring fire breath + 220 fiery & purple embers.
 */
function createEternalFlareSystem(sparkTex) {
    const fireGroup = new THREE.Group();

    const makeFlamePlume = (rBase, rMid, rTop, height, uCore, uTurb, uOpacity, blending) => {
        const g = new THREE.CylinderGeometry(1, 1, height, 24, 24, true);
        g.translate(0, height * 0.5, 0);
        const pos = g.attributes.position;
        for (let i = 0; i < pos.count; i++) {
            const h = pos.getY(i) / height;
            const r = h < 0.45
                ? THREE.MathUtils.lerp(rBase, rMid, Math.pow(h / 0.45, 0.65))
                : THREE.MathUtils.lerp(rMid, rTop, (h - 0.45) / 0.55);
            pos.setX(i, pos.getX(i) * r);
            pos.setZ(i, pos.getZ(i) * r);
        }
        g.computeVertexNormals();
        const mat = new THREE.ShaderMaterial({
            vertexShader: FIRE_VERT,
            fragmentShader: FIRE_FRAG,
            uniforms: {
                uTime: { value: 0 },
                uCore: { value: uCore },
                uTurb: { value: uTurb },
                uOpacity: { value: uOpacity },
            },
            transparent: true,
            depthWrite: false,
            blending,
            side: THREE.DoubleSide,
        });
        return { mesh: new THREE.Mesh(g, mat), mat };
    };

    const flameLayers = [
        makeFlamePlume(0.11, 0.58, 0.84, 3.05, 0.0, 0.66, 0.78, THREE.NormalBlending),
        makeFlamePlume(0.085, 0.42, 0.54, 2.68, 0.26, 0.44, 0.88, THREE.NormalBlending),
        makeFlamePlume(0.055, 0.19, 0.11, 1.95, 0.74, 0.2, 0.82, THREE.AdditiveBlending),
    ];
    flameLayers.forEach((l) => fireGroup.add(l.mesh));

    const throatOrb = new THREE.Sprite(
        new THREE.SpriteMaterial({
            color: 0xffc857,
            map: sparkTex,
            transparent: true,
            opacity: 0.92,
            blending: THREE.NormalBlending,
            depthWrite: false,
        })
    );
    throatOrb.position.set(0, 0.04, 0);
    throatOrb.scale.set(0.36, 0.36, 0.36);
    fireGroup.add(throatOrb);

    const N_SPARKS = 220;
    const sparkPos = new Float32Array(N_SPARKS * 3);
    const sparkCol = new Float32Array(N_SPARKS * 3);
    const sparkMeta = [];
    for (let i = 0; i < N_SPARKS; i++) {
        const isAmbient = i >= 155;
        sparkMeta.push({
            phase: Math.random(),
            speed: isAmbient ? 0.22 + Math.random() * 0.25 : 0.58 + Math.random() * 0.82,
            ang: Math.random() * Math.PI * 2,
            rad: isAmbient ? 0.85 + Math.random() * 2.5 : 0.06 + Math.random() * 0.52,
            swirl: (Math.random() - 0.5) * 4.4,
            isAmbient,
            y0: Math.random() * 3.5,
        });
        const hex = isAmbient
            ? Math.random() < 0.75 ? 0x9333ea : 0xc084fc
            : Math.random() < 0.3 ? 0xffb703 : Math.random() < 0.68 ? 0xff5400 : 0xa855f7;
        const c = new THREE.Color(hex);
        sparkCol[i * 3] = c.r;
        sparkCol[i * 3 + 1] = c.g;
        sparkCol[i * 3 + 2] = c.b;
    }

    const sparkGeo = new THREE.BufferGeometry();
    sparkGeo.setAttribute('position', new THREE.BufferAttribute(sparkPos, 3));
    sparkGeo.setAttribute('color', new THREE.BufferAttribute(sparkCol, 3));
    const sparkMat = new THREE.PointsMaterial({
        size: 0.17,
        map: sparkTex,
        vertexColors: true,
        transparent: true,
        opacity: 0.92,
        blending: THREE.NormalBlending,
        depthWrite: false,
    });
    const sparks = new THREE.Points(sparkGeo, sparkMat);
    fireGroup.add(sparks);

    const fireLight = new THREE.PointLight(0xff7722, 10.0, 9.0, 1.5);
    const fireGlowLight = new THREE.PointLight(0xbf3cff, 6.5, 8.0, 1.6);

    const update = (t, active) => {
        fireGroup.visible = active;
        fireLight.visible = active;
        fireGlowLight.visible = active;
        if (!active) return;

        flameLayers.forEach((l) => {
            l.mat.uniforms.uTime.value = t;
        });

        const pulse = 0.34 * (1.0 + Math.sin(t * 14.0) * 0.1 + Math.cos(t * 23.0) * 0.06);
        throatOrb.scale.set(pulse, pulse, pulse);
        fireLight.intensity = 9.5 + Math.sin(t * 17.0) * 2.2;
        fireGlowLight.intensity = 6.0 + Math.cos(t * 11.0) * 1.4;

        const arr = sparkGeo.attributes.position.array;
        for (let i = 0; i < N_SPARKS; i++) {
            const m = sparkMeta[i];
            const u = (m.phase + t * m.speed) % 1.0;
            if (!m.isAmbient) {
                const h = u * 3.8;
                const spread = 0.08 + Math.pow(u, 0.72) * (0.45 + m.rad);
                const a = m.ang + u * m.swirl;
                arr[i * 3] = Math.cos(a) * spread;
                arr[i * 3 + 1] = h;
                arr[i * 3 + 2] = Math.sin(a) * spread;
            } else {
                const a = m.ang + t * 0.45;
                const yOff = ((m.y0 + t * 0.9) % 4.3) - 2.3;
                arr[i * 3] = Math.cos(a) * m.rad;
                arr[i * 3 + 1] = yOff;
                arr[i * 3 + 2] = Math.sin(a) * m.rad * 0.5 - 0.5;
            }
        }
        sparkGeo.attributes.position.needsUpdate = true;
    };

    return { fireGroup, fireLight, fireGlowLight, update };
}

export function initDragon3D() {
    const stageWrap = document.getElementById('dragon-3d-wrap');
    const canvas = document.getElementById('dragon-3d-canvas');

    if (!stageWrap || !canvas) return;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            canvas,
            alpha: true,
            antialias: true,
            powerPreference: 'high-performance',
        });
    } catch {
        return;
    }

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.12;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, 1, 0.1, 120);
    camera.position.set(0, 0.85, 14.4);

    // Rich studio + heroic purple rim lighting (matching Eternal Flare viewer)
    scene.add(new THREE.AmbientLight(0xf3eeff, 1.38));
    scene.add(new THREE.HemisphereLight(0xeadfff, 0x3b3450, 0.98));

    const keyLight = new THREE.DirectionalLight(0xffffff, 1.45);
    keyLight.position.set(4, 7, 8);
    scene.add(keyLight);

    const rimPurple = new THREE.DirectionalLight(0xb96bff, 1.15);
    rimPurple.position.set(-6, 5, -6);
    scene.add(rimPurple);

    const maxAniso = Math.min(8, renderer.capabilities.getMaxAnisotropy() || 4);
    const sparkTex = createSoftSparkTexture();
    const eternalFlare = createEternalFlareSystem(sparkTex);

    const dragonRig = new THREE.Group();
    scene.add(dragonRig);

    const bodyTiltGroup = new THREE.Group();
    dragonRig.add(bodyTiltGroup);

    const stdGroup = new THREE.Group();
    stdGroup.scale.setScalar(0.5);
    bodyTiltGroup.add(stdGroup);

    const roarGroup = new THREE.Group();
    roarGroup.scale.setScalar(0.42);
    roarGroup.visible = false;
    bodyTiltGroup.add(roarGroup);

    let stdWingR = null;
    let stdWingL = null;
    let roarWingR = null;
    let roarWingL = null;
    let stdReady = false;
    let roarReady = false;

    const loader = new GLTFLoader();

    loader.load(purpleDragonUrl, (gltf) => {
        const model = gltf.scene;
        model.position.set(0, -1.55, 0.25);
        model.traverse((o) => {
            if (o.name === 'Wing_R') stdWingR = o;
            if (o.name === 'Wing_L') stdWingL = o;
            if (o.isMesh && o.material) {
                if (o.material.map) o.material.map.anisotropy = maxAniso;
                if (o.material.emissiveMap) o.material.emissiveMap.anisotropy = maxAniso;
            }
        });
        stdGroup.add(model);
        stdReady = true;
    });

    loader.load(roarDragonUrl, (gltf) => {
        const model = gltf.scene;
        model.position.set(0, -2.05, 0);
        let mouthNode = null;
        model.traverse((o) => {
            if (o.name === 'Wing_R') roarWingR = o;
            if (o.name === 'Wing_L') roarWingL = o;
            if (o.name === 'MouthFireOrigin') mouthNode = o;
            if (o.isMesh && o.material) {
                if (o.material.map) o.material.map.anisotropy = maxAniso;
                if (o.material.emissiveMap) o.material.emissiveMap.anisotropy = maxAniso;
            }
        });

        const fireOrigin = mouthNode ? mouthNode.position.clone() : new THREE.Vector3(0, 3.38, 0.19);
        const fd = mouthNode?.userData?.fireDir;
        const fireDir = new THREE.Vector3(fd ? fd[0] : 0, fd ? fd[1] : 0.94, fd ? fd[2] : 0.34).normalize();

        eternalFlare.fireGroup.position.copy(fireOrigin);
        eternalFlare.fireGroup.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), fireDir);
        model.add(eternalFlare.fireGroup);

        eternalFlare.fireLight.position.copy(fireOrigin).addScaledVector(fireDir, 0.65);
        eternalFlare.fireGlowLight.position.copy(fireOrigin).addScaledVector(fireDir, 1.55);
        model.add(eternalFlare.fireLight);
        model.add(eternalFlare.fireGlowLight);

        roarGroup.add(model);
        roarReady = true;
    });

    // Soft purple mana particle trail orbiting behind the dragon
    const trailCount = 44;
    const trailPos = new Float32Array(trailCount * 3);
    const trailGeom = new THREE.BufferGeometry();
    trailGeom.setAttribute('position', new THREE.BufferAttribute(trailPos, 3));
    const trailMat = new THREE.PointsMaterial({
        color: '#9333ea',
        map: sparkTex,
        size: 0.28,
        transparent: true,
        opacity: 0.78,
        blending: THREE.NormalBlending,
        depthWrite: false,
    });
    const trailPoints = new THREE.Points(trailGeom, trailMat);
    scene.add(trailPoints);

    const syncSize = () => {
        const rect = stageWrap.getBoundingClientRect();
        const w = Math.max(200, Math.round(rect.width));
        const h = Math.max(200, Math.round(rect.height));
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    };
    syncSize();
    const ro = new ResizeObserver(syncSize);
    ro.observe(stageWrap);

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let isVisible = true;
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(
            (entries) => {
                isVisible = entries[0]?.isIntersecting ?? true;
            },
            { threshold: 0.05 }
        );
        io.observe(stageWrap);
    }

    // Orbit choreography (original rotation direction restored):
    // 1. Starts perched at upper-right (former dragon button spot: theta = 0, facing forward!)
    // 2. Swoops DOWNWARD across the lower front (theta: 0 -> PI, z > 0 -> is-front)
    // 3. Slips BEHIND at bottom-left & climbs BACK UP behind the Arch portrait (theta: PI -> 2*PI, z < 0 -> is-behind)
    // 4. Emerges at upper-right (theta = 2*PI) -> pauses & ROARS Eternal Flare (~2.8s) -> orbits again!
    const ORBIT_PHASE_TILT = 0.42;
    const ROAR_DURATION = 2.8;
    const ORBIT_SPEED = 0.74; // ~8.5s per complete downward-behind -> upward-front loop

    const clock = new THREE.Clock();
    let mode = 'orbit'; // 'orbit' | 'roar'
    let orbitAngle = 0; // Start right at the upper-right perch!
    let roarTimer = 0;
    let wasRoaring = false;
    let morphPop = 1.0;
    let snapNextFrame = true;
    const trailHistory = [];
    const targetPos = new THREE.Vector3();
    const lookTarget = new THREE.Vector3();
    let currentLayer = 'front';

    const setLayer = (layer) => {
        if (layer === currentLayer) return;
        currentLayer = layer;
        stageWrap.classList.toggle('is-behind', layer === 'behind');
        stageWrap.classList.toggle('is-front', layer === 'front');
    };
    setLayer('front');

    const getOrbitParams = () => {
        const isCompact = stageWrap.clientWidth < 500;
        return {
            isCompact,
            orbitRx: isCompact ? 1.95 : 2.68,
            orbitRy: isCompact ? 1.32 : 1.76,
            orbitRz: isCompact ? 1.55 : 2.25,
            yCenter: isCompact ? 0.42 : 0.42,
        };
    };

    const evalOrbitPoint = (theta, p) => ({
        x: Math.cos(theta) * p.orbitRx,
        y: p.yCenter + Math.cos(theta + ORBIT_PHASE_TILT) * p.orbitRy,
        z: Math.sin(theta) * p.orbitRz,
    });

    const evalOrbitTangent = (theta, p) => ({
        vx: -Math.sin(theta) * p.orbitRx,
        vy: -Math.sin(theta + ORBIT_PHASE_TILT) * p.orbitRy,
        vz: Math.cos(theta) * p.orbitRz,
    });

    // Place rig immediately at start position (upper-right perch) before first frame
    {
        const p = getOrbitParams();
        const startPt = evalOrbitPoint(0, p);
        dragonRig.position.set(startPt.x, startPt.y, startPt.z);
    }

    // Verification & debug hook
    window.__dragon3d = {
        isReady: () => stdReady && roarReady,
        getState: () => ({ mode, orbitAngle, layer: currentLayer }),
        triggerRoar: () => {
            mode = 'roar';
            orbitAngle = 0;
            roarTimer = ROAR_DURATION;
            snapNextFrame = true;
        },
        setOrbitAngle: (angle) => {
            mode = 'orbit';
            roarTimer = 0;
            orbitAngle = ((angle % (Math.PI * 2)) + Math.PI * 2) % (Math.PI * 2);
            snapNextFrame = true;
        },
    };

    const animate = () => {
        window.requestAnimationFrame(animate);
        if (!isVisible || document.hidden) return;

        const dt = Math.min(clock.getDelta(), 0.05);
        const t = clock.elapsedTime;
        const p = getOrbitParams();

        if (!reducedMotion) {
            if (mode === 'roar') {
                roarTimer -= dt;
                if (roarTimer <= 0) {
                    roarTimer = 0;
                    orbitAngle = 0;
                    mode = 'orbit';
                }
            } else {
                orbitAngle += dt * ORBIT_SPEED;
                if (orbitAngle >= Math.PI * 2) {
                    orbitAngle = 0;
                    mode = 'roar';
                    roarTimer = ROAR_DURATION;
                }
            }
        }

        const isRoaring = mode === 'roar' && roarReady;
        if (isRoaring !== wasRoaring) {
            wasRoaring = isRoaring;
            morphPop = 0.85;
        }
        morphPop = THREE.MathUtils.lerp(morphPop, 1.0, Math.min(1, dt * 10));

        const pt = evalOrbitPoint(isRoaring ? 0 : orbitAngle, p);
        const bob = isRoaring ? Math.sin(t * 2.6) * 0.06 : Math.sin(t * 3.0) * 0.1;
        const ox = pt.x;
        const oy = pt.y + bob;
        const oz = isRoaring ? 0.25 : pt.z;

        targetPos.set(ox, oy, oz);
        const lerpAlpha = reducedMotion || snapNextFrame ? 1 : Math.min(1, dt * 8.5);
        dragonRig.position.lerp(targetPos, lerpAlpha);

        // Seamless occlusion: pass BEHIND the Arch portrait whenever oz < -0.15!
        // Because orbitRx > portrait half-width, z=0 crossings occur cleanly outside the frame edges.
        setLayer(!isRoaring && oz < -0.15 ? 'behind' : 'front');

        stdGroup.visible = !isRoaring && stdReady;
        roarGroup.visible = isRoaring && roarReady;

        const baseScale = p.isCompact ? 0.82 : 1.0;
        stdGroup.scale.setScalar(0.49 * baseScale * morphPop);
        roarGroup.scale.setScalar(0.4 * baseScale * morphPop);

        if (isRoaring) {
            // Heroic front-3/4 Eternal Flare Roar facing slightly inward-front from the upper-right perch!
            lookTarget.set(ox - 1.65, oy - 0.1, oz + 5.2);
        } else {
            const vel = evalOrbitTangent(orbitAngle, p);
            lookTarget.set(ox + vel.vx, oy + vel.vy, oz + vel.vz);
        }

        const prevQuat = dragonRig.quaternion.clone();
        dragonRig.lookAt(lookTarget);
        const goalQuat = dragonRig.quaternion.clone();
        dragonRig.quaternion.copy(prevQuat).slerp(goalQuat, reducedMotion || snapNextFrame ? 1 : Math.min(1, dt * 6));
        snapNextFrame = false;

        // Realistic banking roll inward during orbital turns
        bodyTiltGroup.rotation.z = THREE.MathUtils.lerp(
            bodyTiltGroup.rotation.z,
            isRoaring ? 0 : -0.22,
            Math.min(1, dt * 4.5)
        );
        bodyTiltGroup.rotation.x = THREE.MathUtils.lerp(
            bodyTiltGroup.rotation.x,
            isRoaring ? 0.04 : 0.08,
            Math.min(1, dt * 4.5)
        );

        // Articulated wingbeats on both GLB models
        if (isRoaring) {
            const amp = 0.085;
            if (roarWingR) {
                roarWingR.rotation.z = Math.sin(t * 3.2) * amp;
                roarWingR.rotation.y = Math.cos(t * 3.2) * 0.05;
            }
            if (roarWingL) {
                roarWingL.rotation.z = -Math.sin(t * 3.2) * amp;
                roarWingL.rotation.y = -Math.cos(t * 3.2) * 0.05;
            }
            bodyTiltGroup.position.y = Math.sin(t * 2.6) * 0.05;
        } else {
            const flap = Math.sin(t * 6.2);
            const flapCos = Math.cos(t * 6.2);
            if (stdWingR) {
                stdWingR.rotation.z = flap * 0.28;
                stdWingR.rotation.y = flapCos * 0.09;
            }
            if (stdWingL) {
                stdWingL.rotation.z = -flap * 0.28;
                stdWingL.rotation.y = -flapCos * 0.09;
            }
            bodyTiltGroup.position.y = -flap * 0.07;
        }

        // Volumetric Eternal Flare fire shader & 220 fiery/purple embers
        eternalFlare.update(t, isRoaring);

        // Soft purple mana particle trail behind orbiting dragon
        trailHistory.unshift(dragonRig.position.clone());
        if (trailHistory.length > trailCount) {
            trailHistory.pop();
        }
        const posAttr = trailGeom.getAttribute('position');
        for (let i = 0; i < trailCount; i++) {
            const ptHist = trailHistory[Math.min(i, trailHistory.length - 1)] || dragonRig.position;
            const spread = (i / trailCount) * 0.48;
            posAttr.setXYZ(
                i,
                ptHist.x + Math.sin(t * 3.2 + i * 1.7) * spread,
                ptHist.y + Math.cos(t * 2.8 + i * 1.3) * spread + (i / trailCount) * 0.2,
                ptHist.z + Math.sin(t * 2.5 + i * 2.1) * spread
            );
        }
        posAttr.needsUpdate = true;

        renderer.render(scene, camera);
    };

    animate();
}
