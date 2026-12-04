import * as THREE from 'three';
import { RoomEnvironment } from './vendor/RoomEnvironment.js';

const PALETTES = {
  ayol: { liquid: 0xc85d74, ring: 0xd4ba7e },
  erkak: { liquid: 0x416f86, ring: 0xd4ba7e },
  unisex: { liquid: 0x9a7b45, ring: 0xd4ba7e },
};

export function perfumePalette(category) {
  const value = String(category || '').toLowerCase();
  if (value.includes('ayol') || value.includes('women')) return PALETTES.ayol;
  if (value.includes('erkak') || value.includes('men')) return PALETTES.erkak;
  return PALETTES.unisex;
}

function perfumeLiquid(name, category) {
  const value = String(name || '').toLowerCase();
  const named = {
    'lost cherry': 0xc92f50,
    'sauvage': 0x668ba8,
    'aventus': 0x6c8f78,
    'black afgano': 0x3b322f,
    'megamare': 0x5aa4a1,
    'kirke': 0xd8a1b0,
    'libre': 0xe3be86,
    'bleu': 0x557ca4,
    'cherry': 0xc92f50,
    'red tabacco': 0x9a493a,
    'morihuana': 0x7d9b64,
  };
  for (const [key, color] of Object.entries(named)) {
    if (value.includes(key)) return color;
  }
  return perfumePalette(category).liquid;
}

function clamp(value, min, max) {
  return Math.max(min, Math.min(max, value));
}

function stringSeed(value) {
  let hash = 2166136261;
  for (let i = 0; i < String(value).length; i++) {
    hash ^= String(value).charCodeAt(i);
    hash = Math.imul(hash, 16777619);
  }
  return Math.abs(hash >>> 0);
}

function bottleShape(style) {
  const shape = new THREE.Shape();
  const variant = style.variant;
  const width = variant === 0 ? 1.34 : variant === 1 ? 1.18 : 1.28;
  const shoulder = variant === 1 ? .52 : variant === 2 ? .74 : .62;

  shape.moveTo(-width * .82, -1.72);
  shape.quadraticCurveTo(-width, -1.72, -width, -1.42);
  shape.lineTo(-width, -.18);
  shape.quadraticCurveTo(-width, .18, -shoulder, .56);
  shape.lineTo(-.36, .96);
  shape.lineTo(-.36, 1.28);
  shape.lineTo(.36, 1.28);
  shape.lineTo(.36, .96);
  shape.lineTo(shoulder, .56);
  shape.quadraticCurveTo(width, .18, width, -.18);
  shape.lineTo(width, -1.42);
  shape.quadraticCurveTo(width, -1.72, width * .82, -1.72);
  shape.closePath();
  return shape;
}

function liquidGeometry(slope, amplitude, phase) {
  const shape = new THREE.Shape();
  const left = -1.04;
  const right = 1.04;
  const bottom = -1.42;
  const radius = 0.2;
  const surface = (x) => clamp(
    -0.12 + slope * x + Math.sin(x * 2.8 + phase) * amplitude * (1 - Math.abs(x) / 1.12),
    -0.68,
    0.48,
  );

  shape.moveTo(left + radius, bottom);
  shape.lineTo(right - radius, bottom);
  shape.quadraticCurveTo(right, bottom, right, bottom + radius);
  shape.lineTo(right, surface(right));
  const segments = 28;
  for (let index = 1; index <= segments; index++) {
    const x = right - ((right - left) * index) / segments;
    shape.lineTo(x, surface(x));
  }
  shape.lineTo(left, bottom + radius);
  shape.quadraticCurveTo(left, bottom, left + radius, bottom);
  shape.closePath();

  const geometry = new THREE.ExtrudeGeometry(shape, {
    depth: 0.88,
    bevelEnabled: false,
    curveSegments: 10,
  });
  geometry.translate(0, 0, -0.44);
  geometry.computeVertexNormals();
  return geometry;
}

