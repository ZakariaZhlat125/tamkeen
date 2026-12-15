/* =====================================================================
   تمكين — الصفحة الرئيسية الحديثة
   - خلفية WebGL (شيدر مكتوب يدويًا، بلا مكتبات) تتفاعل مع المؤشر والتمرير
   - ظهور عند التمرير، عدادات، إمالة ثلاثية الأبعاد، ضوء يتبع المؤشر، أزرار مغناطيسية
   - تبديل الشرائح، خط زمني يمتلئ مع التمرير، مسار برامج قابل للسحب
   ===================================================================== */
(function () {
  'use strict';

  var root = document.querySelector('.tk');
  if (!root) return;
  root.classList.add('tk-js');
  window.__tkReady = true;

  var rtl = root.getAttribute('dir') === 'rtl';
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var raf = window.requestAnimationFrame.bind(window);

  /* ------------------------------------------------------------------
     1) محرك WebGL
     ------------------------------------------------------------------ */
  var VERT = 'attribute vec2 a;void main(){gl_Position=vec4(a,0.,1.);}';

  var FRAG = [
    'precision highp float;',
    'uniform vec2 uRes;uniform float uTime;uniform vec2 uMouse;uniform float uScroll;uniform float uDpr;',
    'uniform vec3 uC0;uniform vec3 uC1;uniform vec3 uC2;uniform vec3 uAcc;uniform float uDots;',
    // ضوضاء قيمية + fbm
    'float h(vec2 p){p=fract(p*vec2(123.34,456.21));p+=dot(p,p+45.32);return fract(p.x*p.y);}',
    'float n(vec2 p){vec2 i=floor(p),f=fract(p);vec2 u=f*f*(3.-2.*f);',
    ' return mix(mix(h(i),h(i+vec2(1,0)),u.x),mix(h(i+vec2(0,1)),h(i+vec2(1,1)),u.x),u.y);}',
    'float fbm(vec2 p){float v=0.,a=.5;mat2 r=mat2(.8,.6,-.6,.8);for(int k=0;k<5;k++){v+=a*n(p);p=r*p*2.03+.17;a*=.5;}return v;}',
    'void main(){',
    ' vec2 uv=gl_FragCoord.xy/uRes;',
    ' vec2 p=(gl_FragCoord.xy-.5*uRes)/uRes.y;',
    ' vec2 m=(uMouse-.5)*vec2(uRes.x/uRes.y,1.);',
    ' float t=uTime*.055;',
    ' p.y+=uScroll*.35;',
    // التفاف المجال (domain warping) لتدفق يشبه الشفق
    ' vec2 q=vec2(fbm(p*1.3+vec2(0.,t)),fbm(p*1.3+vec2(5.2,1.3)-t));',
    ' vec2 r=vec2(fbm(p*1.5+2.8*q+vec2(1.7,9.2)+t*1.4),fbm(p*1.5+2.8*q+vec2(8.3,2.8)-t*1.1));',
    // المؤشر يدفع السائل ويضيئه
    ' vec2 dm=p-m;float md=length(dm);',
    ' r+=.32*exp(-md*2.6)*dm/(md+.001);',
    ' float f=fbm(p*1.7+3.2*r);',
    ' vec3 col=mix(uC0,uC1,clamp(f*f*2.4,0.,1.));',
    ' col=mix(col,uC2,clamp(length(q)*.95-.25,0.,1.)*.75);',
    ' float streak=smoothstep(.58,.95,f*(.6+r.x));',
    ' col=mix(col,uAcc,streak*.55);',
    ' col+=uAcc*.20*exp(-md*md*5.);',
    ' col+=uC2*.10*exp(-md*md*18.);',
    // شبكة نقاط "بيانات" تضيء حيث يكون التدفق أقوى
    ' vec2 gp=gl_FragCoord.xy/(22.*uDpr);vec2 g=fract(gp)-.5;',
    ' float dotm=smoothstep(.11,.0,length(g))*(.08+.9*smoothstep(.45,.85,f+.25*exp(-md*3.)));',
    ' col+=vec3(.64,.91,.78)*dotm*.16*uDots;',
    // تظليل الحواف + حبيبات
    ' vec2 v=uv-.5;col*=1.-.55*dot(v,v);',
    ' col+=(h(gl_FragCoord.xy+fract(uTime*7.))-.5)*.03;',
    ' gl_FragColor=vec4(col,1.);',
    '}'
  ].join('\n');

  var PALETTES = {
    hero: { c0: '#0a241f', c1: '#125748', c2: '#70c7a4', acc: '#d5e884', dots: .6 },
    cta: { c0: '#102f28', c1: '#17483d', c2: '#9be9cc', acc: '#d5e884', dots: .4 }
  };

  function hex(c) { c = parseInt(c.slice(1), 16); return [(c >> 16 & 255) / 255, (c >> 8 & 255) / 255, (c & 255) / 255]; }

  function TkGL(canvas, palette) {
    var gl = canvas.getContext('webgl', { antialias: false, alpha: false, depth: false, stencil: false, powerPreference: 'low-power', preserveDrawingBuffer: false });
    if (!gl) return null;

    function sh(type, src) {
      var s = gl.createShader(type); gl.shaderSource(s, src); gl.compileShader(s);
      if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) { console.warn('[tk] shader', gl.getShaderInfoLog(s)); return null; }
      return s;
    }
    var vs = sh(gl.VERTEX_SHADER, VERT), fs = sh(gl.FRAGMENT_SHADER, FRAG);
    if (!vs || !fs) return null;
    var prog = gl.createProgram(); gl.attachShader(prog, vs); gl.attachShader(prog, fs); gl.linkProgram(prog);
    if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) return null;
    gl.useProgram(prog);

    var buf = gl.createBuffer(); gl.bindBuffer(gl.ARRAY_BUFFER, buf);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
    var loc = gl.getAttribLocation(prog, 'a'); gl.enableVertexAttribArray(loc); gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);

    var U = {};
    ['uRes', 'uTime', 'uMouse', 'uScroll', 'uDpr', 'uC0', 'uC1', 'uC2', 'uAcc', 'uDots'].forEach(function (k) { U[k] = gl.getUniformLocation(prog, k); });
    gl.uniform3fv(U.uC0, hex(palette.c0)); gl.uniform3fv(U.uC1, hex(palette.c1)); gl.uniform3fv(U.uC2, hex(palette.c2)); gl.uniform3fv(U.uAcc, hex(palette.acc));
    gl.uniform1f(U.uDots, palette.dots);

    var host = canvas.parentElement;
    var state = { mx: .62, my: .55, tx: .62, ty: .55, scroll: 0, visible: false, running: false, t0: performance.now(), last: 0, scale: 1, lost: false };
    // الدقة: نصف دقة الشاشة تقريبًا تكفي لخلفية ناعمة وتوفّر الأداء
    var dpr = Math.min(window.devicePixelRatio || 1, 2);

    function resize() {
      var w = host.clientWidth, hgt = host.clientHeight;
      var s = (w * hgt > 1.4e6 ? .5 : .65) * dpr * state.scale;
      canvas.width = Math.max(2, Math.round(w * s)); canvas.height = Math.max(2, Math.round(hgt * s));
      gl.viewport(0, 0, canvas.width, canvas.height);
      gl.uniform2f(U.uRes, canvas.width, canvas.height);
      gl.uniform1f(U.uDpr, s);
    }

    function draw(now) {
      if (state.lost) return;
      var t = reduceMotion ? 18 : (now - state.t0) / 1000;
      state.mx += (state.tx - state.mx) * .06; state.my += (state.ty - state.my) * .06;
      gl.uniform1f(U.uTime, t);
      gl.uniform2f(U.uMouse, state.mx, state.my);
      gl.uniform1f(U.uScroll, state.scroll);
      gl.drawArrays(gl.TRIANGLES, 0, 3);
    }

    // مراقبة الأداء: إذا انخفض معدل الإطارات نخفض الدقة
    var frames = 0, acc = 0;
    function loop(now) {
      if (!state.running) return;
      var dt = state.last ? now - state.last : 16; state.last = now;
      frames++; acc += dt;
      if (frames === 40) {
        if (acc / frames > 26 && state.scale > .5) { state.scale -= .2; resize(); }
        frames = 0; acc = 0;
      }
      draw(now);
      raf(loop);
    }
    function start() {
      if (state.running || reduceMotion || document.hidden || !state.visible) return;
      state.running = true; state.last = 0; raf(loop);
    }
    function stop() { state.running = false; }

    resize();
    draw(performance.now());
    canvas.classList.add('is-ready');

    new ResizeObserver(function () { resize(); draw(performance.now()); }).observe(host);
    new IntersectionObserver(function (es) { state.visible = es[0].isIntersecting; state.visible ? start() : stop(); }, { rootMargin: '80px' }).observe(host);
    document.addEventListener('visibilitychange', function () { document.hidden ? stop() : start(); });

    canvas.addEventListener('webglcontextlost', function (e) { e.preventDefault(); state.lost = true; stop(); canvas.classList.remove('is-ready'); });

    if (!reduceMotion) {
      host.addEventListener('pointermove', function (e) {
        var b = host.getBoundingClientRect();
        state.tx = (e.clientX - b.left) / b.width; state.ty = 1 - (e.clientY - b.top) / b.height;
      }, { passive: true });
      host.addEventListener('pointerleave', function () { state.tx = .62; state.ty = .55; });
    }

    return {
      setScroll: function (v) { state.scroll = v; if (!state.running) draw(performance.now()); },
      host: host
    };
  }

  var gls = [];
  root.querySelectorAll('[data-tk-gl]').forEach(function (c) {
    try {
      var g = TkGL(c, PALETTES[c.getAttribute('data-tk-gl')] || PALETTES.hero);
      if (g) gls.push(g);
    } catch (err) { console.warn('[tk] webgl unavailable', err); }
  });

  /* ------------------------------------------------------------------
     الصور المفقودة: بديل أنيق بدل أيقونة الصورة المكسورة
     ------------------------------------------------------------------ */
  root.querySelectorAll('.tk-bento-icon img, .tk-course-media img, .tk-event-media img, .tk-sol-media img').forEach(function (img) {
    function miss() { img.parentElement.classList.add('tk-img-missing'); }
    if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) miss();
    else img.addEventListener('error', miss);
    if (!img.getAttribute('src')) miss();
  });

  /* ------------------------------------------------------------------
     2) الظهور عند التمرير
     ------------------------------------------------------------------ */
  var revealEls = root.querySelectorAll('[data-tk-reveal]');
  if (reduceMotion || !('IntersectionObserver' in window)) {
    revealEls.forEach(function (el) { el.classList.add('is-in'); });
  } else {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
    }, { rootMargin: '0px 0px -8% 0px', threshold: .08 });
    revealEls.forEach(function (el) { io.observe(el); });
  }

  /* ------------------------------------------------------------------
     3) العدادات
     ------------------------------------------------------------------ */
  var fmt = new Intl.NumberFormat(document.documentElement.lang || 'en');
  function countUp(el) {
    var target = parseInt(el.getAttribute('data-tk-count'), 10) || 0;
    if (reduceMotion) { el.textContent = fmt.format(target); return; }
    var t0 = performance.now(), dur = 1800;
    (function step(now) {
      var k = Math.min(1, (now - t0) / dur); k = 1 - Math.pow(1 - k, 4);
      el.textContent = fmt.format(Math.round(target * k));
      if (k < 1) raf(step);
    })(t0);
  }
  var counters = root.querySelectorAll('[data-tk-count]');
  var cio = new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { countUp(e.target); cio.unobserve(e.target); } });
  }, { threshold: .4 });
  counters.forEach(function (el) { el.textContent = '0'; cio.observe(el); });

  /* ------------------------------------------------------------------
     4) إمالة ثلاثية الأبعاد + ضوء يتبع المؤشر + أزرار مغناطيسية
     ------------------------------------------------------------------ */
  if (finePointer && !reduceMotion) {
    root.querySelectorAll('[data-tk-tilt]').forEach(function (el) {
      var max = parseFloat(el.getAttribute('data-tk-tilt')) || 6, frame = 0, rx = 0, ry = 0;
      el.style.transition = 'transform .6s cubic-bezier(.22,.9,.24,1)';
      el.addEventListener('pointermove', function (e) {
        var b = el.getBoundingClientRect(), x = (e.clientX - b.left) / b.width, y = (e.clientY - b.top) / b.height;
        ry = (x - .5) * max * 2; rx = (.5 - y) * max * 2;
        el.style.setProperty('--mx', (x * 100) + '%'); el.style.setProperty('--my', (y * 100) + '%');
        if (!frame) frame = raf(function () { frame = 0; el.style.transform = 'perspective(900px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg)'; });
      });
      el.addEventListener('pointerenter', function () { el.style.transition = 'transform .15s ease-out'; });
      el.addEventListener('pointerleave', function () { el.style.transition = 'transform .8s cubic-bezier(.22,.9,.24,1)'; el.style.transform = ''; });
    });

    root.querySelectorAll('.tk-spot').forEach(function (el) {
      if (el.hasAttribute('data-tk-tilt')) return; // يُحدَّث داخل الإمالة
      el.addEventListener('pointermove', function (e) {
        var b = el.getBoundingClientRect();
        el.style.setProperty('--mx', (e.clientX - b.left) + 'px'); el.style.setProperty('--my', (e.clientY - b.top) + 'px');
      });
    });

    root.querySelectorAll('.tk-magnetic').forEach(function (el) {
      el.addEventListener('pointermove', function (e) {
        var b = el.getBoundingClientRect();
        var x = (e.clientX - b.left - b.width / 2) * .22, y = (e.clientY - b.top - b.height / 2) * .32;
        el.style.transform = 'translate(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px)';
      });
      el.addEventListener('pointerleave', function () { el.style.transform = ''; });
    });
  }

  /* ------------------------------------------------------------------
     5) تبديل شرائح البطل
     ------------------------------------------------------------------ */
  var slidesData = document.getElementById('tkSlidesData');
  var tabsWrap = root.querySelector('.tk-slide-tabs');
  var heroImg = root.querySelector('[data-tk-slide-img]');
  if (heroImg) heroImg.addEventListener('error', function () { var f = heroImg.getAttribute('data-fallback'); if (f && heroImg.src.indexOf(f) === -1) heroImg.src = f; });

  if (slidesData && tabsWrap) {
    var slides = []; try { slides = JSON.parse(slidesData.textContent); } catch (e) {}
    var tabs = tabsWrap.querySelectorAll('[data-tk-slide]');
    var titleEl = root.querySelector('[data-tk-slide-title]'), hintEl = root.querySelector('[data-tk-slide-hint]');
    var badgeEl = root.querySelector('.tk-badge'), b1 = root.querySelector('[data-tk-slide-b1]'), b2 = root.querySelector('[data-tk-slide-b2]');
    var current = 0, timer = null, SLIDE_MS = 7000, paused = false;
    tabsWrap.style.setProperty('--tk-slide-ms', SLIDE_MS + 'ms');

    // تحميل الصور مسبقًا
    slides.forEach(function (s) { var i = new Image(); i.src = s.image; });

    function setBtn(btn, label, link) {
      if (!btn) return;
      if (label) btn.querySelector('span').textContent = label;
      if (link) btn.setAttribute('href', link);
    }

    function go(i, user) {
      if (i === current || !slides[i]) return;
      var s = slides[i], els = [titleEl, hintEl, heroImg];
      current = i;
      tabs.forEach(function (t, k) {
        t.classList.toggle('is-active', k === i); t.setAttribute('aria-selected', k === i ? 'true' : 'false');
        var bar = t.querySelector('i'); bar.style.animation = 'none'; void bar.offsetWidth; bar.style.animation = '';
      });
      els.forEach(function (el) { if (el) { el.classList.remove('tk-swap-in'); el.classList.add('tk-swap-out'); } });
      setTimeout(function () {
        titleEl.textContent = s.title || '';
        hintEl.textContent = s.hint || hintEl.getAttribute('data-default') || '';
        if (badgeEl && s.eyebrow) badgeEl.lastChild.textContent = s.eyebrow;
        heroImg.src = s.image;
        setBtn(b1, s.b1, s.b1l); setBtn(b2, s.b2, s.b2l);
        els.forEach(function (el) { if (el) { el.classList.add('tk-swap-in'); el.classList.remove('tk-swap-out'); } });
      }, reduceMotion ? 0 : 320);
      if (user) restart();
    }
    function restart() { clearInterval(timer); if (!reduceMotion && !paused) timer = setInterval(function () { go((current + 1) % slides.length); }, SLIDE_MS); }
    function pause(p) { paused = p; tabsWrap.classList.toggle('is-paused', p); p ? clearInterval(timer) : restart(); }

    tabs.forEach(function (t) {
      t.addEventListener('click', function () { go(parseInt(t.getAttribute('data-tk-slide'), 10), true); });
      t.addEventListener('keydown', function (e) {
        var k = e.key, d = (k === 'ArrowRight') ? 1 : (k === 'ArrowLeft') ? -1 : 0;
        if (!d) return; if (rtl) d = -d; e.preventDefault();
        var n = (current + d + slides.length) % slides.length; go(n, true); tabs[n].focus();
      });
    });
    var heroSec = root.querySelector('.tk-hero');
    heroSec.addEventListener('pointerenter', function () { if (finePointer) pause(true); });
    heroSec.addEventListener('pointerleave', function () { if (finePointer) pause(false); });
    heroSec.addEventListener('focusin', function () { pause(true); });
    heroSec.addEventListener('focusout', function (e) { if (!heroSec.contains(e.relatedTarget)) pause(false); });
    if (reduceMotion) tabsWrap.classList.add('is-paused');
    restart();
  }

  /* ------------------------------------------------------------------
     6) التمرير: الخط الزمني + بارالاكس خلفية WebGL
     ------------------------------------------------------------------ */
  var timeline = root.querySelector('[data-tk-timeline]');
  var steps = timeline ? timeline.querySelectorAll('.tk-step') : [];
  var ticking = false;
  function onScroll() {
    ticking = false;
    var vh = window.innerHeight;
    if (timeline) {
      var b = timeline.getBoundingClientRect();
      var p = Math.min(1, Math.max(0, (vh * .78 - b.top) / (b.height + vh * .25)));
      if (reduceMotion) p = 1;
      timeline.style.setProperty('--p', p.toFixed(3));
      steps.forEach(function (s, i) { s.classList.toggle('is-lit', p >= (i / Math.max(1, steps.length - 1)) * .98 - .001); });
    }
    gls.forEach(function (g) {
      var hb = g.host.getBoundingClientRect();
      g.setScroll(Math.max(-1, Math.min(1, -hb.top / vh)));
    });
  }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; raf(onScroll); } }, { passive: true });
  window.addEventListener('resize', onScroll, { passive: true });
  onScroll();

  /* ------------------------------------------------------------------
     7) مسار البرامج: سحب بالفأرة + أزرار
     ------------------------------------------------------------------ */
  var rail = root.querySelector('[data-tk-rail]');
  if (rail) {
    var prev = root.querySelector('[data-tk-rail-prev]'), next = root.querySelector('[data-tk-rail-next]');
    function stepSize() { var c = rail.querySelector('.tk-course'); return c ? c.getBoundingClientRect().width + 22 : 320; }
    // scrollLeft سالب في RTL في المتصفحات الحديثة
    function updateNav() {
      var max = rail.scrollWidth - rail.clientWidth, pos = Math.abs(rail.scrollLeft);
      if (prev) prev.disabled = pos < 4;
      if (next) next.disabled = pos > max - 4;
    }
    function move(dir) { rail.scrollBy({ left: dir * stepSize() * (rtl ? -1 : 1), behavior: reduceMotion ? 'auto' : 'smooth' }); }
    if (prev) prev.addEventListener('click', function () { move(-1); });
    if (next) next.addEventListener('click', function () { move(1); });
    rail.addEventListener('scroll', function () { raf(updateNav); }, { passive: true });
    rail.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); move(rtl ? -1 : 1); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); move(rtl ? 1 : -1); }
    });
    updateNav();

    if (finePointer) {
      var down = false, startX = 0, startLeft = 0, moved = 0;
      rail.addEventListener('pointerdown', function (e) {
        if (e.button !== 0) return;
        down = true; moved = 0; startX = e.clientX; startLeft = rail.scrollLeft;
      });
      window.addEventListener('pointermove', function (e) {
        if (!down) return;
        var dx = e.clientX - startX; moved = Math.max(moved, Math.abs(dx));
        if (moved > 6) { rail.classList.add('is-dragging'); rail.scrollLeft = startLeft - dx; }
      });
      window.addEventListener('pointerup', function () {
        if (!down) return; down = false;
        if (rail.classList.contains('is-dragging')) {
          // نترك الالتقاط يعيد المحاذاة بعد السحب
          setTimeout(function () { rail.classList.remove('is-dragging'); }, 30);
        }
      });
      rail.addEventListener('click', function (e) { if (moved > 6) { e.preventDefault(); e.stopPropagation(); } }, true);
      rail.addEventListener('dragstart', function (e) { e.preventDefault(); });
    }
  }
})();
