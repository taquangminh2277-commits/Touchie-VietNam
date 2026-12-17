/**
 * Touchie Vietnam — Holiday Edition 2026 Interactive Engine
 * Version: 1.7.0
 * Features:
 *  - Procedural lush SVG pine garland & warm golden bokeh fairy lights (<2KB)
 *  - Lightweight GPU snow/golden dust canvas (capped 24 desktop / 10 mobile)
 *  - Shipping cutoff live countdown (WP Customizer configurable)
 *  - Seamless Default "Đêm Giáng Sinh" <-> "Ban Ngày" switcher
 *  - Cart Drawer ribbon & greeting card wish quick-fill into #cust-note (zero backend impact)
 */
(function (window, document) {
  'use strict';

  const cfg = (typeof touchieData !== 'undefined' && touchieData.seasonal) ? touchieData.seasonal : {
    enabled: true,
    defaultNight: true,
    snowEnabled: true,
    cutoffDate: '2026-12-20T23:59:59+07:00'
  };

  if (!document.body.classList.contains('touchie-xmas')) return;

  /* -------------------------------------------------------------------------
     1. PROCEDURAL LUSH PINE GARLAND + WARM GOLDEN BOKEH FAIRY LIGHTS
     ------------------------------------------------------------------------- */
  function buildPineGarland() {
    const needleLayer = document.getElementById('touchie-pine-needles');
    const bokehLayer = document.getElementById('touchie-pine-bokeh');
    if (!needleLayer || !bokehLayer) return;

    const ns = 'http://www.w3.org/2000/svg';
    const mk = function (tag, attrs) {
      const el = document.createElementNS(ns, tag);
      for (const k in attrs) {
        if (Object.prototype.hasOwnProperty.call(attrs, k)) {
          el.setAttribute(k, attrs[k]);
        }
      }
      return el;
    };

    let seed = 20261224;
    const rand = function () {
      seed = (seed * 1664525 + 1013904223) % 4294967296;
      return seed / 4294967296;
    };

    const greens = ['#0F261A', '#193D2A', '#245339', '#356E4B', '#4B8253'];
    const boughs = [
      { x0: -10, y0: 4, x1: 210, y1: 62, n: 46, len: 34 },
      { x0: 40, y0: -4, x1: 315, y1: 42, n: 44, len: 30 },
      { x0: -20, y0: 24, x1: 115, y1: 110, n: 32, len: 29 },
      { x0: 185, y0: -6, x1: 445, y1: 36, n: 38, len: 26 },
      { x0: 360, y0: -8, x1: 580, y1: 24, n: 30, len: 22 },
      { x0: 520, y0: -10, x1: 705, y1: 18, n: 28, len: 20 },
      { x0: 1450, y0: 4, x1: 1230, y1: 62, n: 46, len: 34 },
      { x0: 1400, y0: -4, x1: 1125, y1: 42, n: 44, len: 30 },
      { x0: 1460, y0: 24, x1: 1325, y1: 110, n: 32, len: 29 },
      { x0: 1255, y0: -6, x1: 995, y1: 36, n: 38, len: 26 },
      { x0: 1080, y0: -8, x1: 860, y1: 24, n: 30, len: 22 },
      { x0: 920, y0: -10, x1: 735, y1: 18, n: 28, len: 20 }
    ];

    boughs.forEach(function (b) {
      const dx = b.x1 - b.x0;
      const dy = b.y1 - b.y0;
      const baseAngle = Math.atan2(dy, dx);
      needleLayer.appendChild(mk('line', {
        x1: b.x0, y1: b.y0, x2: b.x1, y2: b.y1,
        stroke: '#2C2118', 'stroke-width': 2.6, 'stroke-linecap': 'round', opacity: 0.75
      }));

      for (let i = 0; i < b.n; i++) {
        const t = i / (b.n - 1);
        const cx = b.x0 + dx * t + (rand() - 0.5) * 4;
        const cy = b.y0 + dy * t + (rand() - 0.5) * 3;
        const taper = 1 - t * 0.42;
        [-1, 1].forEach(function (side) {
          const spread = side * (0.48 + rand() * 0.58);
          const len = b.len * taper * (0.72 + rand() * 0.48);
          const a = baseAngle + spread;
          const color = greens[Math.min(greens.length - 1, Math.floor(rand() * greens.length))];
          needleLayer.appendChild(mk('line', {
            x1: cx.toFixed(1),
            y1: cy.toFixed(1),
            x2: (cx + Math.cos(a) * len).toFixed(1),
            y2: (cy + Math.sin(a) * len).toFixed(1),
            stroke: color,
            'stroke-width': (1.45 + rand() * 1.15).toFixed(2),
            'stroke-linecap': 'round'
          }));
        });
      }
    });

    const berries = [
      [78, 36], [198, 42], [326, 28], [488, 18], [625, 14],
      [1362, 36], [1242, 42], [1114, 28], [952, 18], [815, 14]
    ];
    berries.forEach(function (pt) {
      needleLayer.appendChild(mk('circle', { cx: pt[0], cy: pt[1], r: 3.1, fill: '#B52420' }));
      needleLayer.appendChild(mk('circle', { cx: pt[0] + 4.2, cy: pt[1] + 2.2, r: 2.8, fill: '#D43A35' }));
      needleLayer.appendChild(mk('circle', { cx: pt[0] + 1.2, cy: pt[1] + 4.8, r: 2.6, fill: '#961C19' }));
    });

    const lights = [
      [38, 48, 10], [92, 26, 12], [156, 52, 11], [218, 28, 9], [286, 44, 12],
      [352, 22, 10], [428, 30, 11], [548, 16, 9], [648, 14, 10], [48, 86, 9],
      [1402, 48, 10], [1348, 26, 12], [1284, 52, 11], [1222, 28, 9], [1154, 44, 12],
      [1088, 22, 10], [1012, 30, 11], [892, 16, 9], [792, 14, 10], [1392, 86, 9]
    ];
    lights.forEach(function (pt, idx) {
      const cls = idx % 3 === 0 ? 'touchie-bokeh-dot' : (idx % 3 === 1 ? 'touchie-bokeh-dot b2' : 'touchie-bokeh-dot b3');
      bokehLayer.appendChild(mk('circle', { cx: pt[0], cy: pt[1], r: pt[2], fill: 'url(#touchieBokehGold)', class: cls }));
      bokehLayer.appendChild(mk('circle', { cx: pt[0], cy: pt[1], r: (pt[2] * 0.24).toFixed(1), fill: '#FFFDF2', opacity: 0.95 }));
    });
  }

  /* -------------------------------------------------------------------------
     2. LIGHTWEIGHT GPU SNOW / GOLDEN DUST CANVAS (RESPECTS REDUCED MOTION)
     ------------------------------------------------------------------------- */
  let snowActive = !!cfg.snowEnabled;
  let rafId = null;

  function syncSnowButtons() {
    document.body.classList.toggle('touchie-snow-off', !snowActive);
    document.querySelectorAll('.touchie-snow-label').forEach(function (el) {
      el.textContent = snowActive ? 'Tắt tuyết' : 'Bật tuyết';
    });
  }

  function initSnowCanvas() {
    const canvas = document.getElementById('touchie-snow-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    try {
      const savedSnow = localStorage.getItem('touchie_xmas_snow');
      if (savedSnow === '0') snowActive = false;
      else if (savedSnow === '1') snowActive = true;
    } catch (e) {}
    syncSnowButtons();

    let flakes = [];
    function resize() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    }
    function rebuild() {
      const count = window.innerWidth < 768 ? 10 : 24;
      flakes = [];
      for (let i = 0; i < count; i++) {
        flakes.push({
          x: ((i * 137.5) % 100) / 100 * (canvas.width || 1440),
          y: ((i * 73.1) % 100) / 100 * (canvas.height || 900),
          r: 1.3 + (i % 3) * 0.85,
          vy: 0.34 + (i % 5) * 0.13,
          vx: ((i % 3) - 1) * 0.2,
          phase: i * 0.7,
          gold: i % 3 === 0
        });
      }
    }

    function draw() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      if (snowActive) {
        const isDark = document.body.classList.contains('candlelight-mode');
        for (let i = 0; i < flakes.length; i++) {
          const f = flakes[i];
          f.y += f.vy;
          f.x += f.vx + Math.sin(f.phase += 0.011) * 0.24;
          if (f.y > canvas.height + 8) {
            f.y = -8;
            f.x = Math.random() * canvas.width;
          }
          if (f.x > canvas.width + 8) f.x = -8;
          if (f.x < -8) f.x = canvas.width + 8;
          ctx.beginPath();
          ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
          ctx.fillStyle = isDark
            ? (f.gold ? 'rgba(245, 208, 128, 0.58)' : 'rgba(255, 255, 255, 0.45)')
            : (f.gold ? 'rgba(200, 162, 88, 0.48)' : 'rgba(182, 170, 154, 0.35)');
          ctx.fill();
        }
      }
      rafId = window.requestAnimationFrame(draw);
    }

    resize();
    rebuild();
    window.addEventListener('resize', function () {
      resize();
      rebuild();
    });
    document.addEventListener('visibilitychange', function () {
      if (document.hidden && rafId) {
        window.cancelAnimationFrame(rafId);
        rafId = null;
      } else if (!document.hidden && !rafId) {
        draw();
      }
    });

    const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduceMotion) draw();
  }

  function toggleSnow() {
    snowActive = !snowActive;
    syncSnowButtons();
    try {
      localStorage.setItem('touchie_xmas_snow', snowActive ? '1' : '0');
    } catch (e) {}
  }

  /* -------------------------------------------------------------------------
     3. LIVE SHIPPING CUTOFF COUNTDOWN
     ------------------------------------------------------------------------- */
  function initCountdown() {
    const targetEl = document.getElementById('touchie-xmas-countdown');
    if (!targetEl) return;
    const cutoffTs = new Date(cfg.cutoffDate || '2026-12-20T23:59:59+07:00').getTime();
    if (isNaN(cutoffTs)) return;

    function tick() {
      const diff = cutoffTs - Date.now();
      if (diff <= 0) {
        targetEl.textContent = 'Hỏa tốc nội thành HN đến 24/12';
        return;
      }
      const d = Math.floor(diff / 86400000);
      const h = Math.floor((diff % 86400000) / 3600000);
      const m = Math.floor((diff % 3600000) / 60000);
      targetEl.textContent = d > 0
        ? (d + ' ngày ' + String(h).padStart(2, '0') + 'g ' + String(m).padStart(2, '0') + 'p')
        : (String(h).padStart(2, '0') + 'g ' + String(m).padStart(2, '0') + 'p');
    }
    tick();
    window.setInterval(tick, 30000);
  }

  /* -------------------------------------------------------------------------
     4. CART DRAWER QUICK-SELECT RIBBON & HOLIDAY GREETING CARD PRESETS
     ------------------------------------------------------------------------- */
  let chosenRibbon = '';
  let chosenWish = '';

  function syncGiftNoteField() {
    const noteEl = document.getElementById('cust-note');
    if (!noteEl) return;
    const parts = [];
    if (chosenRibbon) parts.push('[Ruy băng: ' + chosenRibbon + ']');
    if (chosenWish) parts.push('Thiệp: ' + chosenWish);
    noteEl.value = parts.join(' ');
  }

  function initGiftNotePresets() {
    document.querySelectorAll('[data-xmas-ribbon]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const val = btn.getAttribute('data-xmas-ribbon');
        const wasSelected = btn.classList.contains('is-selected');
        document.querySelectorAll('[data-xmas-ribbon]').forEach(function (b) { b.classList.remove('is-selected'); });
        if (!wasSelected) {
          btn.classList.add('is-selected');
          chosenRibbon = val;
        } else {
          chosenRibbon = '';
        }
        syncGiftNoteField();
      });
    });

    document.querySelectorAll('[data-xmas-wish]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const val = btn.getAttribute('data-xmas-wish');
        const wasSelected = btn.classList.contains('is-selected');
        document.querySelectorAll('[data-xmas-wish]').forEach(function (b) { b.classList.remove('is-selected'); });
        if (!wasSelected) {
          btn.classList.add('is-selected');
          chosenWish = val;
        } else {
          chosenWish = '';
        }
        syncGiftNoteField();
      });
    });
  }

  /* -------------------------------------------------------------------------
     5. BOOTSTRAP ON DOM READY
     ------------------------------------------------------------------------- */
  document.addEventListener('DOMContentLoaded', function () {
    buildPineGarland();
    initSnowCanvas();
    initCountdown();
    initGiftNotePresets();

    if (window.TouchieApp) {
      window.TouchieApp.toggleChristmasSnow = toggleSnow;
    }
    window.toggleChristmasSnow = toggleSnow;
  });
})(window, document);