export function createPerfumeDisplay(host, { category = 'Unisex', title = 'XON ATIR', styleKey = '', liquidHex = '' } = {}) {
  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({
      antialias: true,
      alpha: true,
      powerPreference: 'high-performance',
    });
  } catch {
    return null;
  }

  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const palette = perfumePalette(category);
  renderer.setPixelRatio(Math.min(devicePixelRatio, innerWidth < 700 ? 1.5 : 2));
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.08;
  renderer.domElement.style.cssText = 'width:100%;height:100%;display:block;touch-action:none;cursor:grab';
  host.appendChild(renderer.domElement);

  const fallback = host.querySelector('.fallback');
  const styleSeed = stringSeed(styleKey || `${category}-${title}`);
  const scene = new THREE.Scene();
  const pmrem = new THREE.PMREMGenerator(renderer);
  scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
  pmrem.dispose();

  const camera = new THREE.PerspectiveCamera(32, 1, 0.1, 100);
  camera.position.set(0, 0.18, 10.45);
  const bottle = new THREE.Group();
  scene.add(bottle);

  const glass = new THREE.MeshPhysicalMaterial({
    color: 0xf4fbff,
    roughness: 0.012,
    transmission: 0.88,
    thickness: 0.55,
    ior: 1.46,
    envMapIntensity: 2.15,
    clearcoat: 1,
    clearcoatRoughness: 0.012,
    attenuationColor: new THREE.Color(0xa8cadc),
    attenuationDistance: 1.8,
    depthWrite: false,
  });
  const bottleStyle = {
    variant: styleSeed % 3,
    capVariant: (styleSeed >>> 4) % 3,
  };
  bottle.userData.style = bottleStyle;

  bottle.add(new THREE.Mesh(
    new THREE.ExtrudeGeometry(bottleShape(bottleStyle), {
      depth: 1.24,
      bevelEnabled: true,
      bevelThickness: 0.12,
      bevelSize: 0.12,
      bevelSegments: 5,
      curveSegments: 18,
    }).translate(0, 0, -0.62),
    glass,
  ));

  const liquidMaterial = new THREE.MeshPhysicalMaterial({
    color: palette.liquid,
    roughness: 0.045,
    metalness: 0,
    clearcoat: 1,
    clearcoatRoughness: 0.02,
    emissive: palette.liquid,
    emissiveIntensity: 0.05,
    transmission: 0.08,
    transparent: true,
    opacity: 0.98,
    thickness: 0.8,
    ior: 1.33,
    attenuationColor: palette.liquid,
    attenuationDistance: 1.6,
    side: THREE.DoubleSide,
  });
  const liquid = new THREE.Mesh(liquidGeometry(0, 0, 0), liquidMaterial);
  liquid.scale.set(1.08, 1.14, 1.04);
  bottle.add(liquid);

  const neckSides = 48;
  const neck = new THREE.Mesh(
    new THREE.CylinderGeometry(.28, .38, .34, neckSides),
    new THREE.MeshPhysicalMaterial({ color: 0xdac88f, metalness: .88, roughness: .10, clearcoat: 1 }),
  );
  neck.position.y = 1.52;

  const capGroup = new THREE.Group();
  const capOuterMaterial = new THREE.MeshPhysicalMaterial({ color: palette.liquid, roughness: .22, metalness: .18, clearcoat: .75, clearcoatRoughness: .12, envMapIntensity: .75 });
  const capTopMaterial = new THREE.MeshPhysicalMaterial({ color: palette.liquid, roughness: .24, metalness: .12, clearcoat: .65, clearcoatRoughness: .14, envMapIntensity: .65 });
  const capBottomMaterial = new THREE.MeshPhysicalMaterial({ color: palette.liquid, roughness: .24, metalness: .12, clearcoat: .65, clearcoatRoughness: .14, envMapIntensity: .65 });
  const capOuter = new THREE.Mesh(
    new THREE.BoxGeometry(1.48, .72, 1.10, 2, 2, 2),
    capOuterMaterial,
  );
  capOuter.position.y = 2.08;

  const capTop = new THREE.Mesh(
    new THREE.BoxGeometry(1.56, .09, 1.18, 2, 1, 2),
    capTopMaterial,
  );
  capTop.position.y = 2.48;

  const capBottom = new THREE.Mesh(
    new THREE.BoxGeometry(1.58, .10, 1.20, 2, 1, 2),
    capBottomMaterial,
  );
  capBottom.position.y = 1.70;
  capGroup.add(capOuter, capTop, capBottom);

  const ringMaterial = new THREE.MeshPhysicalMaterial({
    color: palette.ring,
    roughness: 0.18,
    metalness: 0.72,
    clearcoat: 1,
  });
  const ring = new THREE.Mesh(new THREE.TorusGeometry(0.38, 0.032, 10, 64), ringMaterial);
  ring.rotation.x = Math.PI / 2;
  ring.position.y = 1.76;
  bottle.add(neck, capGroup, ring);

  const styleParts = { neck, cap: capGroup, ring };

  const labelCanvas = document.createElement('canvas');
  labelCanvas.width = 512;
  labelCanvas.height = 320;
  const context = labelCanvas.getContext('2d');
  const labelTexture = new THREE.CanvasTexture(labelCanvas);
  labelTexture.colorSpace = THREE.SRGBColorSpace;
  labelTexture.anisotropy = 8;

  function setLabel(name, brand = 'XON ATIR') {
    context.clearRect(0, 0, 512, 320);
    context.fillStyle = 'rgba(58, 34, 38, .96)';
    context.fillRect(14, 14, 484, 292);
    context.strokeStyle = '#c8a96a';
    context.lineWidth = 3;
    context.strokeRect(14, 14, 484, 292);
    context.fillStyle = '#f3ead9';
    context.textAlign = 'center';
    context.font = '600 24px Georgia, serif';
    context.fillText('XON ATIR', 256, 82);
    context.fillStyle = '#d8c8a3';
    context.font = '600 22px Georgia, serif';
    context.fillText(String(brand || '').toUpperCase().slice(0, 18), 256, 125);
    context.fillStyle = '#fff7ec';
    context.font = '44px Georgia, serif';
    const label = String(name || '').trim();
    context.fillText(label.length > 17 ? `${label.slice(0, 16)}…` : label, 256, 188);
    context.fillStyle = '#d8c8a3';
    context.font = '18px "Segoe UI", Arial, sans-serif';
    context.fillText('EAU DE PARFUM', 256, 226);
    labelTexture.needsUpdate = true;
  }

  const labelMaterial = new THREE.MeshBasicMaterial({
    map: labelTexture,
    transparent: true,
    toneMapped: false,
  });
  const frontLabel = new THREE.Mesh(new THREE.PlaneGeometry(1.92, 1.08), labelMaterial);
  frontLabel.position.set(0, -0.28, 0.82);
  const backLabel = frontLabel.clone();
  backLabel.position.z = -0.82;
  backLabel.rotation.y = Math.PI;
  bottle.add(frontLabel, backLabel);
  setLabel(title);

  const keyLight = new THREE.DirectionalLight(0xf4f7fb, 2.65);
  keyLight.position.set(4, 6, 6);
  const goldLight = new THREE.PointLight(0xd4ba7e, 48, 24);
  goldLight.position.set(-5, 1, -3);
  const tealLight = new THREE.PointLight(0x497aa2, 32, 22);
  tealLight.position.set(5, -2, 3);
  scene.add(keyLight, goldLight, tealLight);

  const targetLiquid = new THREE.Color(/^#[0-9a-f]{6}$/i.test(liquidHex) ? liquidHex : palette.liquid);
  const targetRing = new THREE.Color(palette.ring);
  const currentLiquid = targetLiquid.clone();
  const currentRing = targetRing.clone();
  function applyCapColor(color) {
    const c = new THREE.Color(color);
    capOuterMaterial.color.copy(c);
    capTopMaterial.color.copy(c);
    capBottomMaterial.color.copy(c);
    document.documentElement.style.setProperty('--xn-current', '#' + c.getHexString());
  }
  applyCapColor(currentLiquid);
  const targetStyle = {
    variant: bottleStyle.variant,
    capVariant: bottleStyle.capVariant,
  };
  const slosh = { offset: 0, velocity: 0, phase: 0 };
  let dragging = false;
  let lastX = 0;
  let lastY = 0;
  let spinVelocity = 0;
  let tiltVelocity = 0;
  let returnToStill = true;
  let lastFluidUpdate = 0;
  let lastFluidSlope = NaN;
  let lastFluidAmplitude = NaN;
  const canvas = renderer.domElement;

  function setPalette(nextCategory, styleKey = title) {
    const next = perfumePalette(nextCategory);
    if (!/^#[0-9a-f]{6}$/i.test(liquidHex)) {
      targetLiquid.set(perfumeLiquid(styleKey, nextCategory));
    }
    targetRing.set(next.ring);
  }

  let styleTransition = 1;
  function setLiquidHex(hex) {
    if (/^#[0-9a-f]{6}$/i.test(hex)) targetLiquid.set(hex);
  }
  function setStyle(styleKey, nextCategory = category) {
    const seed = stringSeed(`${styleKey}-${nextCategory}`);
    targetStyle.variant = seed % 3;
    targetStyle.capVariant = (seed >>> 4) % 3;
    styleTransition = 0;
    setPalette(nextCategory, styleKey);
  }

  function endDrag() {
    if (!dragging) return;
    dragging = false;
    returnToStill = true;
    canvas.style.cursor = 'grab';
  }

  canvas.addEventListener('pointerdown', (event) => {
    dragging = true;
    lastX = event.clientX;
    lastY = event.clientY;
    spinVelocity = 0;
    tiltVelocity = 0;
    canvas.style.cursor = 'grabbing';
    canvas.setPointerCapture(event.pointerId);
  });
  canvas.addEventListener('pointermove', (event) => {
    if (!dragging) return;
    const dx = event.clientX - lastX;
    const dy = event.clientY - lastY;
    lastX = event.clientX;
    lastY = event.clientY;
    const yaw = dx * 0.014;
    const tilt = dy * 0.008;
    bottle.rotation.y += yaw;
    bottle.rotation.z = clamp(bottle.rotation.z + tilt, -0.38, 0.38);
    spinVelocity = yaw;
    tiltVelocity = tilt;
    slosh.velocity = clamp(slosh.velocity + dx * 0.003 + dy * 0.004, -2.2, 2.2);
  });
  canvas.addEventListener('pointerup', endDrag);
  canvas.addEventListener('pointercancel', endDrag);
  canvas.addEventListener('lostpointercapture', endDrag);

  let visible = true;
  if ('IntersectionObserver' in window) {
    new IntersectionObserver((entries) => {
      visible = entries[0].isIntersecting;
    }).observe(host);
  }
  const resize = () => {
    const width = host.clientWidth;
    const height = host.clientHeight;
    if (!width || !height) return;
    renderer.setSize(width, height, false);
    camera.aspect = width / height;
    camera.position.z = width / height < 0.9 ? 11.4 : 10.45;
    camera.updateProjectionMatrix();
  };
  if ('ResizeObserver' in window) new ResizeObserver(resize).observe(host);
  else addEventListener('resize', resize);
  resize();

  const clock = new THREE.Clock();
  function animate() {
    requestAnimationFrame(animate);
    if (!visible || document.hidden) return;
    const dt = Math.min(0.05, clock.getDelta());
    const elapsed = clock.getElapsedTime();

    currentLiquid.lerp(targetLiquid, Math.min(1, dt * 2.1));
    currentRing.lerp(targetRing, Math.min(1, dt * 3));
    styleTransition = Math.min(1, styleTransition + dt * 2.8);
    bottle.userData.style.variant += (targetStyle.variant - bottle.userData.style.variant) * Math.min(1, dt * 2.8);
    bottle.userData.style.capVariant += (targetStyle.capVariant - bottle.userData.style.capVariant) * Math.min(1, dt * 2.8);
    const stylePulse = 1 - Math.sin(styleTransition * Math.PI) * .035;
    bottle.scale.setScalar(stylePulse);
    liquidMaterial.color.copy(currentLiquid);
    liquidMaterial.emissive.copy(currentLiquid).multiplyScalar(0.08);
    applyCapColor(currentLiquid);
    ringMaterial.color.copy(currentRing);

    const currentVariant = bottle.userData.style.variant;
    styleParts.neck.scale.setScalar(currentVariant === 1 ? .88 : currentVariant === 2 ? 1.08 : 1);
    styleParts.cap.scale.setScalar(currentVariant === 1 ? 1.08 : currentVariant === 2 ? .92 : 1);

    if (!dragging) {
      bottle.rotation.z *= Math.exp(-6.5 * dt);
      if (Math.abs(bottle.rotation.z) < 0.002) bottle.rotation.z = 0;
      bottle.position.y = 0;
      spinVelocity = 0;
      tiltVelocity = 0;
    }

    slosh.velocity += -slosh.offset * 16 * dt;
    slosh.velocity *= Math.exp(-3.8 * dt);
    slosh.offset = clamp(slosh.offset + slosh.velocity * dt, -0.34, 0.34);
    slosh.phase += dt * (5 + Math.min(8, Math.abs(slosh.velocity) * 3));
    const slope = clamp(-Math.tan(bottle.rotation.z) + slosh.offset * 0.2, -0.46, 0.46);
    const amplitude = Math.min(0.18, Math.abs(slosh.offset) * 0.58 + Math.abs(slosh.velocity) * 0.014);
    const now = performance.now();
    const surfaceChanged = Math.abs(slope - lastFluidSlope) > 0.004
      || Math.abs(amplitude - lastFluidAmplitude) > 0.004;
    const waveMoving = amplitude > 0.006 && now - lastFluidUpdate > 100;
    if (now - lastFluidUpdate > 40 && (surfaceChanged || waveMoving || lastFluidUpdate === 0)) {
      liquid.geometry.dispose();
      liquid.geometry = liquidGeometry(slope, amplitude, slosh.phase);
      lastFluidUpdate = now;
      lastFluidSlope = slope;
      lastFluidAmplitude = amplitude;
    }

    renderer.render(scene, camera);
    host.classList.add('ready');
    if (fallback) fallback.hidden = true;
  }
  animate();

  return { setLabel, setPalette, setStyle, setLiquidHex };
}
