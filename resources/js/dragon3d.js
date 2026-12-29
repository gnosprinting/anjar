import * as THREE from 'three';

/**
 * Procedural high-contrast PBR textures (black obsidian scales + glowing violet tribal runes)
 * inspired by the feathered black dragon silhouette, re-themed in obsidian black & neon violet.
 */
function createTribalTexture({ baseHex = '#0d0917', tribalA = '#a855f7', tribalB = '#e9d5ff', mode = 'scales' }) {
    const size = 512;
    const colorCanvas = document.createElement('canvas');
    colorCanvas.width = size;
    colorCanvas.height = size;
    const ctx = colorCanvas.getContext('2d');

    const emissiveCanvas = document.createElement('canvas');
    emissiveCanvas.width = size;
    emissiveCanvas.height = size;
    const ectx = emissiveCanvas.getContext('2d');

    // Base obsidian fill
    ctx.fillStyle = baseHex;
    ctx.fillRect(0, 0, size, size);
    ectx.fillStyle = '#000000';
    ectx.fillRect(0, 0, size, size);

    if (mode === 'belly') {
        // Sculpted pale silver-lavender ventral plates
        const grad = ctx.createLinearGradient(0, 0, size, 0);
        grad.addColorStop(0, '#6a608a');
        grad.addColorStop(0.25, '#bdb6d6');
        grad.addColorStop(0.5, '#e6e1f4');
        grad.addColorStop(0.75, '#bdb6d6');
        grad.addColorStop(1, '#6a608a');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, size, size);

        // Horizontal ribbed scale segments
        for (let y = 24; y < size; y += 38) {
            ctx.strokeStyle = 'rgba(42, 33, 72, 0.55)';
            ctx.lineWidth = 4;
            ctx.beginPath();
            ctx.moveTo(0, y);
            ctx.quadraticCurveTo(size * 0.5, y + 14, size, y);
            ctx.stroke();

            ctx.strokeStyle = 'rgba(255, 255, 255, 0.25)';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(0, y + 4);
            ctx.quadraticCurveTo(size * 0.5, y + 18, size, y + 4);
            ctx.stroke();
        }
    } else if (mode === 'feather') {
        // Deep glossy obsidian feather with dramatic glowing purple tribal crescent & flame ribs
        const baseGrad = ctx.createLinearGradient(0, 0, size, size);
        baseGrad.addColorStop(0, '#1e1633');
        baseGrad.addColorStop(0.5, '#0d0919');
        baseGrad.addColorStop(1, '#07050f');
        ctx.fillStyle = baseGrad;
        ctx.fillRect(0, 0, size, size);

        // Fine feather barbs
        ctx.strokeStyle = 'rgba(139, 92, 246, 0.14)';
        ctx.lineWidth = 2;
        for (let i = 0; i < size; i += 14) {
            ctx.beginPath();
            ctx.moveTo(0, i);
            ctx.lineTo(size, i - 64);
            ctx.stroke();
        }

        const drawTribalArc = (targetCtx, colorA, colorB) => {
            const g = targetCtx.createLinearGradient(0, 0, size, size);
            g.addColorStop(0, colorB);
            g.addColorStop(0.55, colorA);
            g.addColorStop(1, '#5b21b6');
            targetCtx.fillStyle = g;

            // Sleek sweeping violet tribal flame crescent along the feather blade
            targetCtx.beginPath();
            targetCtx.moveTo(size * 0.14, size * 0.24);
            targetCtx.bezierCurveTo(size * 0.48, size * 0.12, size * 0.78, size * 0.28, size * 0.94, size * 0.48);
            targetCtx.bezierCurveTo(size * 0.72, size * 0.42, size * 0.48, size * 0.34, size * 0.22, size * 0.42);
            targetCtx.bezierCurveTo(size * 0.42, size * 0.5, size * 0.64, size * 0.6, size * 0.84, size * 0.74);
            targetCtx.bezierCurveTo(size * 0.54, size * 0.68, size * 0.28, size * 0.56, size * 0.1, size * 0.4);
            targetCtx.closePath();
            targetCtx.fill();
        };

        drawTribalArc(ctx, tribalA, tribalB);
        drawTribalArc(ectx, tribalA, tribalB);
    } else {
        // Glossy deep obsidian scales + sleek thin glowing violet tribal tattoos
        ctx.strokeStyle = 'rgba(139, 92, 246, 0.1)';
        ctx.lineWidth = 2;
        const step = 32;
        for (let row = 0; row < size / step + 2; row++) {
            for (let col = 0; col < size / step + 2; col++) {
                const cx = col * step + (row % 2 ? step / 2 : 0);
                const cy = row * step;
                ctx.beginPath();
                ctx.arc(cx, cy, step * 0.54, 0.15 * Math.PI, 0.85 * Math.PI);
                ctx.stroke();
            }
        }

        const drawBodyRunes = (targetCtx) => {
            const g = targetCtx.createLinearGradient(0, 0, size, size);
            g.addColorStop(0, tribalB);
            g.addColorStop(0.5, tribalA);
            g.addColorStop(1, '#6d28d9');
            targetCtx.fillStyle = g;

            // Sleeker, sharper tribal flame streaks (not chunky bands)
            for (let k = 0; k < 2; k++) {
                const oy = k * 250 + 50;
                targetCtx.beginPath();
                targetCtx.moveTo(40, oy + 40);
                targetCtx.bezierCurveTo(150, oy - 10, 240, oy + 70, 360, oy + 18);
                targetCtx.bezierCurveTo(430, oy - 8, 470, oy + 20, 490, oy + 46);
                targetCtx.bezierCurveTo(445, oy + 32, 395, oy + 24, 345, oy + 40);
                targetCtx.bezierCurveTo(235, oy + 82, 145, oy + 12, 40, oy + 52);
                targetCtx.closePath();
                targetCtx.fill();
            }
        };

        drawBodyRunes(ctx);
        drawBodyRunes(ectx);
    }

    const map = new THREE.CanvasTexture(colorCanvas);
    map.colorSpace = THREE.SRGBColorSpace;
    map.wrapS = THREE.RepeatWrapping;
    map.wrapT = THREE.RepeatWrapping;

    const emissiveMap = new THREE.CanvasTexture(emissiveCanvas);
    emissiveMap.colorSpace = THREE.SRGBColorSpace;
    emissiveMap.wrapS = THREE.RepeatWrapping;
    emissiveMap.wrapT = THREE.RepeatWrapping;

    return { map, emissiveMap };
}

