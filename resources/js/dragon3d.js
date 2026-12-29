import * as THREE from 'three';

import wingColorUrl from '../assets/dragon/wing_color.png';
import wingEmissiveUrl from '../assets/dragon/wing_emissive.png';
import dorsalColorUrl from '../assets/dragon/dorsal_color.png';
import dorsalEmissiveUrl from '../assets/dragon/dorsal_emissive.png';
import limbColorUrl from '../assets/dragon/limb_color.png';
import limbEmissiveUrl from '../assets/dragon/limb_emissive.png';
import earColorUrl from '../assets/dragon/ear_color.png';
import earEmissiveUrl from '../assets/dragon/ear_emissive.png';
import tailFinColorUrl from '../assets/dragon/tailfin_color.png';
import tailFinEmissiveUrl from '../assets/dragon/tailfin_emissive.png';
import bellyColorUrl from '../assets/dragon/belly_color.png';

function loadTexture(loader, url, { repeat = false, anisotropy = 4 } = {}) {
    const tex = loader.load(url);
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = anisotropy;
    if (repeat) {
        tex.wrapS = THREE.RepeatWrapping;
        tex.wrapT = THREE.RepeatWrapping;
    } else {
        tex.wrapS = THREE.ClampToEdgeWrapping;
        tex.wrapT = THREE.ClampToEdgeWrapping;
    }
    return tex;
}

function applyPlanarUVs(geometry) {
    geometry.computeBoundingBox();
    const box = geometry.boundingBox;
    const minX = box.min.x;
    const minY = box.min.y;
    const spanX = Math.max(0.0001, box.max.x - minX);
    const spanY = Math.max(0.0001, box.max.y - minY);

    const pos = geometry.attributes.position;
    const uvs = new Float32Array(pos.count * 2);
    for (let i = 0; i < pos.count; i++) {
        uvs[i * 2] = THREE.MathUtils.clamp((pos.getX(i) - minX) / spanX, 0.01, 0.99);
        uvs[i * 2 + 1] = THREE.MathUtils.clamp((pos.getY(i) - minY) / spanY, 0.01, 0.99);
    }
    geometry.setAttribute('uv', new THREE.BufferAttribute(uvs, 2));
    return geometry;
}

function createEarCrestGeometry(length, width) {
    const shape = new THREE.Shape();
    shape.moveTo(0, 0);
    shape.quadraticCurveTo(length * 0.36, width * 0.62, length, width * 0.14);
    shape.quadraticCurveTo(length * 0.45, -width * 0.42, 0, -width * 0.16);
    shape.closePath();

    const geom = new THREE.ExtrudeGeometry(shape, {
        depth: 0.048,
        bevelEnabled: true,
        bevelThickness: 0.02,
        bevelSize: 0.015,
        bevelSegments: 2,
        curveSegments: 10,
    });
    geom.translate(0, 0, -0.024);
    return applyPlanarUVs(geom);
}

/**
 * Create a live-deformable 3D curved wing surface mapped 1:1 with the official
 * purple-recolored Acnologia wing texture (wing_color.png + wing_emissive.png).
 */
function createDynamicWingSurface(width, height, segsX, segsY, pivotU, pivotV) {
    const geom = new THREE.PlaneGeometry(width, height, segsX, segsY);
    // Shift vertices so the wing's shoulder root (pivotU, pivotV) sits at local (0, 0, 0)
    const offsetX = -(pivotU - 0.5) * width;
    const offsetY = -(pivotV - 0.5) * height;
    geom.translate(offsetX, offsetY, 0);

    const pos = geom.attributes.position;
    const uv = geom.attributes.uv;
    const baseData = new Float32Array(pos.count * 3); // x0, y0, radialDist (0..1)

    for (let i = 0; i < pos.count; i++) {
        const x0 = pos.getX(i);
        const y0 = pos.getY(i);
        const u = uv.getX(i);
        const v = uv.getY(i);
        const radial = Math.min(1, Math.hypot(u - pivotU, (v - pivotV) * 0.85) / 0.92);
        baseData[i * 3] = x0;
        baseData[i * 3 + 1] = y0;
        baseData[i * 3 + 2] = radial;

        // Initial natural 3D aerodynamic wing camber
        const camberZ = -Math.pow(radial, 1.45) * 0.32 + Math.sin(v * Math.PI) * 0.14 * radial;
        pos.setZ(i, camberZ);
    }
    geom.computeVertexNormals();
    return { geom, baseData };
}

