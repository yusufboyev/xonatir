// Xon Atir — bosh sahifadagi 3D atir ko'rgazmasi.
// Bitta flakon modeli bor; strelka bosilganda uning rangi va yorlig'i almashadi.
// Sichqoncha/barmoq bilan tutib aylantirish mumkin (pointer drag), bo'sh turganda sekin o'zi aylanadi.
import * as THREE from 'three';
import { RoomEnvironment } from './vendor/RoomEnvironment.js';

const host = document.getElementById('hero3d');
if (host) init();

function init() {
  const dataEl = document.getElementById('heroPicksData');
  let picks = [];
  try { picks = JSON.parse(dataEl.textContent); } catch (e) { return; }
  if (!picks.length) return;

  const HUES = {
    women: { liquid: 0xd7121c, ring: 0xd7121c },
    men: { liquid: 0x3d6bd6, ring: 0x3d6bd6 },
    unisex: { liquid: 0xcaa45c, ring: 0xcaa45c },
  };
  function colorPairFor(p) {
    if (p.color) { const c = parseInt(p.color.slice(1), 16); return { liquid: c, ring: c }; }
    return HUES[p.hue] || HUES.unisex;
  }
  const calm = matchMedia('(prefers-reduced-motion:reduce)').matches;
  const ordersOpen = host.dataset.ordersOpen === '1';

  // DOM: yon paneldagi matnni ham shu modul yangilaydi (3D bo'lmasa ham ishlasin)
  const badgeEl = document.getElementById('heroPickBadge');
  const nameEl = document.getElementById('heroPickName');
  const priceEl = document.getElementById('heroPickPrice');
  const btnEl = document.getElementById('heroPickBtn');
  const fallbackImg = document.getElementById('heroFallback');

  function renderInfo(p) {
    if (badgeEl) badgeEl.hidden = !p.featured;
    if (nameEl) nameEl.textContent = p.title;
    if (priceEl) priceEl.innerHTML = p.price + (p.ml > 0 ? ' <span>/ ' + p.sizeLabel + '</span>' : '');
    if (btnEl && ordersOpen) { btnEl.href = p.href; }
    if (fallbackImg) { fallbackImg.src = p.img; fallbackImg.alt = p.title; }
  }

  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
  } catch (e) { return; } // WebGL yo'q — oddiy rasm va matn almashinuvi yetarli

  renderer.setPixelRatio(Math.min(devicePixelRatio, innerWidth < 700 ? 1.5 : 2));
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 0.86; renderer.setClearColor(0x0b1c38, 0); renderer.setClearAlpha(0);
  renderer.domElement.style.cssText = 'width:100%;height:100%;display:block;touch-action:pan-y;cursor:grab';
  host.appendChild(renderer.domElement);
  if (fallbackImg) fallbackImg.hidden = true;

  const scene = new THREE.Scene();
  scene.environment = new THREE.PMREMGenerator(renderer).fromScene(new RoomEnvironment(), 0.04).texture;
  const camera = new THREE.PerspectiveCamera(32, 1, 0.1, 100);
  camera.position.set(0, 0.3, 11);
  const group = new THREE.Group();
  scene.add(group);

  const rr = (w, h, r) => {
    const s = new THREE.Shape(), x = -w / 2, y = -h / 2;
    s.moveTo(x + r, y); s.lineTo(x + w - r, y); s.quadraticCurveTo(x + w, y, x + w, y + r);
    s.lineTo(x + w, y + h - r); s.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
    s.lineTo(x + r, y + h); s.quadraticCurveTo(x, y + h, x, y + h - r);
    s.lineTo(x, y + r); s.quadraticCurveTo(x, y, x + r, y);
    return s;
  };
  const ext = (w, h, r, d, b) => {
    const g = new THREE.ExtrudeGeometry(rr(w, h, r), { depth: d, bevelEnabled: true, bevelThickness: b, bevelSize: b, bevelSegments: 6, curveSegments: 24 });
    g.translate(0, 0, -d / 2);
    return g;
  };

  const glass = new THREE.MeshPhysicalMaterial({
    color: 0xffffff, roughness: 0.055, metalness: 0, transmission: 0.82, thickness: 0.45, ior: 1.45,
    envMapIntensity: 0.25, clearcoat: 0.35, clearcoatRoughness: 0.18, attenuationColor: new THREE.Color(0xffffff), attenuationDistance: 8, depthWrite: false
  });
  const body = new THREE.Mesh(ext(2.6, 3.2, 0.45, 1.3, 0.14), glass);
  body.renderOrder = 1;
  const liquidMat = new THREE.MeshPhysicalMaterial({
    color: HUES.unisex.liquid,
    roughness: 0.12,
    metalness: 0,
    clearcoat: 0,
    clearcoatRoughness: 1,
    emissive: 0x000000,
    emissiveIntensity: 0,
    transmission: 0,
    transparent: false,
    opacity: 1,
    thickness: 0,
    ior: 1.33,
    envMapIntensity: 0,
    attenuationColor: new THREE.Color(HUES.unisex.liquid),
    attenuationDistance: 100,
    side: THREE.DoubleSide,
  });
  const liquid = new THREE.Mesh(liquidGeometry(0, 0, 0), liquidMat);
  liquid.scale.set(1, 1, 1);
  liquid.position.y = 0;
  liquid.renderOrder = 2;
  group.add(body, liquid);

  const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.42, 0.5, 0.45, 48),
    new THREE.MeshStandardMaterial({ color: 0xcfd6e2, metalness: 1, roughness: 0.2 }));
  neck.position.y = 1.95;
  // Qopqoq katalog ko'rinishi + atir ichidagi suyuqlik rangiga moslanadi.
  const capGroup = new THREE.Group();
  const capOuterMat = new THREE.MeshPhysicalMaterial({ color: HUES.unisex.liquid, roughness: 0.22, metalness: 0.18, clearcoat: 0.75, clearcoatRoughness: 0.12, envMapIntensity: 0.75 });
  const capTopMat = new THREE.MeshPhysicalMaterial({ color: HUES.unisex.liquid, roughness: 0.24, metalness: 0.12, clearcoat: 0.65, clearcoatRoughness: 0.14, envMapIntensity: 0.65 });
  const capBottomMat = new THREE.MeshPhysicalMaterial({ color: HUES.unisex.liquid, roughness: 0.24, metalness: 0.12, clearcoat: 0.65, clearcoatRoughness: 0.14, envMapIntensity: 0.65 });
  const capOuter = new THREE.Mesh(
    new THREE.BoxGeometry(1.48, 0.60, 1.10, 2, 2, 2),
    capOuterMat,
  );
  capOuter.position.y = 2.67;
  const capTop = new THREE.Mesh(
    new THREE.BoxGeometry(1.56, 0.04, 1.18, 2, 1, 2),
    capTopMat,
  );
  capTop.position.y = 3.075;
  const capBottom = new THREE.Mesh(
    new THREE.BoxGeometry(1.58, 0.05, 1.20, 2, 1, 2),
    capBottomMat,
  );
  capBottom.position.y = 2.26;
  capGroup.add(capOuter, capTop, capBottom);
  const ringMat = new THREE.MeshStandardMaterial({ color: HUES.unisex.ring, roughness: 0.3, metalness: 0.4 });
  const ring = new THREE.Mesh(new THREE.TorusGeometry(0.63, 0.025, 16, 64), ringMat);
  ring.rotation.x = Math.PI / 2; ring.position.y = 2.22;
  group.add(neck, capGroup, ring);

  // Yorliq: atirning HAQIQIY rasmi bo'lsa shuni, bo'lmasa chizilgan matnni ko'rsatadi
  const cv = document.createElement('canvas'); cv.width = 512; cv.height = 320;
  const ctx2d = cv.getContext('2d');
  const textTex = new THREE.CanvasTexture(cv); textTex.colorSpace = THREE.SRGBColorSpace; textTex.anisotropy = 8;
  function drawLabel(p) {
    const c = ctx2d; c.clearRect(0, 0, 512, 320);
    // Tanlangan rang qanaqa bo'lishidan qat'i nazar, nom har doim o'qilsin uchun
    // yorliq ostiga to'q fon qo'yiladi (shaffof shisha/suyuqlik rangidan mustaqil)
    c.fillStyle = 'rgba(2,12,36,.74)'; c.fillRect(14, 14, 484, 292);
    c.strokeStyle = 'rgba(255,255,255,.55)'; c.lineWidth = 3; c.strokeRect(14, 14, 484, 292);
    c.fillStyle = '#fff'; c.textAlign = 'center';
    c.font = '600 30px Georgia, serif';
    const brand = (p.brand || 'XON ATIR').toUpperCase();
    c.fillText(brand.length > 18 ? brand.slice(0, 18) : brand, 256, 130);
    c.font = '46px Georgia, serif';
    const nm = p.name.length > 16 ? p.name.slice(0, 15) + '…' : p.name;
    c.fillText(nm, 256, 190);
    c.font = '22px "Segoe UI", Arial, sans-serif';
    c.fillText('P A R F U M', 256, 232);
    textTex.needsUpdate = true;
  }
  const textMat = new THREE.MeshBasicMaterial({ map: textTex, transparent: true, toneMapped: false });
  const photoMat = new THREE.MeshBasicMaterial({ map: null, transparent: true, toneMapped: false, opacity: 0 });
  const labelGeo = new THREE.PlaneGeometry(1.8, 1.125);
  const front = new THREE.Mesh(labelGeo, textMat); front.position.set(0, -0.25, 0.815);
  const back = front.clone(); back.position.z = -0.815; back.rotation.y = Math.PI;
  const photoFront = new THREE.Mesh(labelGeo, photoMat); photoFront.position.set(0, -0.25, 0.82);
  const photoBack = photoFront.clone(); photoBack.position.z = -0.82; photoBack.rotation.y = Math.PI;
  group.add(front, back, photoFront, photoBack);

  const loader = new THREE.TextureLoader();
  const photoCache = {};
  let loadToken = 0;
  function showLabel(p) {
    const myToken = ++loadToken;
    if (!p.hasPhoto) {
      photoMat.opacity = 0; textMat.opacity = 1; drawLabel(p);
      return;
    }
    textMat.opacity = 0;
    if (photoCache[p.img]) { photoMat.map = photoCache[p.img]; photoMat.opacity = 1; photoMat.needsUpdate = true; return; }
    loader.load(p.img, (tex) => {
      if (myToken !== loadToken) return; // shu orada boshqa atirga o'tib ketilgan
      tex.colorSpace = THREE.SRGBColorSpace; tex.anisotropy = 8;
      photoCache[p.img] = tex; photoMat.map = tex; photoMat.opacity = 1; photoMat.needsUpdate = true;
    }, undefined, () => { if (myToken === loadToken) { photoMat.opacity = 0; textMat.opacity = 1; drawLabel(p); } });
  }

  const dust = (() => {
    const n = 140, p = new Float32Array(n * 3);
    for (let i = 0; i < n; i++) {
      const r = 3 + Math.random() * 4, a = Math.random() * 6.283, b = Math.acos(2 * Math.random() - 1);
      p[i * 3] = r * Math.sin(b) * Math.cos(a); p[i * 3 + 1] = r * Math.cos(b) * 0.9; p[i * 3 + 2] = r * Math.sin(b) * Math.sin(a) - 1;
    }
    const g = new THREE.BufferGeometry(); g.setAttribute('position', new THREE.BufferAttribute(p, 3));
    return new THREE.Points(g, new THREE.PointsMaterial({ size: 0.05, color: 0xffffff, transparent: true, opacity: 0.7, depthWrite: false, blending: THREE.AdditiveBlending }));
  })();
  scene.add(dust);

  const key = new THREE.DirectionalLight(0xffffff, 2.2); key.position.set(4, 6, 6);
  const rim = new THREE.PointLight(0xff2020, 24, 25); rim.position.set(-5, 1, -3);
  const fill = new THREE.PointLight(0x4f7cff, 14, 25); fill.position.set(5, -2, 3);
  scene.add(key, rim, fill);

  // ===== Ranglarni yumshoq almashtirish =====
  let curHue = { ...HUES.unisex }, nextHue = null, blend = 1;
  function applyAccent(color) {
    const c = new THREE.Color(color);
    capOuterMat.color.copy(c);
    capTopMat.color.copy(c);
    capBottomMat.color.copy(c);
    document.documentElement.style.setProperty('--xn-current', '#' + c.getHexString());
  }
  function setHue(pair) {
    if (pair.liquid === curHue.liquid) { applyAccent(pair.liquid); return; }
    nextHue = pair; blend = 0;
  }
  function tickHue(dt) {
    if (!nextHue) return;
    blend = Math.min(1, blend + dt * 2.2);
    const capColor = new THREE.Color().lerpColors(new THREE.Color(curHue.liquid), new THREE.Color(nextHue.liquid), blend);
    liquidMat.color.lerpColors(new THREE.Color(curHue.liquid), new THREE.Color(nextHue.liquid), blend);
    ringMat.color.lerpColors(new THREE.Color(curHue.ring), new THREE.Color(nextHue.ring), blend);
    applyAccent(capColor);
    if (blend >= 1) { curHue = { ...nextHue }; nextHue = null; }
  }

  // ===== Strelka va matnni bitta joydan yangilash =====
  let idx = 0;
  function show(i) {
    idx = (i + picks.length) % picks.length;
    const p = picks[idx];
    showLabel(p); setHue(colorPairFor(p)); renderInfo(p);
  }
  show(0);

  // ===== Tutib aylantirish (pointer drag) + bo'sh turganda sekin aylanish =====
  let dragging = false, lastX = 0, lastY = 0, velY = 0, idleSpin = calm ? 0 : 0.28, resumeAt = 0;
  const slosh = { offset: 0, velocity: 0, phase: 0, tilt: 0, tiltVelocity: 0 };
  const el = renderer.domElement;
  el.addEventListener('pointerdown', (e) => {
    dragging = true; lastX = e.clientX; lastY = e.clientY; velY = 0; el.style.cursor = 'grabbing'; el.setPointerCapture(e.pointerId);
  });
  el.addEventListener('pointermove', (e) => {
    if (!dragging) return;
    const dx = e.clientX - lastX;
    const dy = e.clientY - lastY;
    lastX = e.clientX; lastY = e.clientY;
    const dRot = dx * 0.012;
    group.rotation.y += dRot; velY = dRot;
    // Haqiqiy suyuqlik: siljish qarama-qarshi tomonga haydab, keyin urg'u bilan joyiga qaytadi.
    slosh.velocity = Math.max(-2.4, Math.min(2.4, slosh.velocity + dx * 0.005 + dy * 0.006));
    slosh.tiltVelocity = Math.max(-1.8, Math.min(1.8, slosh.tiltVelocity + dy * 0.0028 - dx * 0.0012));
  });
  function endDrag() { if (!dragging) return; dragging = false; el.style.cursor = 'grab'; resumeAt = performance.now() + 1200; }
  el.addEventListener('pointerup', endDrag);
  el.addEventListener('pointercancel', endDrag);
  el.addEventListener('pointerleave', () => { if (dragging) endDrag(); });

  let visible = true;
  new IntersectionObserver((es) => { visible = es[0].isIntersecting; }).observe(host);
  const resize = () => {
    const w = host.clientWidth, h = host.clientHeight; if (!w || !h) return;
    renderer.setSize(w, h, false); camera.aspect = w / h; camera.position.z = w / h < 0.9 ? 12.5 : 11; camera.updateProjectionMatrix();
  };
  new ResizeObserver(resize).observe(host); resize();

  // ===== Strelka tugmalari =====
  const wrap = host.closest('.hero3d-wrap') || document;
  const prevBtn = wrap.querySelector('.hero-arrow-prev');
  const nextBtn = wrap.querySelector('.hero-arrow-next');
  if (prevBtn) prevBtn.onclick = () => { show(idx - 1); group.rotation.y = 0; };
  if (nextBtn) nextBtn.onclick = () => { show(idx + 1); group.rotation.y = 0; };

  const clock = new THREE.Clock();
  (function loop() {
    requestAnimationFrame(loop);
    if (!visible || document.hidden) return;
    const dt = Math.min(0.05, clock.getDelta());
    tickHue(dt);
    if (dragging) {
      // qo'l bilan aylantirilyapti — faqat yumshoq "nafas" harakati
      group.position.y = 0;
    } else {
      if (Math.abs(velY) > 0.0005) { group.rotation.y += velY; velY *= 0.94; } // qo'ldan chiqqach sekin to'xtaydi
      else if (performance.now() > resumeAt) { group.rotation.y += idleSpin * dt; }
      group.position.y = calm ? 0 : Math.sin(clock.getElapsedTime() * 0.9) * 0.1;
    }

    // Suyuqlikning yuzasi va qatlami shisha bilan birga, lekin joyidan sekinroq harakatlanadi.
    slosh.velocity += -slosh.offset * 17 * dt;
    slosh.velocity *= Math.exp(-3.6 * dt);
    slosh.offset = Math.max(-0.34, Math.min(0.34, slosh.offset + slosh.velocity * dt));
    slosh.tiltVelocity += -slosh.tilt * 19 * dt;
    slosh.tiltVelocity *= Math.exp(-4.2 * dt);
    slosh.tilt = Math.max(-0.32, Math.min(0.32, slosh.tilt + slosh.tiltVelocity * dt));
    slosh.phase += dt * (5 + Math.min(8, Math.abs(slosh.velocity) * 3));
    const bottleTilt = group.rotation.z || 0;
    const liquidTilt = calm ? 0 : Math.max(-0.22, Math.min(0.22, -bottleTilt * 0.45 + slosh.tilt));
    liquid.rotation.z = liquidTilt;
    liquid.rotation.x = calm ? 0 : Math.sin(slosh.phase) * Math.min(0.05, Math.abs(slosh.velocity) * 0.014);
    liquid.position.x = calm ? 0 : Math.max(-0.18, Math.min(0.18, -slosh.offset * 0.18));
    liquid.position.y = (calm ? 0 : Math.sin(slosh.phase * 0.72) * Math.min(0.024, Math.abs(slosh.velocity) * 0.009));
    const slope = Math.max(-0.46, Math.min(0.46, -Math.tan(bottleTilt) + slosh.offset * 0.2));
    const amplitude = Math.min(0.22, Math.abs(slosh.offset) * 0.72 + Math.abs(slosh.velocity) * 0.018);
    if (!calm) {
      liquid.geometry.dispose();
      liquid.geometry = liquidGeometry(slope, amplitude, slosh.phase);
    }
    liquidMat.emissive.set(0x000000);
    liquidMat.emissiveIntensity = 0;

    renderer.render(scene, camera);
    host.classList.add('ready');
  })();
}

function liquidGeometry(slope, amplitude, phase) {
  const shape = new THREE.Shape();
  const left = -1.02, right = 1.02, bottom = -1.48, radius = 0.18;
  const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
  const surface = (x) => clamp(0.22 + slope * x + Math.sin(x * 2.8 + phase) * amplitude * (1 - Math.abs(x) / 1.12), -0.68, 0.58);
  shape.moveTo(left + radius, bottom);
  shape.lineTo(right - radius, bottom);
  shape.quadraticCurveTo(right, bottom, right, bottom + radius);
  shape.lineTo(right, surface(right));
  const segments = 28;
  for (let i = 1; i <= segments; i++) {
    const x = right - ((right - left) * i) / segments;
    shape.lineTo(x, surface(x));
  }
  shape.lineTo(left, bottom + radius);
  shape.quadraticCurveTo(left, bottom, left + radius, bottom);
  shape.closePath();
  const geometry = new THREE.ExtrudeGeometry(shape, { depth: 0.88, bevelEnabled: false, curveSegments: 10 });
  geometry.translate(0, 0, -0.44);
  geometry.computeVertexNormals();
  return geometry;
}