function createFeatherBladeGeometry(length, width, curveY = 0.14) {
    const shape = new THREE.Shape();
    shape.moveTo(0, 0);
    shape.quadraticCurveTo(length * 0.36, width * 0.56, length, curveY);
    shape.quadraticCurveTo(length * 0.44, -width * 0.44, 0, -width * 0.14);
    shape.closePath();

    const geom = new THREE.ExtrudeGeometry(shape, {
        depth: 0.045,
        bevelEnabled: true,
        bevelThickness: 0.022,
        bevelSize: 0.018,
        bevelSegments: 2,
        curveSegments: 10,
    });
    geom.translate(0, 0, -0.0225);
    return geom;
}

function createCrescentTailFinGeometry() {
    // Signature forked double-crescent blade fin (from reference top-view turnaround)
    const shape = new THREE.Shape();
    shape.moveTo(0, -0.08);
    shape.quadraticCurveTo(0.28, -0.14, 0.52, -0.58);
    shape.quadraticCurveTo(0.32, -0.26, 0.36, -0.04);
    shape.lineTo(0.76, -0.34);
    shape.quadraticCurveTo(0.56, 0, 0.76, 0.34);
    shape.lineTo(0.36, 0.04);
    shape.quadraticCurveTo(0.32, 0.26, 0.52, 0.58);
    shape.quadraticCurveTo(0.28, 0.14, 0, 0.08);
    shape.closePath();

    const geom = new THREE.ExtrudeGeometry(shape, {
        depth: 0.05,
        bevelEnabled: true,
        bevelThickness: 0.02,
        bevelSize: 0.016,
        bevelSegments: 2,
    });
    geom.translate(0, 0, -0.025);
    return geom;
}