function buildFeatheredDragon(maxAnisotropy) {
    const root = new THREE.Group();
    const loader = new THREE.TextureLoader();

    const wingColor = loadTexture(loader, wingColorUrl, { anisotropy: maxAnisotropy });
    const wingEmissive = loadTexture(loader, wingEmissiveUrl, { anisotropy: maxAnisotropy });

    const dorsalColor = loadTexture(loader, dorsalColorUrl, { repeat: true, anisotropy: maxAnisotropy });
    const dorsalEmissive = loadTexture(loader, dorsalEmissiveUrl, { repeat: true, anisotropy: maxAnisotropy });

    const limbColor = loadTexture(loader, limbColorUrl, { repeat: true, anisotropy: maxAnisotropy });
    const limbEmissive = loadTexture(loader, limbEmissiveUrl, { repeat: true, anisotropy: maxAnisotropy });

    const earColor = loadTexture(loader, earColorUrl, { anisotropy: maxAnisotropy });
    const earEmissive = loadTexture(loader, earEmissiveUrl, { anisotropy: maxAnisotropy });

    const tailFinColor = loadTexture(loader, tailFinColorUrl, { anisotropy: maxAnisotropy });
    const tailFinEmissive = loadTexture(loader, tailFinEmissiveUrl, { anisotropy: maxAnisotropy });

    const bellyColor = loadTexture(loader, bellyColorUrl, { repeat: true, anisotropy: maxAnisotropy });

    // Authentic obsidian-black + glowing electric purple PBR materials
    const wingMat = new THREE.MeshStandardMaterial({
        map: wingColor,
        emissive: new THREE.Color('#a855f7'),
        emissiveMap: wingEmissive,
        emissiveIntensity: 0.72,
        alphaTest: 0.42,
        metalness: 0.14,
        roughness: 0.44,
        side: THREE.DoubleSide,
    });

    const wingBackMat = new THREE.MeshStandardMaterial({
        map: wingColor,
        color: new THREE.Color('#8e84a8'),
        emissive: new THREE.Color('#9333ea'),
        emissiveMap: wingEmissive,
        emissiveIntensity: 0.55,
        alphaTest: 0.45,
        metalness: 0.16,
        roughness: 0.48,
        side: THREE.DoubleSide,
    });

    const dorsalMat = new THREE.MeshStandardMaterial({
        map: dorsalColor,
        emissive: new THREE.Color('#a855f7'),
        emissiveMap: dorsalEmissive,
        emissiveIntensity: 0.75,
        metalness: 0.16,
        roughness: 0.4,
    });

    const limbMat = new THREE.MeshStandardMaterial({
        map: limbColor,
        emissive: new THREE.Color('#a855f7'),
        emissiveMap: limbEmissive,
        emissiveIntensity: 0.78,
        metalness: 0.16,
        roughness: 0.42,
    });

    const earMat = new THREE.MeshStandardMaterial({
        map: earColor,
        emissive: new THREE.Color('#a855f7'),
        emissiveMap: earEmissive,
        emissiveIntensity: 0.8,
        metalness: 0.16,
        roughness: 0.4,
        side: THREE.DoubleSide,
    });

    const tailFinMat = new THREE.MeshStandardMaterial({
        map: tailFinColor,
        emissive: new THREE.Color('#a855f7'),
        emissiveMap: tailFinEmissive,
        emissiveIntensity: 0.82,
        alphaTest: 0.44,
        metalness: 0.18,
        roughness: 0.38,
        side: THREE.DoubleSide,
    });

    const darkSlateMat = new THREE.MeshStandardMaterial({
        color: new THREE.Color('#1d1930'),
        metalness: 0.18,
        roughness: 0.42,
    });

    const paleChestMat = new THREE.MeshStandardMaterial({
        color: new THREE.Color('#cdd2e2'),
        metalness: 0.06,
        roughness: 0.52,
    });

    const bellyMat = new THREE.MeshStandardMaterial({
        map: bellyColor,
        metalness: 0.08,
        roughness: 0.48,
    });

    const clawMat = new THREE.MeshStandardMaterial({
        color: new THREE.Color('#cbd5e1'),
        metalness: 0.25,
        roughness: 0.32,
    });

    const violetGlowMat = new THREE.MeshStandardMaterial({
        color: new THREE.Color('#d8b4fe'),
        emissive: new THREE.Color('#a855f7'),
        emissiveIntensity: 1.4,
        metalness: 0.15,
        roughness: 0.28,
    });

    const eyeMat = new THREE.MeshBasicMaterial({ color: '#ffffff' });
    const toothMat = new THREE.MeshStandardMaterial({ color: '#f8fafc', roughness: 0.25, metalness: 0.1 });

    const bodyGroup = new THREE.Group();
    root.add(bodyGroup);

    // Sculpted athletic muscular torso (local +Z is forward, +Y is up)
    const chest = new THREE.Mesh(new THREE.SphereGeometry(0.56, 24, 20), dorsalMat);
    chest.scale.set(1.08, 0.9, 1.18);
    chest.position.set(0, 0.18, 0.24);
    bodyGroup.add(chest);

    // High-contrast smooth pale silver-ash pectoral & muscular chest + ribbed ventral belly!
    const pecLeft = new THREE.Mesh(new THREE.SphereGeometry(0.35, 18, 16), paleChestMat);
    pecLeft.scale.set(1.1, 0.9, 0.58);
    pecLeft.position.set(0.19, 0.08, 0.49);
    bodyGroup.add(pecLeft);

    const pecRight = pecLeft.clone();
    pecRight.position.x = -0.19;
    bodyGroup.add(pecRight);

    const abdomen = new THREE.Mesh(new THREE.CapsuleGeometry(0.36, 0.64, 12, 18), bellyMat);
    abdomen.rotation.x = Math.PI * 0.42;
    abdomen.position.set(0, -0.18, 0.02);
    bodyGroup.add(abdomen);

    const backArmor = new THREE.Mesh(new THREE.CapsuleGeometry(0.42, 0.88, 12, 20), dorsalMat);
    backArmor.rotation.x = Math.PI * 0.44;
    backArmor.position.set(0, 0.04, -0.16);
    bodyGroup.add(backArmor);

    // Sculpted overlapping dorsal spine armor plates with exact Acnologia '3'-rune texture!
    for (let i = 0; i < 5; i++) {
        const plate = new THREE.Mesh(new THREE.BoxGeometry(0.36 - i * 0.025, 0.09, 0.28), dorsalMat);
        plate.position.set(0, 0.44 - i * 0.085, 0.42 - i * 0.24);
        plate.rotation.x = -0.42;
        bodyGroup.add(plate);
    }

    // Neck + Head Group
    const neckGroup = new THREE.Group();
    neckGroup.position.set(0, 0.34, 0.62);
    bodyGroup.add(neckGroup);

    const neck1 = new THREE.Mesh(new THREE.CapsuleGeometry(0.29, 0.44, 10, 16), dorsalMat);
    neck1.rotation.x = Math.PI * 0.32;
    neck1.position.set(0, 0.14, 0.22);
    neckGroup.add(neck1);

    const neckBelly = new THREE.Mesh(new THREE.CapsuleGeometry(0.23, 0.38, 10, 14), bellyMat);
    neckBelly.rotation.x = Math.PI * 0.32;
    neckBelly.position.set(0, 0.03, 0.3);
    neckGroup.add(neckBelly);

    const headGroup = new THREE.Group();
    headGroup.position.set(0, 0.32, 0.54);
    neckGroup.add(headGroup);

    // Domed obsidian cranium + signature smooth pale silver-ash rounded snout ridge!
    const cranium = new THREE.Mesh(new THREE.SphereGeometry(0.33, 22, 18), dorsalMat);
    cranium.scale.set(0.92, 0.86, 1.24);
    cranium.position.set(0, 0.08, 0.1);
    headGroup.add(cranium);

    const snout = new THREE.Mesh(new THREE.CapsuleGeometry(0.2, 0.42, 12, 18), darkSlateMat);
    snout.rotation.x = Math.PI * 0.52;
    snout.scale.set(0.96, 1.0, 0.84);
    snout.position.set(0, 0.02, 0.43);
    headGroup.add(snout);

    const snoutBridge = new THREE.Mesh(new THREE.SphereGeometry(0.19, 18, 14), paleChestMat);
    snoutBridge.scale.set(0.76, 0.62, 1.52);
    snoutBridge.position.set(0, 0.09, 0.46);
    headGroup.add(snoutBridge);

    // Glowing purple tribal eye-flame markings, glowing white round eyes & twin swept-back ear crests
    [-1, 1].forEach((side) => {
        const brow = new THREE.Mesh(new THREE.TorusGeometry(0.14, 0.03, 8, 16, Math.PI * 0.92), violetGlowMat);
        brow.position.set(side * 0.2, 0.12, 0.34);
        brow.rotation.y = side * 0.65;
        brow.rotation.z = side * -0.18;
        headGroup.add(brow);

        const cheekStripe = new THREE.Mesh(new THREE.CapsuleGeometry(0.028, 0.24, 6, 10), violetGlowMat);
        cheekStripe.position.set(side * 0.22, 0.04, 0.2);
        cheekStripe.rotation.x = Math.PI * 0.42;
        cheekStripe.rotation.z = side * -0.25;
        headGroup.add(cheekStripe);

        const eye = new THREE.Mesh(new THREE.SphereGeometry(0.068, 14, 12), eyeMat);
        eye.position.set(side * 0.22, 0.04, 0.39);
        headGroup.add(eye);

        // Twin swept-back Acnologia ear-blade crests with real ear_color.png texture!
        const crestTop = new THREE.Mesh(createEarCrestGeometry(0.95, 0.3), earMat);
        crestTop.position.set(side * 0.17, 0.18, 0.14);
        crestTop.rotation.y = Math.PI * 0.5 + side * 0.36;
        crestTop.rotation.z = 0.58;
        headGroup.add(crestTop);

        const crestLow = new THREE.Mesh(createEarCrestGeometry(0.66, 0.22), earMat);
        crestLow.position.set(side * 0.24, 0.04, 0.08);
        crestLow.rotation.y = Math.PI * 0.5 + side * 0.52;
        crestLow.rotation.z = 0.24;
        headGroup.add(crestLow);
    });

    // Upper fangs
    for (let i = 0; i < 4; i++) {
        [-1, 1].forEach((side) => {
            const fang = new THREE.Mesh(new THREE.ConeGeometry(0.025, 0.09, 5), toothMat);
            fang.rotation.x = Math.PI;
            fang.position.set(side * (0.14 - i * 0.015), -0.09, 0.28 + i * 0.11);
            headGroup.add(fang);
        });
    }

    // Articulated lower jaw + signature pointed downward chin barb
    const jawGroup = new THREE.Group();
    jawGroup.position.set(0, -0.08, 0.18);
    headGroup.add(jawGroup);

    const lowerJaw = new THREE.Mesh(new THREE.CapsuleGeometry(0.14, 0.38, 10, 14), darkSlateMat);
    lowerJaw.rotation.x = Math.PI * 0.52;
    lowerJaw.scale.set(0.95, 1, 0.65);
    lowerJaw.position.set(0, -0.05, 0.24);
    jawGroup.add(lowerJaw);

    const chinSpike = new THREE.Mesh(new THREE.ConeGeometry(0.075, 0.34, 5), violetGlowMat);
    chinSpike.rotation.x = Math.PI * 0.88;
    chinSpike.position.set(0, -0.22, 0.38);
    jawGroup.add(chinSpike);

    for (let i = 0; i < 3; i++) {
        [-1, 1].forEach((side) => {
            const fang = new THREE.Mesh(new THREE.ConeGeometry(0.022, 0.08, 5), toothMat);
            fang.position.set(side * (0.11 - i * 0.015), 0.01, 0.18 + i * 0.11);
            jawGroup.add(fang);
        });
    }

    // Arcane violet energy breath cone inside jaws
    const breathGroup = new THREE.Group();
    breathGroup.position.set(0, -0.06, 0.52);
    headGroup.add(breathGroup);

    const breathCore = new THREE.Mesh(
        new THREE.ConeGeometry(0.28, 2.2, 16, 1, true),
        new THREE.MeshBasicMaterial({
            color: '#f5d0fe',
            transparent: true,
            opacity: 0.78,
            side: THREE.DoubleSide,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
        })
    );
    breathCore.rotation.x = -Math.PI * 0.5;
    breathCore.position.z = 1.1;
    breathGroup.add(breathCore);

    const breathOuter = new THREE.Mesh(
        new THREE.ConeGeometry(0.52, 2.6, 18, 1, true),
        new THREE.MeshBasicMaterial({
            color: '#9333ea',
            transparent: true,
            opacity: 0.48,
            side: THREE.DoubleSide,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
        })
    );
    breathOuter.rotation.x = -Math.PI * 0.5;
    breathOuter.position.z = 1.3;
    breathGroup.add(breathOuter);
    breathGroup.scale.setScalar(0.001);

    // Muscular Forearms & Hovering Hind Legs (mapped with real hand-painted Acnologia limb_color.png!)
    const arms = [];
    const legs = [];
    [-1, 1].forEach((side) => {
        const arm = new THREE.Group();
        arm.position.set(side * 0.54, 0.14, 0.34);
        bodyGroup.add(arm);

        const shoulder = new THREE.Mesh(new THREE.SphereGeometry(0.23, 16, 14), limbMat);
        shoulder.scale.set(1.05, 0.95, 1.05);
        shoulder.position.set(side * 0.04, 0.02, 0.02);
        arm.add(shoulder);

        const upperArm = new THREE.Mesh(new THREE.CapsuleGeometry(0.16, 0.42, 10, 14), limbMat);
        upperArm.rotation.z = side * 0.32;
        upperArm.rotation.x = 0.4;
        upperArm.position.set(side * 0.14, -0.22, 0.14);
        arm.add(upperArm);

        const forearm = new THREE.Mesh(new THREE.CapsuleGeometry(0.13, 0.42, 10, 14), limbMat);
        forearm.rotation.x = 1.05;
        forearm.position.set(side * 0.2, -0.44, 0.42);
        arm.add(forearm);

        // 4-toed dark dragon paw with sharp silver claws
        for (let c = -1.5; c <= 1.5; c += 1) {
            const claw = new THREE.Mesh(new THREE.ConeGeometry(0.032, 0.19, 5), clawMat);
            claw.rotation.x = 1.9;
            claw.position.set(side * 0.2 + c * 0.052, -0.5, 0.66);
            arm.add(claw);
        }
        arms.push(arm);

        const leg = new THREE.Group();
        leg.position.set(side * 0.35, -0.46, -0.22);
        bodyGroup.add(leg);

        const thigh = new THREE.Mesh(new THREE.CapsuleGeometry(0.21, 0.48, 10, 14), limbMat);
        thigh.rotation.x = 0.58;
        thigh.position.set(side * 0.08, -0.24, 0.12);
        leg.add(thigh);

        const shin = new THREE.Mesh(new THREE.CapsuleGeometry(0.14, 0.48, 10, 14), limbMat);
        shin.rotation.x = -0.35;
        shin.position.set(side * 0.1, -0.64, 0.08);
        leg.add(shin);

        for (let c = -1.5; c <= 1.5; c += 1) {
            const talon = new THREE.Mesh(new THREE.ConeGeometry(0.034, 0.2, 5), clawMat);
            talon.rotation.x = 1.5;
            talon.position.set(side * 0.1 + c * 0.055, -0.88, 0.24);
            leg.add(talon);
        }
        legs.push(leg);
    });

    // =========================================================================
    // AUTHENTIC ACNOLOGIA 3D CURVED FEATHERED WINGS (EXACT wing_color.png MOTIF!)
    // Live vertex-flexed 24x24 3D mesh + thickness backing + leading-edge wing spar!
    // =========================================================================
    const buildWing = (side) => {
        const pivot = new THREE.Group();
        pivot.position.set(side * 0.32, 0.32, -0.04);
        bodyGroup.add(pivot);

        const mirrorWrap = new THREE.Group();
        mirrorWrap.scale.x = side;
        // Slight clockwise tilt so the upright leading-edge bone rises ~42 deg up-out to the glowing purple elbow peak!
        mirrorWrap.rotation.z = -0.18;
        pivot.add(mirrorWrap);

        // Front primary textured wing mesh (pivot right at bottom-left shoulder spiral root u=0.08, v=0.24!)
        const frontSurface = createDynamicWingSurface(4.2, 4.2, 22, 22, 0.08, 0.24);
        const frontMesh = new THREE.Mesh(frontSurface.geom, wingMat);
        mirrorWrap.add(frontMesh);

        // Subtle rear thickness backing mesh for genuine 3D feather depth from grazing angles
        const backSurface = createDynamicWingSurface(4.2, 4.2, 22, 22, 0.08, 0.24);
        const backMesh = new THREE.Mesh(backSurface.geom, wingBackMat);
        backMesh.position.z = -0.055;
        mirrorWrap.add(backMesh);

        // Sculpted 3D dark armored leading-edge wing-arm bone tracing shoulder (0,0) -> glowing purple elbow peak!
        const spar = new THREE.Mesh(new THREE.CapsuleGeometry(0.08, 1.75, 8, 12), darkSlateMat);
        spar.rotation.z = -0.34;
        spar.position.set(0.35, 0.92, -0.025);
        mirrorWrap.add(spar);

        return { pivot, surfaces: [frontSurface, backSurface] };
    };

    const wingRight = buildWing(1);
    const wingLeft = buildWing(-1);

    // 9-Segment Articulated Armored Tail + EXACT Pixel-Faithful Acnologia Crescent-Anchor Tail Fin!
    const tailSegments = [];
    let parentTail = bodyGroup;
    for (let i = 0; i < 9; i++) {
        const seg = new THREE.Group();
        if (i === 0) {
            seg.position.set(0, -0.34, -0.52);
        } else {
            seg.position.set(0, -0.03, -0.36);
        }
        parentTail.add(seg);

        const radius = Math.max(0.058, 0.24 - i * 0.022);
        const segMesh = new THREE.Mesh(new THREE.CapsuleGeometry(radius, 0.34, 8, 14), dorsalMat);
        segMesh.rotation.x = Math.PI * 0.5;
        segMesh.position.z = -0.18;
        seg.add(segMesh);

        const under = new THREE.Mesh(new THREE.SphereGeometry(radius * 0.84, 10, 8), bellyMat);
        under.scale.set(0.95, 0.65, 1.55);
        under.position.set(0, -radius * 0.48, -0.18);
        seg.add(under);

        // Flat armored dorsal scale plate mapped with real '3'-rune dorsal_color.png!
        const scute = new THREE.Mesh(new THREE.BoxGeometry(radius * 1.55, radius * 0.42, 0.26), dorsalMat);
        scute.position.set(0, radius * 0.82, -0.17);
        scute.rotation.x = -0.2;
        seg.add(scute);

        // Exact pixel-faithful symmetrical Acnologia crescent-anchor tail fin!
        if (i === 8) {
            const finGeom = new THREE.PlaneGeometry(1.18, 1.18, 6, 6);
            // Subtle 3D center spine ridge on the tail blade
            const fPos = finGeom.attributes.position;
            for (let k = 0; k < fPos.count; k++) {
                const fx = fPos.getX(k);
                fPos.setZ(k, (1 - Math.min(1, Math.abs(fx) * 1.8)) * 0.05);
            }
            finGeom.computeVertexNormals();
            // Stem sits near top of tailfin_color.png (y = +0.40), so shift fin backward so stem attaches to tail tip!
            finGeom.translate(0, -0.4, 0);

            const fin = new THREE.Mesh(finGeom, tailFinMat);
            fin.rotation.x = -Math.PI * 0.5;
            fin.position.set(0, 0.02, -0.28);
            seg.add(fin);

            const finBack = fin.clone();
            finBack.position.y = -0.02;
            seg.add(finBack);
        }

        tailSegments.push(seg);
        parentTail = seg;
    }

    return {
        root,
        bodyGroup,
        neckGroup,
        headGroup,
        jawGroup,
        breathGroup,
        wingLeft,
        wingRight,
        arms,
        legs,
        tailSegments,
    };
}