function buildFeatheredDragon() {
    const root = new THREE.Group();

    const bodyTex = createTribalTexture({ mode: 'scales' });
    const featherTex = createTribalTexture({ mode: 'feather' });
    const bellyTex = createTribalTexture({ mode: 'belly' });

    const obsidianMat = new THREE.MeshStandardMaterial({
        map: bodyTex.map,
        emissive: new THREE.Color('#9333ea'),
        emissiveMap: bodyTex.emissiveMap,
        emissiveIntensity: 0.95,
        metalness: 0.52,
        roughness: 0.22,
    });

    const darkArmorMat = new THREE.MeshStandardMaterial({
        color: new THREE.Color('#120d22'),
        metalness: 0.6,
        roughness: 0.2,
    });

    const violetGlowMat = new THREE.MeshStandardMaterial({
        color: new THREE.Color('#c084fc'),
        emissive: new THREE.Color('#a855f7'),
        emissiveIntensity: 1.8,
        metalness: 0.2,
        roughness: 0.2,
    });

    const featherMat = new THREE.MeshStandardMaterial({
        map: featherTex.map,
        emissive: new THREE.Color('#a855f7'),
        emissiveMap: featherTex.emissiveMap,
        emissiveIntensity: 1.15,
        metalness: 0.44,
        roughness: 0.25,
    });

    const bellyMat = new THREE.MeshStandardMaterial({
        map: bellyTex.map,
        metalness: 0.12,
        roughness: 0.42,
    });

    const eyeMat = new THREE.MeshBasicMaterial({ color: '#ffffff' });
    const toothMat = new THREE.MeshStandardMaterial({ color: '#f4f1ff', roughness: 0.25, metalness: 0.1 });

    const bodyGroup = new THREE.Group();
    root.add(bodyGroup);

    // Sculpted athletic muscular torso (local +Z is forward, +Y is up)
    const chest = new THREE.Mesh(new THREE.SphereGeometry(0.56, 24, 20), obsidianMat);
    chest.scale.set(1.06, 0.92, 1.18);
    chest.position.set(0, 0.18, 0.24);
    bodyGroup.add(chest);

    // Sculpted pale silver-lavender pectoral & abdomen armor
    const pecLeft = new THREE.Mesh(new THREE.SphereGeometry(0.32, 18, 16), bellyMat);
    pecLeft.scale.set(1.05, 0.85, 0.85);
    pecLeft.position.set(0.22, 0.08, 0.56);
    bodyGroup.add(pecLeft);

    const pecRight = pecLeft.clone();
    pecRight.position.x = -0.22;
    bodyGroup.add(pecRight);

    const abdomen = new THREE.Mesh(new THREE.CapsuleGeometry(0.34, 0.62, 12, 18), bellyMat);
    abdomen.rotation.x = Math.PI * 0.42;
    abdomen.position.set(0, -0.18, -0.02);
    bodyGroup.add(abdomen);

    const backArmor = new THREE.Mesh(new THREE.CapsuleGeometry(0.4, 0.85, 12, 20), obsidianMat);
    backArmor.rotation.x = Math.PI * 0.44;
    backArmor.position.set(0, 0.02, -0.16);
    bodyGroup.add(backArmor);

    // Dorsal armored violet-tipped back ridges
    for (let i = 0; i < 6; i++) {
        const ridge = new THREE.Mesh(new THREE.ConeGeometry(0.11 - i * 0.01, 0.34 - i * 0.03, 5), i % 2 === 0 ? darkArmorMat : violetGlowMat);
        ridge.position.set(0, 0.52 - i * 0.09, 0.42 - i * 0.24);
        ridge.rotation.x = -0.68;
        bodyGroup.add(ridge);
    }

    // Neck + Head Group
    const neckGroup = new THREE.Group();
    neckGroup.position.set(0, 0.34, 0.62);
    bodyGroup.add(neckGroup);

    const neck1 = new THREE.Mesh(new THREE.CapsuleGeometry(0.28, 0.42, 10, 16), obsidianMat);
    neck1.rotation.x = Math.PI * 0.32;
    neck1.position.set(0, 0.14, 0.22);
    neckGroup.add(neck1);

    const neckBelly = new THREE.Mesh(new THREE.CapsuleGeometry(0.21, 0.36, 10, 14), bellyMat);
    neckBelly.rotation.x = Math.PI * 0.32;
    neckBelly.position.set(0, 0.04, 0.29);
    neckGroup.add(neckBelly);

    const headGroup = new THREE.Group();
    headGroup.position.set(0, 0.32, 0.54);
    neckGroup.add(headGroup);

    // Sleek domed obsidian cranium & blunt rounded dragon snout (reference #9 & #10)
    const cranium = new THREE.Mesh(new THREE.SphereGeometry(0.32, 22, 18), obsidianMat);
    cranium.scale.set(0.92, 0.86, 1.24);
    cranium.position.set(0, 0.08, 0.1);
    headGroup.add(cranium);

    const snout = new THREE.Mesh(new THREE.CapsuleGeometry(0.2, 0.44, 12, 18), obsidianMat);
    snout.rotation.x = Math.PI * 0.52;
    snout.scale.set(0.95, 1.0, 0.84);
    snout.position.set(0, 0.02, 0.44);
    headGroup.add(snout);

    // Glowing violet brow tribal markings
    [-1, 1].forEach((side) => {
        const brow = new THREE.Mesh(new THREE.TorusGeometry(0.14, 0.026, 8, 16, Math.PI * 0.85), violetGlowMat);
        brow.position.set(side * 0.2, 0.12, 0.34);
        brow.rotation.y = side * 0.65;
        brow.rotation.z = side * -0.2;
        headGroup.add(brow);

        // Iconic glowing pure-white round eye
        const eye = new THREE.Mesh(new THREE.SphereGeometry(0.068, 14, 12), eyeMat);
        eye.position.set(side * 0.22, 0.05, 0.38);
        headGroup.add(eye);

        // Swept-back twin blade ear crests (upper & lower)
        const crestTop = new THREE.Mesh(createFeatherBladeGeometry(0.86, 0.24, 0.08), featherMat);
        crestTop.position.set(side * 0.18, 0.18, 0.12);
        crestTop.rotation.y = Math.PI * 0.5 + side * 0.38;
        crestTop.rotation.z = 0.52;
        headGroup.add(crestTop);

        const crestLow = new THREE.Mesh(createFeatherBladeGeometry(0.62, 0.18, 0.04), featherMat);
        crestLow.position.set(side * 0.24, 0.04, 0.06);
        crestLow.rotation.y = Math.PI * 0.5 + side * 0.52;
        crestLow.rotation.z = 0.22;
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

    // Articulated lower jaw + signature sharp downward chin spike!
    const jawGroup = new THREE.Group();
    jawGroup.position.set(0, -0.08, 0.18);
    headGroup.add(jawGroup);

    const lowerJaw = new THREE.Mesh(new THREE.CapsuleGeometry(0.14, 0.38, 10, 14), darkArmorMat);
    lowerJaw.rotation.x = Math.PI * 0.52;
    lowerJaw.scale.set(0.95, 1, 0.65);
    lowerJaw.position.set(0, -0.05, 0.24);
    jawGroup.add(lowerJaw);

    // Signature pointed chin spike (sharp downward barb with violet glow)
    const chinSpike = new THREE.Mesh(new THREE.ConeGeometry(0.075, 0.34, 5), violetGlowMat);
    chinSpike.rotation.x = Math.PI * 0.88;
    chinSpike.position.set(0, -0.22, 0.38);
    jawGroup.add(chinSpike);

    // Lower fangs
    for (let i = 0; i < 3; i++) {
        [-1, 1].forEach((side) => {
            const fang = new THREE.Mesh(new THREE.ConeGeometry(0.022, 0.08, 5), toothMat);
            fang.position.set(side * (0.11 - i * 0.015), 0.01, 0.18 + i * 0.11);
            jawGroup.add(fang);
        });
    }

    // Arcane violet energy breath cone inside jaws (visible when roaring / spreading wings!)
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

    // Articulated Clawed Forearms & Hovering Hind Legs
    const arms = [];
    const legs = [];
    [-1, 1].forEach((side) => {
        const arm = new THREE.Group();
        arm.position.set(side * 0.54, 0.12, 0.34);
        bodyGroup.add(arm);

        const upperArm = new THREE.Mesh(new THREE.CapsuleGeometry(0.15, 0.44, 10, 14), obsidianMat);
        upperArm.rotation.z = side * 0.32;
        upperArm.rotation.x = 0.4;
        upperArm.position.set(side * 0.12, -0.22, 0.14);
        arm.add(upperArm);

        const forearm = new THREE.Mesh(new THREE.CapsuleGeometry(0.12, 0.42, 10, 14), obsidianMat);
        forearm.rotation.x = 1.05;
        forearm.position.set(side * 0.18, -0.44, 0.42);
        arm.add(forearm);

        for (let c = -1; c <= 1; c++) {
            const claw = new THREE.Mesh(new THREE.ConeGeometry(0.032, 0.18, 5), darkArmorMat);
            claw.rotation.x = 1.9;
            claw.position.set(side * 0.18 + c * 0.06, -0.5, 0.66);
            arm.add(claw);
        }
        arms.push(arm);

        const leg = new THREE.Group();
        leg.position.set(side * 0.34, -0.48, -0.24);
        bodyGroup.add(leg);

        const thigh = new THREE.Mesh(new THREE.CapsuleGeometry(0.19, 0.46, 10, 14), obsidianMat);
        thigh.rotation.x = 0.55;
        thigh.position.set(side * 0.08, -0.24, 0.12);
        leg.add(thigh);

        const shin = new THREE.Mesh(new THREE.CapsuleGeometry(0.13, 0.48, 10, 14), darkArmorMat);
        shin.rotation.x = -0.35;
        shin.position.set(side * 0.1, -0.64, 0.08);
        leg.add(shin);

        for (let c = -1; c <= 1; c++) {
            const talon = new THREE.Mesh(new THREE.ConeGeometry(0.035, 0.2, 5), darkArmorMat);
            talon.rotation.x = 1.5;
            talon.position.set(side * 0.1 + c * 0.065, -0.88, 0.24);
            leg.add(talon);
        }
        legs.push(leg);
    });

    // HUGE Multi-Tiered Articulated 3D Feathered Wings (broad fan of plumes visible front-on & in profile!)
    const buildWing = (side) => {
        const inner = new THREE.Group();
        inner.position.set(side * 0.36, 0.36, 0.04);
        bodyGroup.add(inner);

        // Armored inner wing spar angled dramatically upward
        const sparInner = new THREE.Mesh(new THREE.CapsuleGeometry(0.11, 1.26, 10, 14), darkArmorMat);
        sparInner.rotation.z = side * -1.06;
        sparInner.position.set(side * 0.56, 0.34, -0.05);
        inner.add(sparInner);

        // Inner covert feather tier (6 overlapping curved blades fanning downward-outward)
        for (let i = 0; i < 6; i++) {
            const blade = new THREE.Mesh(
                createFeatherBladeGeometry(1.25 + i * 0.16, 0.46, 0.1),
                featherMat
            );
            blade.position.set(side * (0.2 + i * 0.18), 0.16 + i * 0.11, -0.07 - i * 0.03);
            blade.rotation.y = side === 1 ? 0.16 : Math.PI - 0.16;
            blade.rotation.z = side * (-0.52 + i * 0.12);
            blade.rotation.x = 0.08;
            inner.add(blade);
        }

        // Articulated outer wingtip joint
        const outer = new THREE.Group();
        outer.position.set(side * 1.08, 0.62, -0.1);
        inner.add(outer);

        const sparOuter = new THREE.Mesh(new THREE.CapsuleGeometry(0.09, 1.46, 10, 14), darkArmorMat);
        sparOuter.rotation.z = side * -1.46;
        sparOuter.position.set(side * 0.72, 0.1, -0.06);
        outer.add(sparOuter);

        // Outer primary flight feathers (7 massive broad sweeping plumes!)
        for (let i = 0; i < 7; i++) {
            const len = 2.08 - i * 0.14;
            const blade = new THREE.Mesh(
                createFeatherBladeGeometry(len, 0.48 - i * 0.02, 0.14),
                featherMat
            );
            blade.position.set(side * (0.04 + i * 0.17), 0.18 - i * 0.1, -0.04 - i * 0.03);
            blade.rotation.y = side === 1 ? 0.12 : Math.PI - 0.12;
            blade.rotation.z = side * (0.34 - i * 0.18);
            blade.rotation.x = 0.06;
            outer.add(blade);
        }

        return { inner, outer };
    };

    const wingRight = buildWing(1);
    const wingLeft = buildWing(-1);

    // 9-Segment Articulated Armored Tail + Signature 3D Crescent-Trident Tail Blade
    const tailSegments = [];
    let parentTail = bodyGroup;
    for (let i = 0; i < 9; i++) {
        const seg = new THREE.Group();
        if (i === 0) {
            seg.position.set(0, -0.36, -0.52);
        } else {
            seg.position.set(0, -0.04, -0.36);
        }
        parentTail.add(seg);

        const radius = Math.max(0.055, 0.24 - i * 0.022);
        const segMesh = new THREE.Mesh(new THREE.CapsuleGeometry(radius, 0.32, 8, 12), i % 2 === 0 ? obsidianMat : darkArmorMat);
        segMesh.rotation.x = Math.PI * 0.5;
        segMesh.position.z = -0.18;
        seg.add(segMesh);

        // Pale underside segment
        const under = new THREE.Mesh(new THREE.SphereGeometry(radius * 0.82, 10, 8), bellyMat);
        under.scale.set(0.95, 0.65, 1.5);
        under.position.set(0, -radius * 0.45, -0.18);
        seg.add(under);

        // Glowing violet dorsal ridge on tail
        const spike = new THREE.Mesh(new THREE.ConeGeometry(radius * 0.45, radius * 1.4, 4), violetGlowMat);
        spike.rotation.x = -0.7;
        spike.position.set(0, radius * 0.95, -0.16);
        seg.add(spike);

        // Iconic double-crescent / trident fin at the tail tip!
        if (i === 8) {
            const fin = new THREE.Mesh(createCrescentTailFinGeometry(), featherMat);
            fin.rotation.y = Math.PI * 0.5;
            fin.rotation.x = Math.PI * 0.5;
            fin.position.set(0, 0, -0.32);
            seg.add(fin);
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
    renderer.toneMappingExposure = 1.24;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, 1, 0.1, 100);
    camera.position.set(0, 0.55, 13.6);

    // Dramatic 3-point + violet rim lighting so obsidian black scales gleam in 3D!
    scene.add(new THREE.AmbientLight('#d8ccff', 0.95));

    const keyLight = new THREE.DirectionalLight('#fff2d6', 2.4);
    keyLight.position.set(5, 7, 6);
    scene.add(keyLight);

    const violetRim = new THREE.DirectionalLight('#c084fc', 2.6);
    violetRim.position.set(-6, 4, -4);
    scene.add(violetRim);

    const underFill = new THREE.PointLight('#9333ea', 3.2, 16);
    underFill.position.set(0, -3, 3.5);
    scene.add(underFill);

    const dragon = buildFeatheredDragon();
    dragon.root.scale.setScalar(0.54);
    scene.add(dragon.root);

    // Soft glowing circular mana sprite texture (replaces square points)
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
    for (let i = 0; i < particleCount; i++) {
        pPositions[i * 3] = 0;
        pPositions[i * 3 + 1] = 0;
        pPositions[i * 3 + 2] = 0;
    }
    const pGeom = new THREE.BufferGeometry();
    pGeom.setAttribute('position', new THREE.BufferAttribute(pPositions, 3));
    const pMat = new THREE.PointsMaterial({
        color: '#d8b4fe',
        map: sparkTex,
        size: 0.32,
        transparent: true,
        opacity: 0.85,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
    });
    const trailPoints = new THREE.Points(pGeom, pMat);
    scene.add(trailPoints);

    // Resize sync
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

    // Speech bubble & Roar / Wing-Spread showcase interaction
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

    // Expose hook for debugging/screenshots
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

    const clock = new THREE.Clock();
    let orbitAngle = 0.28; // Start visibly perched at front-right spreading wings!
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

        // Smoothly decay roar & showcase timers
        roarStrength = Math.max(0, roarStrength - dt * 0.65);
        showcaseTimer = Math.max(0, showcaseTimer - dt);

        // Orbit around the Arch portrait:
        // Elliptical horizontal orbit wide enough so z=0 turning points happen OUTSIDE the Arch frame
        // while keeping full expanded wingspan unclipped inside the 780px canvas!
        const isCompact = stageWrap.clientWidth < 500;
        const orbitRx = isCompact ? 2.15 : 2.95;
        const orbitRz = isCompact ? 1.65 : 2.25;

        // Periodically slow down near upper-right (angle ~ 0.25) to majestically spread wings!
        const nearPerch = Math.cos(orbitAngle - 0.28);
        const inWingSpreadWindow = nearPerch > 0.78;
        const baseSpeed = reducedMotion ? 0 : (showcaseTimer > 0 ? 0.14 : (inWingSpreadWindow ? 0.32 : 0.78));
        orbitAngle = (orbitAngle + dt * baseSpeed) % (Math.PI * 2);

        const ox = Math.cos(orbitAngle) * orbitRx;
        const oz = Math.sin(orbitAngle) * orbitRz;
        // Rise gracefully while sweeping behind the top of the arch, swoop lower across the bottom-front!
        const oy = oz < 0
            ? 0.95 + Math.sin(t * 2.4) * 0.14
            : 0.72 * Math.cos(orbitAngle) + 0.45 + Math.sin(t * 2.6) * 0.14;

        targetPos.set(ox, oy, oz);
        dragon.root.position.lerp(targetPos, reducedMotion ? 1 : Math.min(1, dt * 8));

        // Seamless depth layering: pass BEHIND the Arch portrait whenever oz < 0!
        // Because orbitRx > portrait half-width, z crosses 0 cleanly outside the portrait frame.
        setLayer(oz < -0.15 ? 'behind' : 'front');

        // Compute flight velocity tangent so dragon faces where it flies — or heroic 3/4 profile during wing-spread showcase!
        const vx = -Math.sin(orbitAngle) * orbitRx;
        const vz = Math.cos(orbitAngle) * orbitRz;
        const vy = (oz < 0 ? 0.15 : -0.3) * Math.sin(orbitAngle);

        const spreadFactor = Math.max(
            roarStrength,
            showcaseTimer > 0 ? 0.85 : (inWingSpreadWindow ? (nearPerch - 0.78) / 0.22 : 0)
        );

        if (spreadFactor > 0.25) {
            // Heroic 3/4 angle facing left-front so head silhouette, chin barb, wings & diagonal energy breath all read cleanly!
            lookTarget.set(ox - 3.6, oy - 0.2, oz + 2.8);
        } else {
            lookTarget.set(ox + vx, oy + vy, oz + vz);
        }

        const prevQuat = dragon.root.quaternion.clone();
        dragon.root.lookAt(lookTarget);
        const goalQuat = dragon.root.quaternion.clone();
        dragon.root.quaternion.copy(prevQuat).slerp(goalQuat, reducedMotion ? 1 : Math.min(1, dt * 5.2));

        // Realistic dragon banking roll into orbital turns
        dragon.bodyGroup.rotation.z = THREE.MathUtils.lerp(
            dragon.bodyGroup.rotation.z,
            spreadFactor > 0.35 ? 0 : -0.28,
            Math.min(1, dt * 4)
        );

        // Articulated 3D wingbeat + wide majestic wing-spread!
        const flapFreq = roarStrength > 0.2 ? 12.5 : (spreadFactor > 0.35 ? 5.2 : 6.8);
        const flap = Math.sin(t * flapFreq);
        const flapLag = Math.sin(t * flapFreq - 0.65);

        // When spreading wings wide: open shoulders back & extend outer wingtips flat & grand!
        const innerSpreadZ = THREE.MathUtils.lerp(0.18 + flap * 0.56, 0.08 + flap * 0.22, spreadFactor);
        const innerSweepY = THREE.MathUtils.lerp(0.32, -0.24, spreadFactor);
        const outerFlexZ = THREE.MathUtils.lerp(-0.24 + flapLag * 0.42, 0.12 + flapLag * 0.14, spreadFactor);

        dragon.wingRight.inner.rotation.set(0.14, innerSweepY, innerSpreadZ);
        dragon.wingRight.outer.rotation.set(0, -0.1 * (1 - spreadFactor), outerFlexZ);

        dragon.wingLeft.inner.rotation.set(0.14, -innerSweepY, -innerSpreadZ);
        dragon.wingLeft.outer.rotation.set(0, 0.1 * (1 - spreadFactor), -outerFlexZ);

        // Synced body lift on wing downstroke + neck/head alertness
        dragon.bodyGroup.position.y = -flap * 0.09;
        dragon.neckGroup.rotation.x = -0.12 + Math.sin(t * 2.5) * 0.06 - roarStrength * 0.22;
        dragon.headGroup.rotation.y = Math.sin(t * 1.8) * 0.1;

        // Open jaw & blast glowing violet arcane breath during roar/showcase!
        const jawOpen = 0.08 + spreadFactor * 0.22 + roarStrength * 0.42;
        dragon.jawGroup.rotation.x = jawOpen;
        const breathScale = Math.max(0.001, roarStrength * 1.15);
        dragon.breathGroup.scale.set(
            breathScale * (0.92 + Math.sin(t * 36) * 0.14),
            breathScale * (0.92 + Math.cos(t * 32) * 0.14),
            breathScale * (1.0 + Math.sin(t * 28) * 0.18)
        );

        // Arms & legs react to flight & wing spread
        dragon.arms.forEach((arm, idx) => {
            const side = idx === 0 ? -1 : 1;
            arm.rotation.x = -0.12 - spreadFactor * 0.35 + flap * 0.08;
            arm.rotation.z = side * (0.12 + spreadFactor * 0.42);
        });
        dragon.legs.forEach((leg) => {
            leg.rotation.x = 0.18 - flap * 0.1;
        });

        // Smooth sinusoidal dragon tail undulation across all 9 segments!
        dragon.tailSegments.forEach((seg, i) => {
            seg.rotation.y = Math.sin(t * 4.4 - i * 0.52) * (0.12 + i * 0.014);
            seg.rotation.x = Math.cos(t * 3.1 - i * 0.45) * 0.07 - 0.03;
        });

        // Update 3D violet mana trail behind dragon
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

    // Start with an opening showcase wing-spread right when visitor lands!
    showcaseTimer = 2.2;
    animate();
}