export function initDragon3D() {
    const stageWrap = document.getElementById('dragon-3d-wrap');
    const canvas = document.getElementById('dragon-3d-canvas');
    const trigger = document.querySelector('.dragon-3d-trigger');
    const bubble = document.getElementById('dragon-bubble');
    const bubbleText = bubble?.querySelector('.dragon-bubble-text');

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
    renderer.toneMappingExposure = 1.2;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, 1, 0.1, 100);
    camera.position.set(0, 0.55, 13.8);

    // Balanced studio lighting so dark obsidian feathers & vibrant hand-painted purple motifs shine clearly!
    scene.add(new THREE.HemisphereLight('#f5ecff', '#312352', 1.45));

    const keyLight = new THREE.DirectionalLight('#fff8ed', 2.0);
    keyLight.position.set(4.5, 6.5, 7.5);
    scene.add(keyLight);

    const violetRim = new THREE.DirectionalLight('#c084fc', 2.1);
    violetRim.position.set(-6, 4.5, -4);
    scene.add(violetRim);

    const frontFill = new THREE.PointLight('#d8b4fe', 2.2, 18);
    frontFill.position.set(0, -1.5, 6.5);
    scene.add(frontFill);

    const maxAniso = Math.min(8, renderer.capabilities.getMaxAnisotropy() || 4);
    const dragon = buildFeatheredDragon(maxAniso);
    dragon.root.scale.setScalar(0.55);
    scene.add(dragon.root);

    // Soft glowing circular mana sprite texture
    const sparkCanvas = document.createElement('canvas');
    sparkCanvas.width = 64;
    sparkCanvas.height = 64;
    const sctx = sparkCanvas.getContext('2d');
    const sg = sctx.createRadialGradient(32, 32, 2, 32, 32, 30);
    sg.addColorStop(0, 'rgba(255, 255, 255, 1)');
    sg.addColorStop(0.35, 'rgba(216, 180, 254, 0.85)');
    sg.addColorStop(0.75, 'rgba(147, 51, 234, 0.35)');
    sg.addColorStop(1, 'rgba(147, 51, 234, 0)');
    sctx.fillStyle = sg;
    sctx.fillRect(0, 0, 64, 64);
    const sparkTex = new THREE.CanvasTexture(sparkCanvas);

    // Floating 3D violet mana particle trail orbiting softly behind dragon
    const particleCount = 42;
    const pPositions = new Float32Array(particleCount * 3);
    const pGeom = new THREE.BufferGeometry();
    pGeom.setAttribute('position', new THREE.BufferAttribute(pPositions, 3));
    const pMat = new THREE.PointsMaterial({
        color: '#d8b4fe',
        map: sparkTex,
        size: 0.3,
        transparent: true,
        opacity: 0.85,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
    });
    const trailPoints = new THREE.Points(pGeom, pMat);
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

    const messages = [
        'Shadow Dragon guards Teknobara!',
        'Ready to build something epic?',
        'Spreading wings across the arch!',
        'Need a digital product? Say hi!',
    ];
    let msgIdx = 0;
    let roarStrength = 0;
    let showcaseTimer = 0;
    let bubbleTimeout = null;

    const triggerRoar = (cycleMessage = true) => {
        roarStrength = 1.0;
        showcaseTimer = 2.6;
        if (bubble && bubbleText) {
            if (cycleMessage) {
                msgIdx = (msgIdx + 1) % messages.length;
                bubbleText.textContent = messages[msgIdx];
            }
            bubble.classList.add('is-open');
            clearTimeout(bubbleTimeout);
            bubbleTimeout = window.setTimeout(() => bubble.classList.remove('is-open'), 3600);
        }
    };

    trigger?.addEventListener('click', () => triggerRoar(true));
    trigger?.addEventListener('mouseenter', () => {
        showcaseTimer = Math.max(showcaseTimer, 1.4);
        bubble?.classList.add('is-open');
    });
    trigger?.addEventListener('mouseleave', () => {
        clearTimeout(bubbleTimeout);
        bubbleTimeout = window.setTimeout(() => bubble?.classList.remove('is-open'), 900);
    });

    window.__dragon3d = { triggerRoar };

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

    const updateWingFlex = (wingObj, phase, spreadFactor) => {
        const flexAmp = THREE.MathUtils.lerp(0.58, 0.2, spreadFactor);
        wingObj.surfaces.forEach(({ geom, baseData }) => {
            const pos = geom.attributes.position;
            const uv = geom.attributes.uv;
            for (let i = 0; i < pos.count; i++) {
                const radial = baseData[i * 3 + 2];
                const v = uv.getY(i);
                const camber = -Math.pow(radial, 1.45) * 0.3 + Math.sin(v * Math.PI) * 0.14 * radial;
                const wave = Math.sin(phase - radial * 1.35) * flexAmp * Math.pow(radial, 1.55);
                pos.setZ(i, camber + wave);
            }
            pos.needsUpdate = true;
            geom.computeVertexNormals();
        });
    };

    const clock = new THREE.Clock();
    let orbitAngle = 0.28;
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

    const animate = () => {
        window.requestAnimationFrame(animate);
        if (!isVisible || document.hidden) return;

        const dt = Math.min(clock.getDelta(), 0.05);
        const t = clock.elapsedTime;

        roarStrength = Math.max(0, roarStrength - dt * 0.65);
        showcaseTimer = Math.max(0, showcaseTimer - dt);

        const isCompact = stageWrap.clientWidth < 500;
        const orbitRx = isCompact ? 2.15 : 2.9;
        const orbitRz = isCompact ? 1.65 : 2.25;

        const nearPerch = Math.cos(orbitAngle - 0.28);
        const inWingSpreadWindow = nearPerch > 0.78;
        const baseSpeed = reducedMotion ? 0 : (showcaseTimer > 0 ? 0.14 : (inWingSpreadWindow ? 0.32 : 0.78));
        orbitAngle = (orbitAngle + dt * baseSpeed) % (Math.PI * 2);

        const ox = Math.cos(orbitAngle) * orbitRx;
        const oz = Math.sin(orbitAngle) * orbitRz;
        const oy = oz < 0
            ? 0.95 + Math.sin(t * 2.4) * 0.14
            : 0.72 * Math.cos(orbitAngle) + 0.45 + Math.sin(t * 2.6) * 0.14;

        targetPos.set(ox, oy, oz);
        dragon.root.position.lerp(targetPos, reducedMotion ? 1 : Math.min(1, dt * 8));

        // Seamless depth layering: pass BEHIND the Arch portrait whenever oz < -0.15!
        setLayer(oz < -0.15 ? 'behind' : 'front');

        const vx = -Math.sin(orbitAngle) * orbitRx;
        const vz = Math.cos(orbitAngle) * orbitRz;
        const vy = (oz < 0 ? 0.15 : -0.3) * Math.sin(orbitAngle);

        const spreadFactor = Math.max(
            roarStrength,
            showcaseTimer > 0 ? 0.85 : (inWingSpreadWindow ? (nearPerch - 0.78) / 0.22 : 0)
        );

        if (spreadFactor > 0.25) {
            // Heroic 3/4 showcase angle so the massive official purple-tribal wings & diagonal breath shine!
            lookTarget.set(ox - 2.8, oy - 0.25, oz + 3.6);
        } else {
            lookTarget.set(ox + vx, oy + vy, oz + vz);
        }

        const prevQuat = dragon.root.quaternion.clone();
        dragon.root.lookAt(lookTarget);
        const goalQuat = dragon.root.quaternion.clone();
        dragon.root.quaternion.copy(prevQuat).slerp(goalQuat, reducedMotion ? 1 : Math.min(1, dt * 5.2));

        dragon.bodyGroup.rotation.z = THREE.MathUtils.lerp(
            dragon.bodyGroup.rotation.z,
            spreadFactor > 0.35 ? 0 : -0.26,
            Math.min(1, dt * 4)
        );

        // Live 3D wingbeat + aerodynamic feather tip wave flex!
        const flapFreq = roarStrength > 0.2 ? 11.0 : (spreadFactor > 0.35 ? 4.6 : 6.4);
        const phase = t * flapFreq;
        const flap = Math.sin(phase);

        const spreadZ = THREE.MathUtils.lerp(0.12 + flap * 0.46, 0.04 + flap * 0.16, spreadFactor);
        const sweepY = THREE.MathUtils.lerp(0.28, -0.14, spreadFactor);

        dragon.wingRight.pivot.rotation.set(0.1, sweepY, spreadZ);
        dragon.wingLeft.pivot.rotation.set(0.1, -sweepY, -spreadZ);

        updateWingFlex(dragon.wingRight, phase, spreadFactor);
        updateWingFlex(dragon.wingLeft, phase, spreadFactor);

        dragon.bodyGroup.position.y = -flap * 0.09;
        dragon.neckGroup.rotation.x = -0.14 + Math.sin(t * 2.5) * 0.06 - roarStrength * 0.2;
        dragon.headGroup.rotation.y = Math.sin(t * 1.8) * 0.08;

        const jawOpen = 0.08 + spreadFactor * 0.22 + roarStrength * 0.42;
        dragon.jawGroup.rotation.x = jawOpen;
        const breathScale = Math.max(0.001, roarStrength * 1.15);
        dragon.breathGroup.scale.set(
            breathScale * (0.92 + Math.sin(t * 36) * 0.14),
            breathScale * (0.92 + Math.cos(t * 32) * 0.14),
            breathScale * (1.0 + Math.sin(t * 28) * 0.18)
        );

        dragon.arms.forEach((arm, idx) => {
            const side = idx === 0 ? -1 : 1;
            arm.rotation.x = -0.12 - spreadFactor * 0.32 + flap * 0.08;
            arm.rotation.z = side * (0.12 + spreadFactor * 0.38);
        });
        dragon.legs.forEach((leg) => {
            leg.rotation.x = 0.18 - flap * 0.1;
        });

        dragon.tailSegments.forEach((seg, i) => {
            seg.rotation.y = Math.sin(t * 4.4 - i * 0.52) * (0.12 + i * 0.014);
            seg.rotation.x = Math.cos(t * 3.1 - i * 0.45) * 0.07 - 0.03;
        });

        trailHistory.unshift(dragon.root.position.clone());
        if (trailHistory.length > particleCount) {
            trailHistory.pop();
        }
        const posAttr = pGeom.getAttribute('position');
        for (let i = 0; i < particleCount; i++) {
            const pt = trailHistory[Math.min(i, trailHistory.length - 1)] || dragon.root.position;
            const spread = (i / particleCount) * 0.55;
            posAttr.setXYZ(
                i,
                pt.x + Math.sin(t * 3.2 + i * 1.7) * spread,
                pt.y + Math.cos(t * 2.8 + i * 1.3) * spread + (i / particleCount) * 0.25,
                pt.z + Math.sin(t * 2.5 + i * 2.1) * spread
            );
        }
        posAttr.needsUpdate = true;

        renderer.render(scene, camera);
    };

    showcaseTimer = 2.2;
    animate();
}
