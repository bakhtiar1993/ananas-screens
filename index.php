<!DOCTYPE html>
<html lang="fa" dir="rtl" class="is-loading">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>آناناس | Ananas</title>
  <meta name="description" content="کاربردی ترین اپلکیشن آموزش زبان انگلیسی شامل: - ویدوهای توضیحی برای زندگی روزمره - مجهز به هوش مصنوعی آناناس برگرفته از چت جی پی تی برای رفع اشکالات">
  <meta name="keywords" content="ananas|ananaslc|آناناس|">
  <meta name="theme-color" content="#FDE9C4">

  <!-- Favicons -->
  <link href="assets/img/favicon.ico" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">

  <!-- Icons -->
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

  <script>
    window.__t0 = performance.now();
    /* Desktop scale: on laptop screens (14"–16") render the page as if it were
       a ~1800px-wide (24") display, so it looks like the 75% browser zoom. */
    (function () {
      var DESIGN_W = 1800, MIN_W = 1200, MIN_Z = 0.7;
      function fit() {
        var w = window.innerWidth;
        var z = (w >= MIN_W && w < DESIGN_W) ? Math.max(MIN_Z, w / DESIGN_W) : 1;
        z = Math.round(z * 1000) / 1000;
        var r = document.documentElement;
        r.style.zoom = z;
        r.style.setProperty('--z', z);
      }
      fit();
      window.addEventListener('resize', fit);
      /* Weak / old devices -> lighter motion */
      var cores = navigator.hardwareConcurrency || 4, mem = navigator.deviceMemory || 4;
      if (cores <= 4 || mem <= 4 || matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.classList.add('lite');
      }
    })();
  </script>

  <style>
    @font-face {
      font-family: "MyFont";
      src: url("font/BYekan.ttf") format("truetype");
      font-display: swap;
    }

    :root {
      --y: #FBBF24;
      --y2: #F59E0B;
      --y3: #FFDC63;
      --y-soft: #FFF1C7;
      --g: #7CC243;
      --g2: #2F7A3B;
      --ink: #24170A;
      --ink-2: #5E4A33;
      --muted: #8A7660;
      --bg: #FFFBF2;
      --cream: #FDE9C4;
      --card: #ffffff;
      --line: rgba(36, 23, 10, .08);
      --r: 24px;
      --sh: 0 24px 60px -24px rgba(90, 55, 10, .28);
      --sh-sm: 0 10px 30px -12px rgba(90, 55, 10, .22);
      --ease: cubic-bezier(.22, 1, .36, 1);
      --spring: cubic-bezier(.34, 1.56, .64, 1);
    }

    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; scroll-padding-top: 96px; }
    html.is-loading, html.is-loading body { overflow: hidden; }
    html, body { max-width: 100%; overflow-x: hidden; }
    @supports (overflow: clip) { html, body { overflow-x: clip; } }
    body {
      margin: 0;
      font-family: "Vazirmatn", MyFont, Tahoma, sans-serif;
      background: var(--bg);
      color: var(--ink);
      line-height: 1.9;
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
    }
    img { max-width: 100%; display: block; }
    a { color: inherit; text-decoration: none; }
    ul { list-style: none; margin: 0; padding: 0; }
    h1, h2, h3, h4, h5, p { margin: 0; }
    .container { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 20px; }
    .ltr { direction: ltr; }
    section { position: relative; }

    /* ================= SVG Pineapple (shared) ================= */
    .pine { overflow: visible; }
    .pine .lf { fill: #9BCF45; stroke: var(--ink); stroke-width: 7; stroke-linejoin: round; paint-order: stroke; }
    .pine .lf-d { fill: #3C8A2E; }
    .pine .leaf-in { transform-box: fill-box; transform-origin: 50% 100%; }
    .pine .gl { stroke: var(--ink); stroke-width: 6; stroke-linecap: round; }
    .pine .ch { fill: none; stroke: var(--ink); stroke-width: 3.6; stroke-linecap: round; stroke-linejoin: round; transform-box: fill-box; transform-origin: center; }
    .pine .pb-stroke { fill: none; stroke: var(--ink); stroke-width: 9; }
    .pine .pb-shine { opacity: 0; }
    #loader .pine .pb-shine { opacity: 1; }
    @keyframes pineShine {
      0% { transform: translateX(0) skewX(-18deg); }
      55%, 100% { transform: translateX(300px) skewX(-18deg); }
    }

    /* ================= Loader ================= */
    #loader {
      position: fixed; inset: 0; z-index: 9999;
      display: grid; place-items: center;
      background:
        radial-gradient(700px 420px at 50% 42%, #FFF8E1 0%, transparent 70%),
        radial-gradient(900px 700px at 80% 110%, rgba(124, 194, 67, .18), transparent 60%),
        linear-gradient(160deg, #FFF3D6, #FDE9C4 50%, #F9D894);
      clip-path: circle(150% at 50% 50%);
      transition: clip-path 1.1s var(--ease);
    }
    #loader.done { clip-path: circle(0% at 50% 50%); }
    #loader::after {
      content: ""; position: absolute; inset: 0; pointer-events: none; opacity: .35;
      background-image: radial-gradient(rgba(36, 23, 10, .12) 1px, transparent 1px);
      background-size: 22px 22px;
      mask-image: radial-gradient(circle at 50% 45%, #000, transparent 70%);
      -webkit-mask-image: radial-gradient(circle at 50% 45%, #000, transparent 70%);
    }
    .ld-center { position: relative; z-index: 1; display: flex; flex-direction: column; align-items: center; transition: transform 1s var(--ease), opacity .6s ease; }
    #loader.done .ld-center { transform: scale(1.3); opacity: 0; }
    .ld-stage { position: relative; width: 280px; height: 280px; display: grid; place-items: center; }
    .ld-glow { position: absolute; width: 190px; height: 190px; border-radius: 50%; background: radial-gradient(circle, rgba(251, 191, 36, .55), transparent 70%); animation: ldGlow 2.4s ease-in-out infinite; }
    .ld-ring { position: absolute; inset: 0; border-radius: 50%; border: 1.5px dashed rgba(36, 23, 10, .16); animation: spin 18s linear infinite; }
    .ld-arc {
      position: absolute; inset: 14px; border-radius: 50%;
      background: conic-gradient(from 0deg, transparent 0 62%, var(--g) 80%, var(--y2) 100%);
      -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2.5px));
      mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2.5px));
      animation: spin 1.6s linear infinite;
    }
    .ld-stage .pine { width: 128px; height: auto; position: relative; z-index: 1; animation: ldBob 2.6s ease-in-out 2.6s infinite; }
    #loader .pb-stroke { stroke-dasharray: 1; stroke-dashoffset: 1; animation: draw 1s cubic-bezier(.65, 0, .35, 1) .15s forwards; }
    #loader .pb-fill { opacity: 0; animation: fadeIn .7s ease .75s forwards; }
    #loader .gl { stroke-dasharray: 1; stroke-dashoffset: 1; animation: draw .55s ease forwards; animation-delay: calc(.9s + var(--d) * .03s); }
    #loader .ch { transform: scale(0); animation: pop .45s var(--spring) forwards; animation-delay: calc(1.45s + var(--d) * .035s); }
    #loader .leaf-in { transform: scale(0); animation: sprout .8s var(--spring) forwards; animation-delay: calc(1.55s + var(--i) * .1s); }
    #loader .pb-shine { animation-delay: 2.4s; opacity: 0; animation-name: pineShineL; }
    @keyframes pineShineL {
      0% { transform: translateX(0) skewX(-18deg); opacity: 1; }
      55%, 100% { transform: translateX(300px) skewX(-18deg); opacity: 1; }
    }
    .ld-title { font-size: 2.3rem; font-weight: 900; margin-top: 6px; opacity: 0; transform: translateY(16px); animation: titleIn .9s var(--ease) 1.7s forwards;
      background: linear-gradient(90deg, var(--g2), var(--ink) 45%, var(--y2)); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .ld-sub { direction: ltr; font-size: .72rem; font-weight: 700; color: var(--muted); letter-spacing: .1em; opacity: 0; animation: subIn 1.2s var(--ease) 1.95s forwards; }
    .ld-bar { width: 190px; height: 4px; border-radius: 9px; background: rgba(36, 23, 10, .1); overflow: hidden; margin-top: 22px; }
    .ld-bar i { display: block; height: 100%; width: 0; border-radius: inherit; background: linear-gradient(90deg, var(--g), var(--y)); }
    .ld-pct { margin-top: 8px; font-size: .82rem; font-weight: 700; color: var(--muted); font-variant-numeric: tabular-nums; }

    @keyframes draw { to { stroke-dashoffset: 0; } }
    @keyframes fadeIn { to { opacity: 1; } }
    @keyframes pop { to { transform: scale(1); } }
    @keyframes sprout { to { transform: scale(1); } }
    @keyframes spin { to { transform: rotate(360deg); } }
    @keyframes ldBob { 0%, 100% { transform: translateY(0) rotate(0); } 50% { transform: translateY(-8px) rotate(-3deg); } }
    @keyframes ldGlow { 0%, 100% { transform: scale(.9); opacity: .7; } 50% { transform: scale(1.12); opacity: 1; } }
    @keyframes titleIn { to { opacity: 1; transform: none; } }
    @keyframes subIn { from { letter-spacing: .6em; } to { opacity: 1; letter-spacing: .32em; } }

    /* ================= Progress + Header ================= */
    .scroll-progress { position: fixed; top: 0; right: 0; left: 0; height: 3px; z-index: 100; transform-origin: right; transform: scaleX(0); background: linear-gradient(270deg, var(--g), var(--y)); }

    .site-header { position: fixed; top: 0; right: 0; left: 0; z-index: 60; padding: 14px 16px 0; transform: translateY(-120%); transition: transform 1s var(--ease) .2s; }
    body.loaded .site-header { transform: none; }
    .nav-wrap {
      max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px;
      padding: 8px 10px 8px 8px; border-radius: 22px;
      background: rgba(255, 251, 242, .94); border: 1px solid rgba(36, 23, 10, .06);
      transition: box-shadow .4s, background .4s;
    }
    .site-header.scrolled .nav-wrap { background: #FFFBF2; box-shadow: 0 14px 40px -18px rgba(90, 55, 10, .35); }
    .logo { display: flex; align-items: center; gap: 10px; margin: 0; }
    .logo img { height: 46px; width: auto; border-radius: 14px; }
    .navbar ul { display: flex; align-items: center; gap: 4px; }
    .nav-link { position: relative; display: block; padding: 8px 16px; border-radius: 14px; font-size: .95rem; font-weight: 500; color: var(--ink-2); transition: color .3s, background .3s; }
    .nav-link:hover { color: var(--ink); background: rgba(251, 191, 36, .16); }
    .nav-link.active { color: var(--ink); font-weight: 700; }
    .nav-link.active::after { content: ""; position: absolute; right: 50%; bottom: 3px; width: 6px; height: 6px; margin-right: -3px; border-radius: 50%; background: var(--g); }
    .getstarted { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 16px; font-weight: 700; font-size: .95rem; color: var(--ink); background: linear-gradient(135deg, var(--y3), var(--y)); box-shadow: 0 10px 24px -10px rgba(245, 158, 11, .8); transition: transform .3s var(--ease), box-shadow .3s; }
    .getstarted:hover { box-shadow: 0 14px 30px -10px rgba(245, 158, 11, .95); }
    .menu-btn { display: none; width: 46px; height: 46px; border: 0; border-radius: 14px; background: var(--ink); color: var(--y); font-size: 1.5rem; cursor: pointer; place-items: center; }

    /* ================= Buttons ================= */
    .btn { position: relative; display: inline-flex; align-items: center; gap: 10px; padding: 15px 28px; border-radius: 18px; font-weight: 700; font-size: 1.02rem; font-family: inherit; cursor: pointer; border: 0; overflow: hidden; transition: transform .35s var(--ease), box-shadow .35s; }
    .btn i { font-size: 1.25rem; }
    .btn-primary { color: var(--ink); background: linear-gradient(135deg, var(--y3), var(--y) 55%, var(--y2)); box-shadow: 0 18px 36px -14px rgba(245, 158, 11, .9); }
    .btn-primary::before { content: ""; position: absolute; inset: 0; background: linear-gradient(110deg, transparent 30%, rgba(255, 255, 255, .55) 50%, transparent 70%); transform: translateX(120%); transition: transform .8s var(--ease); }
    .btn-primary:hover::before { transform: translateX(-120%); }
    .btn-ghost { color: var(--ink); background: #fff; border: 1px solid var(--line); }
    .btn-ghost:hover { background: #fff; box-shadow: var(--sh-sm); }
    .play-dot { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; background: var(--ink); color: var(--y); font-size: 1rem; }

    /* ================= Hero ================= */
    #hero { min-height: calc(100svh / var(--z, 1)); display: flex; align-items: center; padding: 130px 0 120px; overflow: hidden; }
    .hero-bg { position: absolute; inset: 0; z-index: -1; background: linear-gradient(180deg, #FFF6DD 0%, var(--bg) 100%); }
    .hero-bg::after { content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(36, 23, 10, .09) 1px, transparent 1px); background-size: 26px 26px; mask-image: linear-gradient(180deg, #000 30%, transparent 90%); -webkit-mask-image: linear-gradient(180deg, #000 30%, transparent 90%); }
    .blob { position: absolute; border-radius: 50%; opacity: .75; animation: blob 18s ease-in-out infinite; }
    .blob.b1 { width: 760px; height: 760px; background: radial-gradient(circle, #FFD45C 0, rgba(255, 212, 92, 0) 68%); top: -260px; left: -240px; }
    .blob.b2 { width: 640px; height: 640px; background: radial-gradient(circle, #B8E07A 0, rgba(184, 224, 122, 0) 68%); bottom: -280px; left: 24%; animation-delay: -6s; opacity: .55; }
    .blob.b3 { width: 560px; height: 560px; background: radial-gradient(circle, #FFB347 0, rgba(255, 179, 71, 0) 68%); top: 10%; right: -260px; animation-delay: -11s; opacity: .45; }
    @keyframes blob {
      0%, 100% { transform: translate(0, 0) scale(1); }
      33% { transform: translate(60px, 40px) scale(1.12); }
      66% { transform: translate(-40px, 30px) scale(.92); }
    }
    .hero-grid { display: grid; grid-template-columns: 1.1fr .9fr; align-items: center; gap: 40px; }
    .eyebrow { display: inline-flex; align-items: center; gap: 10px; padding: 7px 16px 7px 12px; border-radius: 99px; background: rgba(255, 255, 255, .7); border: 1px solid var(--line); font-size: .85rem; font-weight: 700; color: var(--ink-2); direction: ltr; letter-spacing: .12em; opacity: 0; transform: translateY(14px); transition: all .9s var(--ease) .1s; }
    .eyebrow .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--g); box-shadow: 0 0 0 0 rgba(124, 194, 67, .6); animation: ping 1.8s infinite; }
    @keyframes ping { 70% { box-shadow: 0 0 0 10px rgba(124, 194, 67, 0); } 100% { box-shadow: 0 0 0 0 rgba(124, 194, 67, 0); } }
    .hero-title { font-size: clamp(2.5rem, 6.2vw, 5.2rem); font-weight: 900; line-height: 1.32; margin: 22px 0 34px; letter-spacing: -.01em; }
    .h-line { display: block; overflow: hidden; padding: 0 0 .06em; }
    .h-line > span { display: inline-block; transform: translateY(115%); transition: transform 1.2s var(--ease); }
    .h-line:nth-child(2) > span { transition-delay: .12s; }
    .h-line:nth-child(3) > span { transition-delay: .24s; }
    .hl { position: relative; background: linear-gradient(90deg, var(--g2), var(--g) 45%, var(--y2)); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .hl-underline { position: absolute; right: 0; bottom: -.02em; width: 100%; height: .3em; overflow: visible; }
    .hl-underline path { fill: none; stroke: var(--y); stroke-width: 7; stroke-linecap: round; stroke-dasharray: 1; stroke-dashoffset: 1; transition: stroke-dashoffset 1.1s var(--ease) 1s; }
    .hero-cta { display: flex; flex-wrap: wrap; gap: 14px; opacity: 0; transform: translateY(20px); transition: all 1s var(--ease) .45s; }
    body.loaded .eyebrow, body.loaded .hero-cta { opacity: 1; transform: none; }
    body.loaded .h-line > span { transform: none; }
    body.loaded .hl-underline path { stroke-dashoffset: 0; }

    .hero-visual { position: relative; height: 520px; display: grid; place-items: center; opacity: 0; transform: scale(.85) rotate(-4deg); transition: all 1.4s var(--ease) .25s; }
    body.loaded .hero-visual { opacity: 1; transform: none; }
    .hv-glow { position: absolute; width: 340px; height: 340px; border-radius: 50%; background: radial-gradient(circle, rgba(251, 191, 36, .55), rgba(251, 191, 36, 0) 70%); }
    .orbit { position: absolute; border-radius: 50%; border: 1.5px dashed rgba(36, 23, 10, .14); }
    .orbit.o1 { width: 400px; height: 400px; animation: spin 40s linear infinite; }
    .orbit.o2 { width: 500px; height: 500px; border-style: solid; border-color: rgba(36, 23, 10, .06); animation: spin 60s linear infinite reverse; }
    .orbit::before { content: ""; position: absolute; top: -6px; left: 50%; width: 12px; height: 12px; border-radius: 50%; background: var(--g); box-shadow: 0 0 0 6px rgba(124, 194, 67, .2); }
    .orbit.o2::before { background: var(--y2); top: 50%; left: -6px; box-shadow: 0 0 0 6px rgba(245, 158, 11, .2); }
    .pine-wrap { position: relative; z-index: 2; }
    .pine-wrap::after { content: ""; position: absolute; left: 15%; right: 15%; bottom: -26px; height: 30px; border-radius: 50%; background: radial-gradient(closest-side, rgba(90, 55, 10, .28), rgba(90, 55, 10, 0)); z-index: -1; }
    .hero-pine { width: min(250px, 52vw); height: auto; animation: floaty 6s ease-in-out infinite; }
    
    @keyframes sway { 0%, 100% { transform: rotate(-3deg); } 50% { transform: rotate(3deg); } }
    @keyframes floaty { 0%, 100% { transform: translateY(0) rotate(-2deg); } 50% { transform: translateY(-18px) rotate(2deg); } }
    .chip { position: absolute; z-index: 3; display: flex; align-items: center; gap: 10px; padding: 10px 16px 10px 12px; border-radius: 18px; direction: ltr; font-weight: 800; font-size: .95rem; background: #fff; border: 1px solid var(--line); box-shadow: var(--sh-sm); }
    .chip i { width: 36px; height: 36px; border-radius: 12px; display: grid; place-items: center; font-size: 1.2rem; }
    .chip.c1 { top: 12%; left: 2%; } .chip.c1 i { background: #E7F5D6; color: var(--g2); }
    .chip.c2 { top: 44%; right: -2%; } .chip.c2 i { background: var(--y-soft); color: var(--y2); }
    .chip.c3 { bottom: 12%; left: 8%; } .chip.c3 i { background: var(--ink); color: var(--y); }
    .chip-in { animation: floaty 5s ease-in-out infinite; }
    .chip.c2 .chip-in { animation-delay: -1.6s; } .chip.c3 .chip-in { animation-delay: -3.2s; }
    .wave { display: flex; align-items: center; gap: 3px; height: 20px; }
    .wave span { width: 3px; height: 30%; border-radius: 3px; background: var(--g); animation: wave 1s ease-in-out infinite; }
    .wave span:nth-child(2) { animation-delay: -.2s; } .wave span:nth-child(3) { animation-delay: -.4s; } .wave span:nth-child(4) { animation-delay: -.6s; } .wave span:nth-child(5) { animation-delay: -.8s; }
    @keyframes wave { 0%, 100% { height: 25%; } 50% { height: 100%; } }
    .scroll-hint { position: absolute; bottom: 28px; left: 50%; transform: translateX(-50%); width: 28px; height: 44px; border-radius: 16px; border: 2px solid rgba(36, 23, 10, .3); display: flex; justify-content: center; padding-top: 8px; }
    .scroll-hint span { width: 4px; height: 8px; border-radius: 4px; background: var(--ink); animation: scrollDot 1.8s ease-in-out infinite; }
    @keyframes scrollDot { 0% { transform: translateY(0); opacity: 1; } 80% { transform: translateY(14px); opacity: 0; } 100% { opacity: 0; } }

    /* ================= Reveal ================= */
    [data-reveal] { opacity: 0; transition: opacity .9s var(--ease), transform .9s var(--ease); }
    [data-reveal="up"] { transform: translateY(46px); }
    [data-reveal="left"] { transform: translateX(-60px); }
    [data-reveal="right"] { transform: translateX(60px); }
    [data-reveal="zoom"] { transform: scale(.88); }
    [data-reveal="blur"] { transform: translateY(24px); }
    [data-reveal].in { opacity: 1; transform: none; }

    /* ================= Section heads ================= */
    .sec { padding: 110px 0; }
    .sec-head { text-align: center; max-width: 680px; margin: 0 auto 56px; }
    .kicker { display: inline-flex; align-items: center; gap: 8px; padding: 6px 16px; border-radius: 99px; font-size: .85rem; font-weight: 800; color: var(--g2); background: #E9F6DA; margin-bottom: 14px; }
    .sec-title { font-size: clamp(1.8rem, 3.6vw, 2.8rem); font-weight: 900; line-height: 1.45; }

    /* ================= Stats ================= */
    .stats { position: relative; z-index: 5; margin-top: -70px; }
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
    .stat { position: relative; display: flex; align-items: center; gap: 16px; padding: 24px; border-radius: var(--r); background: #fff; border: 1px solid var(--line); box-shadow: var(--sh); overflow: hidden; transition: transform .5s var(--ease); }
    .stat::after { content: ""; position: absolute; width: 120px; height: 120px; left: -40px; bottom: -60px; border-radius: 50%; background: radial-gradient(circle, rgba(251, 191, 36, .25), transparent 70%); transition: transform .6s var(--ease); }
    .stat:hover { transform: translateY(-6px); }
    .stat:hover::after { transform: scale(1.8); }
    .stat-ic { flex: none; width: 58px; height: 58px; border-radius: 18px; display: grid; place-items: center; font-size: 1.6rem; color: var(--ink); background: linear-gradient(135deg, var(--y3), var(--y)); box-shadow: 0 10px 20px -8px rgba(245, 158, 11, .7); }
    .stat:nth-child(even) .stat-ic { background: linear-gradient(135deg, #B8E07A, var(--g)); box-shadow: 0 10px 20px -8px rgba(124, 194, 67, .7); }
    .stat .num { display: block; font-size: 2rem; font-weight: 900; line-height: 1.2; font-variant-numeric: tabular-nums; }
    .stat p { font-size: .95rem; color: var(--muted); font-weight: 500; white-space: nowrap; }

    /* ================= Why ================= */
    .why-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
    .why-list { display: grid; gap: 14px; margin-top: 30px; }
    .why-list li { display: flex; align-items: center; gap: 16px; padding: 16px 18px; border-radius: 20px; background: var(--card); border: 1px solid var(--line); font-weight: 500; font-size: 1.02rem; transition: transform .45s var(--ease), box-shadow .45s, border-color .45s; }
    .why-list li:hover { transform: translateX(-8px); box-shadow: var(--sh-sm); border-color: rgba(251, 191, 36, .5); }
    .why-list .n { flex: none; width: 42px; height: 42px; border-radius: 14px; display: grid; place-items: center; font-weight: 900; color: var(--ink); background: var(--y-soft); transition: background .4s, transform .4s var(--spring); }
    .why-list li:hover .n { background: var(--y); transform: rotate(-10deg) scale(1.08); }
    .why-list .bx { margin-inline-start: auto; color: var(--g); font-size: 1.4rem; }
    .why-media { position: relative; padding: 30px; }
    .why-media .shape { position: absolute; inset: 0; border-radius: 42% 58% 55% 45% / 48% 42% 58% 52%; background: linear-gradient(135deg, var(--y3), #FFC56B 50%, #C9E89A); animation: morph 14s ease-in-out infinite; }
    @keyframes morph {
      0%, 100% { border-radius: 42% 58% 55% 45% / 48% 42% 58% 52%; transform: rotate(0); }
      50% { border-radius: 58% 42% 40% 60% / 40% 60% 40% 60%; transform: rotate(8deg); }
    }
    .why-media img { position: relative; border-radius: 28px; width: 100%; box-shadow: var(--sh); }
    .float-badge { position: absolute; z-index: 2; display: flex; align-items: center; gap: 12px; padding: 12px 18px; border-radius: 18px; background: #fff; box-shadow: var(--sh); font-weight: 800; animation: floaty 5s ease-in-out infinite; }
    .float-badge i { width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center; background: var(--ink); color: var(--y); font-size: 1.2rem; }
    .float-badge small { display: block; font-size: .78rem; font-weight: 500; color: var(--muted); line-height: 1.4; }
    .float-badge.fb1 { bottom: 0; right: -10px; }

    /* ================= Cards ================= */
    .cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 22px; perspective: 1200px; }
    .card { position: relative; display: flex; flex-direction: column; border-radius: var(--r); background: var(--card); border: 1px solid var(--line); overflow: hidden; transform-style: preserve-3d; transition: box-shadow .5s, transform .2s ease-out; }
    .card:hover { box-shadow: var(--sh); }
    .card-media { position: relative; aspect-ratio: 4 / 3; overflow: hidden; }
    .card-media img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.2s var(--ease); }
    .card:hover .card-media img { transform: scale(1.1); }
    .card-media::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 50%, rgba(36, 23, 10, .35)); }
    .card-icon { position: relative; z-index: 2; width: 58px; height: 58px; margin: -29px 22px 0 0; border-radius: 18px; display: grid; place-items: center; font-size: 1.6rem; color: var(--ink); background: linear-gradient(135deg, var(--y3), var(--y)); border: 4px solid #fff; transition: transform .5s var(--spring); }
    .card:hover .card-icon { transform: rotate(-12deg) scale(1.08) translateZ(30px); }
    .card-body { padding: 16px 22px 26px; }
    .card-title { font-size: 1.15rem; font-weight: 800; margin-bottom: 8px; }
    .card-text { font-size: .95rem; color: var(--ink-2); text-align: justify; line-height: 2; }

    /* ================= Method ================= */
    .method-panel { position: relative; display: grid; grid-template-columns: 1.1fr .9fr; gap: 50px; align-items: center; padding: 64px; border-radius: 40px; color: #FFF6E3; background: var(--ink); overflow: hidden; }
    .method-panel::before { content: ""; position: absolute; width: 520px; height: 520px; top: -260px; left: -160px; border-radius: 50%; background: radial-gradient(circle, rgba(251, 191, 36, .35), transparent 65%); }
    .method-panel::after { content: ""; position: absolute; width: 420px; height: 420px; bottom: -240px; right: 20%; border-radius: 50%; background: radial-gradient(circle, rgba(124, 194, 67, .25), transparent 65%); }
    .method-panel > * { position: relative; z-index: 1; }
    .method-tab { display: inline-flex; align-items: center; gap: 10px; padding: 8px 18px 8px 10px; border-radius: 16px; background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .12); margin-bottom: 22px; }
    .method-tab i { width: 38px; height: 38px; border-radius: 12px; display: grid; place-items: center; background: var(--y); color: var(--ink); font-size: 1.2rem; }
    .method-tab h4 { font-size: 1.15rem; font-weight: 800; }
    .method-text { font-size: 1.08rem; font-weight: 400; line-height: 2.3; text-align: justify; color: rgba(255, 246, 227, .86); }
    .method-media { position: relative; text-align: center; }
    .method-media img { display: inline-block; }

    /* ================= Testimonial ================= */
    .testi { max-width: 860px; margin: 0 auto; position: relative; padding: 56px 56px 46px; border-radius: 36px; background: linear-gradient(180deg, #fff, #FFFAEE); border: 1px solid var(--line); box-shadow: var(--sh); text-align: center; }
    .testi .q { position: absolute; top: -34px; right: 50%; margin-right: -34px; width: 68px; height: 68px; border-radius: 22px; display: grid; place-items: center; font-size: 2rem; color: var(--ink); background: linear-gradient(135deg, var(--y3), var(--y)); box-shadow: 0 14px 30px -10px rgba(245, 158, 11, .8); transform: rotate(-8deg); }
    .testi p { font-size: 1.22rem; font-weight: 500; line-height: 2.2; color: var(--ink-2); }
    .testi-who { display: inline-flex; align-items: center; gap: 14px; margin-top: 30px; }
    .testi-who img { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; padding: 3px; background: conic-gradient(var(--g), var(--y), var(--y2), var(--g)); }
    .testi-who h3 { font-size: 1.08rem; font-weight: 800; text-align: right; line-height: 1.6; }
    .testi-who h4 { font-size: .9rem; font-weight: 500; color: var(--muted); text-align: right; }

    /* ================= Marquee ================= */
    .marquee { padding: 30px 0; overflow: hidden; direction: ltr; }
    .mq-row { display: flex; width: max-content; animation: mq 32s linear infinite; }
    .mq-row.rev { animation-direction: reverse; animation-duration: 38s; margin-top: 8px; }
    .mq-row span { display: flex; align-items: center; gap: 26px; padding-right: 26px; font-size: clamp(1.6rem, 4vw, 3rem); font-weight: 900; white-space: nowrap; }
    .mq-row.rev span { color: transparent; -webkit-text-stroke: 1.5px rgba(36, 23, 10, .35); }
    .mq-row .star { color: var(--y); -webkit-text-stroke: 0; font-size: .7em; }
    @keyframes mq { to { transform: translateX(-50%); } }

    /* ================= Videos ================= */
    .videos { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
    .v-card { position: relative; display: block; aspect-ratio: 16 / 10; border-radius: 28px; overflow: hidden; background: #f7f7f7; isolation: isolate; box-shadow: var(--sh-sm); }
    .v-card img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.2s var(--ease), filter .6s; }
    .v-card img.contain { object-fit: contain; background: #f7f7f7; }
    .v-card::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(36, 23, 10, 0) 40%, rgba(36, 23, 10, .85)); transition: opacity .5s; }
    .v-card:hover img { transform: scale(1.07); }
    .v-play { position: absolute; z-index: 2; top: 50%; left: 50%; width: 76px; height: 76px; margin: -38px 0 0 -38px; border-radius: 50%; display: grid; place-items: center; font-size: 2.2rem; color: var(--ink); background: rgba(255, 220, 99, .95); box-shadow: 0 0 0 0 rgba(255, 220, 99, .6); animation: pulse 2.2s infinite; transition: transform .5s var(--spring); }
    .v-play i { margin-left: 4px; }
    .v-card:hover .v-play { transform: scale(1.15); }
    @keyframes pulse { 70% { box-shadow: 0 0 0 22px rgba(255, 220, 99, 0); } 100% { box-shadow: 0 0 0 0 rgba(255, 220, 99, 0); } }
    .v-info { position: absolute; z-index: 2; right: 0; left: 0; bottom: 0; display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 22px 24px; color: #fff; }
    .v-info h4 { font-size: 1.02rem; font-weight: 700; line-height: 1.8; }
    .v-link { flex: none; width: 42px; height: 42px; border-radius: 14px; display: grid; place-items: center; font-size: 1.3rem; background: rgba(255, 255, 255, .22); transition: background .4s, color .4s, transform .4s var(--ease); }
    .v-card:hover .v-link { background: var(--y); color: var(--ink); transform: rotate(-45deg); }
    .v-card.soon { cursor: default; }
    .v-card.soon img { filter: saturate(.6); }
    .soon-badge { position: absolute; z-index: 3; top: 18px; right: 18px; padding: 4px 14px; border-radius: 99px; font-size: .82rem; font-weight: 800; background: var(--ink); color: var(--y); }

    /* ================= Download ================= */
    #download { padding: 110px 0; }
    .dl-panel { position: relative; display: grid; grid-template-columns: 1.05fr .95fr; gap: 40px; align-items: center; padding: 64px; border-radius: 44px; background: linear-gradient(150deg, #FFF3D6, var(--cream) 55%, #FAD99A); overflow: hidden; }
    .dl-panel::before { content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(36, 23, 10, .08) 1px, transparent 1px); background-size: 22px 22px; mask-image: linear-gradient(90deg, transparent, #000); -webkit-mask-image: linear-gradient(90deg, transparent, #000); }
    .dl-panel > * { position: relative; z-index: 1; }
    .dl-title { font-size: clamp(1.7rem, 3.4vw, 2.5rem); font-weight: 900; margin-bottom: 16px; }
    .dl-desc { font-size: 1.05rem; line-height: 2.1; color: var(--ink-2); text-align: justify; margin-bottom: 30px; }
    .dl-list { display: grid; gap: 12px; }
    .dl-item { display: flex; align-items: center; gap: 14px; padding: 12px 14px 12px 12px; border-radius: 20px; background: rgba(255, 255, 255, .92); border: 1px solid rgba(255, 255, 255, .9); transition: transform .45s var(--ease), box-shadow .45s, background .45s; }
    .dl-item:hover { transform: translateY(-4px); background: #fff; box-shadow: var(--sh-sm); }
    .dl-arrow { flex: none; width: 34px; height: 34px; border-radius: 12px; display: grid; place-items: center; background: var(--y-soft); transition: transform .45s var(--ease), background .45s; }
    .dl-arrow img { width: 16px; }
    .dl-item:hover .dl-arrow { transform: translateX(-4px); background: var(--y); }
    .dl-item h3 { flex: 1; font-size: .95rem; font-weight: 600; line-height: 1.8; }
    .dl-badge { flex: none; height: 46px; width: auto; transition: transform .45s var(--spring); }
    .dl-item:hover .dl-badge { transform: scale(1.06); }
    .dl-visual { position: relative; height: 560px; display: flex; justify-content: center; align-items: center; }
    .dl-visual::before { content: ""; position: absolute; width: 380px; height: 380px; border-radius: 50%; background: radial-gradient(circle, rgba(255, 255, 255, .9), rgba(255, 255, 255, 0) 70%); }
    .phone { position: absolute; max-height: 520px; width: auto; }
    .phone.p1 { left: 6%; top: 0; z-index: 2; animation: floaty 7s ease-in-out infinite; }
    .phone.p2 { right: 4%; top: 30px; animation: floaty 7s ease-in-out -3.5s infinite; }

    /* ================= Footer ================= */
    #footer { position: relative; margin-top: 40px; padding: 70px 0 30px; background: var(--ink); color: rgba(255, 246, 227, .8); overflow: hidden; border-radius: 44px 44px 0 0; }
    .ft-word { position: absolute; left: 50%; bottom: -.28em; transform: translateX(-50%); font-size: clamp(5rem, 18vw, 15rem); font-weight: 900; line-height: 1; direction: ltr; letter-spacing: -.03em; color: transparent; -webkit-text-stroke: 1px rgba(255, 220, 99, .12); white-space: nowrap; pointer-events: none; }
    .ft-top { position: relative; display: flex; align-items: center; justify-content: space-between; gap: 24px; flex-wrap: wrap; padding-bottom: 36px; border-bottom: 1px solid rgba(255, 255, 255, .08); }
    .ft-brand { display: flex; align-items: center; gap: 14px; }
    .ft-brand .pine { width: 40px; height: auto; }
    .ft-brand b { font-size: 1.4rem; font-weight: 900; color: #fff; }
    .ft-mail { display: inline-flex; align-items: center; gap: 10px; padding: 12px 20px; border-radius: 16px; background: rgba(255, 255, 255, .06); border: 1px solid rgba(255, 255, 255, .1); transition: background .4s, color .4s; }
    .ft-mail:hover { background: var(--y); color: var(--ink); }
    .ft-mail i { font-size: 1.2rem; }
    .footerS { position: relative; display: grid; grid-template-columns: 1fr 2fr 1fr; align-items: center; gap: 14px; padding-top: 26px; font-size: .92rem; }
    .clsf1 { text-align: right; }
    .clsf2 { text-align: center; }
    .clsf3 { text-align: left; }
    .footerS a { color: var(--y3); transition: color .3s; }
    .footerS a:hover { color: #fff; }

    /* ================= Back to top ================= */
    .back-to-top { position: fixed; z-index: 55; left: 22px; bottom: 22px; width: 54px; height: 54px; border-radius: 50%; display: grid; place-items: center; background: var(--ink); color: var(--y); font-size: 1.8rem; box-shadow: var(--sh-sm); opacity: 0; transform: translateY(20px) scale(.8); pointer-events: none; transition: all .5s var(--ease); }
    .back-to-top.show { opacity: 1; transform: none; pointer-events: auto; }
    .back-to-top svg { position: absolute; inset: 0; transform: rotate(-90deg); }
    .back-to-top circle { fill: none; stroke: var(--y); stroke-width: 3; stroke-linecap: round; stroke-dasharray: 157; stroke-dashoffset: 157; }

    /* ================= Performance ================= */
    .off, .off * { animation-play-state: paused !important; }
    .lite .blob, .lite .orbit, .lite .chip-in, .lite .hero-pine, .lite .why-media .shape, .lite .float-badge,
    .lite .phone, .lite .v-play, .lite .eyebrow .dot, .lite .wave span, .lite .ld-ring, .lite .ld-glow, .lite .ld-stage .pine { animation: none !important; }
    .lite .mq-row { animation-duration: 60s; }
    .lite .stat::after { display: none; }
    .lite .site-header, .lite .hero-visual, .lite .h-line > span, .lite .eyebrow, .lite .hero-cta { transition-duration: .6s; }

    /* ================= Responsive ================= */
    @media (max-width: 1100px) {
      .cards { grid-template-columns: repeat(2, 1fr); }
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 992px) {
      .menu-btn { display: grid; }
      .navbar { position: fixed; top: 0; right: 0; bottom: 0; width: min(320px, 84vw); padding: 100px 22px 30px; background: rgba(255, 251, 242, .97); box-shadow: -20px 0 60px rgba(36, 23, 10, .2); transform: translateX(110%); transition: transform .6s var(--ease); z-index: -1; }
      .site-header.open .navbar { transform: none; }
      .navbar ul { flex-direction: column; align-items: stretch; gap: 6px; }
      .nav-link { font-size: 1.1rem; padding: 12px 16px; }
      .nav-link.active { background: rgba(251, 191, 36, .18); }
      .nav-link.active::after { display: none; }
      .getstarted { justify-content: center; margin-top: 10px; padding: 14px; }
      .nav-overlay { position: fixed; inset: 0; background: rgba(36, 23, 10, .35); opacity: 0; pointer-events: none; transition: opacity .5s; z-index: -2; }
      .site-header.open .nav-overlay { opacity: 1; pointer-events: auto; }
      .hero-grid, .why-grid, .method-panel, .dl-panel { grid-template-columns: 1fr; }
      #hero { padding-top: 120px; text-align: center; }
      .hero-cta { justify-content: center; }
      .hero-visual { height: 420px; }
      .orbit.o1 { width: 320px; height: 320px; } .orbit.o2 { width: 400px; height: 400px; }
      .method-panel, .dl-panel { padding: 40px 26px; border-radius: 32px; }
      .method-media { order: -1; }
      .dl-visual { height: 340px; order: -1; }
      .phone { max-height: 300px; }
      .phone.p1 { left: 14%; } .phone.p2 { right: 12%; }
      .footerS { grid-template-columns: 1fr; }
      .clsf1, .clsf2, .clsf3 { text-align: center; }
      .sec { padding: 80px 0; }
    }
    @media (max-width: 600px) {
      [data-reveal="left"], [data-reveal="right"] { transform: translateY(30px); }
      .chip.c1 { left: 0; } .chip.c3 { left: 4%; }
      .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
      .stat { flex-direction: column; align-items: center; text-align: center; gap: 10px; padding: 18px 10px; }
      .stat-ic { width: 48px; height: 48px; font-size: 1.35rem; border-radius: 15px; }
      .stat .num { font-size: 1.6rem; }
      .stat p { font-size: .85rem; white-space: normal; }
      .dl-item { flex-wrap: wrap; padding: 14px; }
      .dl-item h3 { flex: 1 1 calc(100% - 50px); }
      .dl-badge { margin-inline-start: 48px; height: 40px; }
      .cards, .videos { grid-template-columns: 1fr; }
      .hero-visual { height: 360px; }
      .chip { font-size: .82rem; padding: 8px 12px 8px 8px; }
      .chip i { width: 30px; height: 30px; }
      .chip.c2 { right: 0; }
      .orbit.o2 { display: none; }
      .testi { padding: 50px 22px 34px; }
      .testi p { font-size: 1.05rem; }
      .dl-item h3 { font-size: .9rem; }
      .v-info h4 { font-size: .92rem; }
      .logo img { height: 40px; }
      .getstarted.top { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
    }
  </style>
</head>

<body>

  <!-- Shared SVG defs for the pineapple -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
      <linearGradient id="pgBody" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0" stop-color="#FFDC63" />
        <stop offset=".45" stop-color="#FBBF24" />
        <stop offset="1" stop-color="#EE9B10" />
      </linearGradient>
      <linearGradient id="pgShine" x1="0" y1="0" x2="1" y2="0">
        <stop offset="0" stop-color="#fff" stop-opacity="0" />
        <stop offset=".5" stop-color="#fff" stop-opacity=".6" />
        <stop offset="1" stop-color="#fff" stop-opacity="0" />
      </linearGradient>
      <clipPath id="pcBody">
        <rect x="30" y="120" width="140" height="200" rx="62" />
      </clipPath>
    </defs>
  </svg>

  <!-- ======= Loader ======= -->
  <div id="loader" role="status" aria-label="در حال بارگذاری">
    <div class="ld-center">
      <div class="ld-stage">
        <div class="ld-glow"></div>
        <div class="ld-ring"></div>
        <div class="ld-arc"></div>
        <div class="pine-slot" data-pine="loader"></div>
      </div>
      <div class="ld-title">آناناس</div>
      <div class="ld-sub">LISTEN · LEARN · SPEAK</div>
      <div class="ld-bar"><i></i></div>
      <div class="ld-pct">۰٪</div>
    </div>
  </div>

  <script>
    (function () {
      function inRoundRect(x, y, rx, ry, w, h, r) {
        if (x < rx || x > rx + w || y < ry || y > ry + h) return false;
        var cx = Math.min(Math.max(x, rx + r), rx + w - r);
        var cy = Math.min(Math.max(y, ry + r), ry + h - r);
        return (x - cx) * (x - cx) + (y - cy) * (y - cy) <= r * r;
      }
      function leaf(rot, s, i) {
        return '<g transform="translate(100 138) rotate(' + rot + ') scale(' + s + ')"><g class="leaf-in" style="--i:' + i + '">' +
          '<path class="lf" d="M0 0 C-22 -26 -22 -66 0 -92 C22 -66 22 -26 0 0Z"/>' +
          '<path class="lf-d" d="M0 0 C22 -26 22 -66 0 -92Z"/></g></g>';
      }
      var grid = '', gi = 0, n, c;
      for (n = -6; n <= 6; n++) { c = -120 + 42 * n; grid += '<line class="gl" x1="' + (c + 100) + '" y1="100" x2="' + (c + 340) + '" y2="340" pathLength="1" style="--d:' + (gi++) + '"/>'; }
      for (n = -6; n <= 6; n++) { c = 320 + 42 * n; grid += '<line class="gl" x1="' + (c - 100) + '" y1="100" x2="' + (c - 340) + '" y2="340" pathLength="1" style="--d:' + (gi++) + '"/>'; }
      var pts = [];
      for (var a = -6; a <= 5; a++) for (var b = -6; b <= 5; b++) {
        var ca = -120 + 21 + 42 * a, cb = 320 + 21 + 42 * b;
        var x = (ca + cb) / 2, y = (cb - ca) / 2;
        if (inRoundRect(x, y, 46, 136, 108, 168, 46)) pts.push([x, y]);
      }
      pts.sort(function (p, q) { return p[1] - q[1] || p[0] - q[0]; });
      var chev = pts.map(function (p, i) {
        return '<path class="ch" style="--d:' + i + '" d="M' + (p[0] - 8) + ' ' + (p[1] + 4) + ' L' + p[0] + ' ' + (p[1] - 3) + ' L' + (p[0] + 8) + ' ' + (p[1] + 4) + ' M' + p[0] + ' ' + (p[1] - 3) + ' L' + p[0] + ' ' + (p[1] + 5) + '"/>';
      }).join('');
      window.pineSVG = function (cls) {
        return '<svg class="pine ' + cls + '" viewBox="0 -6 200 336" aria-hidden="true">' +
          '<g class="pl-leaves">' + leaf(-58, .74, 1) + leaf(58, .74, 2) + leaf(-29, .92, 3) + leaf(29, .92, 4) + leaf(0, 1.06, 5) + '</g>' +
          '<g class="pl-body">' +
          '<rect class="pb-fill" x="30" y="120" width="140" height="200" rx="62" fill="url(#pgBody)"/>' +
          '<g clip-path="url(#pcBody)"><g class="pb-grid">' + grid + '</g><g class="pb-chev">' + chev + '</g>' +
          '<rect class="pb-shine" x="-80" y="90" width="46" height="280" fill="url(#pgShine)"/></g>' +
          '<rect class="pb-stroke" x="30" y="120" width="140" height="200" rx="62" pathLength="1"/>' +
          '</g></svg>';
      };
      document.querySelector('[data-pine="loader"]').outerHTML = window.pineSVG('loader-pine');
    })();
  </script>

  <div class="scroll-progress"></div>

  <!-- ======= Header ======= -->
  <header id="header" class="site-header">
    <div class="nav-wrap">
      <h1 class="logo">
        <a href="/">
          <img src="/assets/img/logo.jpeg" alt="آناناس" />
        </a>
      </h1>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto active" href="#hero">خانه</a></li>
          <li><a class="nav-link scrollto" href="#about">درباره ما</a></li>
          <li><a class="nav-link scrollto" href="#portfolio">ویدیو</a></li>
          <li><a class="nav-link scrollto" href="#download">دانلود اپلیکیشن</a></li>
          <li><a class="nav-link scrollto" href="#contact">تماس با ما</a></li>
          <li class="mobile-only"><a class="getstarted scrollto" href="#download">شروع کنید <i class="bx bx-left-arrow-alt"></i></a></li>
        </ul>
      </nav>

      <div style="display:flex;align-items:center;gap:10px">
        <a class="getstarted top scrollto magnetic" href="#download">شروع کنید <i class="bx bx-left-arrow-alt"></i></a>
        <button class="menu-btn mobile-nav-toggle" aria-label="منو"><i class="bi bi-list"></i></button>
      </div>
      <div class="nav-overlay"></div>
    </div>
  </header>

  <!-- ======= Hero Section ======= -->
  <section id="hero">
    <div class="hero-bg">
      <div class="blob b1" data-speed="-0.15"></div>
      <div class="blob b2" data-speed="0.1"></div>
      <div class="blob b3" data-speed="-0.08"></div>
    </div>

    <div class="container hero-grid">
      <div class="hero-text">
        <span class="eyebrow"><span class="dot"></span>ANANAS · ENGLISH</span>
        <h1 class="hero-title">
          <span class="h-line"><span>گوش کن،</span></span>
          <span class="h-line"><span>یاد بگیر،</span></span>
          <span class="h-line"><span class="hl">صحبت کن.
              <svg class="hl-underline" viewBox="0 0 200 20" preserveAspectRatio="none"><path pathLength="1" d="M4 14 C 50 4, 120 4, 196 12" /></svg>
            </span></span>
        </h1>
        <div class="hero-cta">
          <a href="#download" class="btn btn-primary scrollto magnetic">دانلود اپلیکیشن <i class="bx bx-download"></i></a>
          <a href="#portfolio" class="btn btn-ghost scrollto"><span class="play-dot"><i class="bx bx-play"></i></span> نمونه درس‌ها</a>
        </div>
      </div>

      <div class="hero-visual">
        <div class="hv-glow" data-depth="10"></div>
        <div class="orbit o2"></div>
        <div class="orbit o1"></div>
        <div class="pine-wrap" data-depth="22"><div data-pine="hero"></div></div>
        <div class="chip c1" data-depth="40"><div class="chip-in" style="display:flex;align-items:center;gap:10px"><i class="bx bx-headphone"></i> Listen <span class="wave"><span></span><span></span><span></span><span></span><span></span></span></div></div>
        <div class="chip c2" data-depth="-30"><div class="chip-in" style="display:flex;align-items:center;gap:10px"><i class="bx bx-book-open"></i> Learn</div></div>
        <div class="chip c3" data-depth="34"><div class="chip-in" style="display:flex;align-items:center;gap:10px"><i class="bx bx-microphone"></i> Speak</div></div>
      </div>
    </div>

    <a href="#about" class="scroll-hint scrollto" aria-label="اسکرول"><span></span></a>
  </section>

  <main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">

      <div class="stats">
        <div class="container stats-grid">
          <div class="stat" data-reveal="up" data-delay="0">
            <div class="stat-ic"><i class="bi bi-emoji-smile"></i></div>
            <div><span class="num" data-count="1000" data-prefix="+">۰</span>
              <p>دقیقه آموزش</p>
            </div>
          </div>
          <div class="stat" data-reveal="up" data-delay="100">
            <div class="stat-ic"><i class="bi bi-journal-richtext"></i></div>
            <div><span class="num" data-count="200">۰</span>
              <p>پرسش و پاسخ</p>
            </div>
          </div>
          <div class="stat" data-reveal="up" data-delay="200">
            <div class="stat-ic"><i class="bi bi-clock"></i></div>
            <div><span class="num" data-count="100">۰</span>
              <p>نکته اجتماعی</p>
            </div>
          </div>
          <div class="stat" data-reveal="up" data-delay="300">
            <div class="stat-ic"><i class="bi bi-award"></i></div>
            <div><span class="num" data-count="20">۰</span>
              <p>طبقه بندی موضوعی</p>
            </div>
          </div>
        </div>
      </div>

      <div class="sec">
        <div class="container why-grid">
          <div class="content">
            <span class="kicker" data-reveal="up"><i class="bx bx-star"></i> آناناس</span>
            <h3 class="sec-title" data-reveal="up" data-delay="80">چرا آناناس ؟</h3>
            <ul class="why-list">
              <li data-reveal="left" data-delay="100"><span class="n">۱</span>جذابترین و پرکاربردترین موضوعات<i class="bx bx-check-double"></i></li>
              <li data-reveal="left" data-delay="180"><span class="n">۲</span>تقویت تکنیک های شنیداری و درک مطلب<i class="bx bx-check-double"></i></li>
              <li data-reveal="left" data-delay="260"><span class="n">۳</span>یادگیری لغات و عبارت الزامی برای مکالمات روزمره<i class="bx bx-check-double"></i></li>
              <li data-reveal="left" data-delay="340"><span class="n">۴</span>آموزش گام به گام به همراه توضیحات کافی<i class="bx bx-check-double"></i></li>
              <li data-reveal="left" data-delay="420"><span class="n">۵</span>آشنایی با ابعاد مختلف زندگی در آمریکا در کنار یادگیری زبان<i class="bx bx-check-double"></i></li>
            </ul>
          </div>
          <div class="why-media" data-reveal="zoom" data-delay="150">
            <div class="shape"></div>
            <img src="images/baner1.png" alt="آناناس" data-speed="-0.05">
            <div class="float-badge fb1"><i class="bx bx-play-circle"></i>
              <div><span class="fa-num">+۱۰۰۰</span><small>دقیقه آموزش</small></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ======= About Boxes Section ======= -->
    <section id="about-boxes" class="about-boxes" style="padding-bottom:110px">
      <div class="container">
        <div class="cards">
          <div class="card tilt" data-reveal="up" data-delay="0">
            <div class="card-media"><img src="assets/img/about-boxes-1.jpg" alt=""></div>
            <div class="card-icon"><i class="bx bx-brush"></i></div>
            <div class="card-body">
              <h5 class="card-title">چه جوری شروع کنم ؟</h5>
              <p class="card-text">فقط کافیه اپلیکیشن آناناس رو روی گوشیت نصب کنی و شروع کنی به دیدن ویدیوها</p>
            </div>
          </div>
          <div class="card tilt" data-reveal="up" data-delay="120">
            <div class="card-media"><img src="assets/img/about-boxes-2.jpg" alt=""></div>
            <div class="card-icon"><i class="bx bx-calendar-check"></i></div>
            <div class="card-body">
              <h5 class="card-title">چی یاد میگیرم؟</h5>
              <p class="card-text">لغات و عبارات پر کاربرد در قالب مکالمات روزمره به همراه نکات اجتماعی لازم برای زندگی در کشورهای انگلیس زبان خصوصا آمریکا</p>
            </div>
          </div>
          <div class="card tilt" data-reveal="up" data-delay="240">
            <div class="card-media"><img src="assets/img/about-boxes-3.jpg" alt=""></div>
            <div class="card-icon"><i class="bx bx-movie"></i></div>
            <div class="card-body">
              <h5 class="card-title">به چی دسترسی دارم ؟</h5>
              <p class="card-text">شما در آناناس، به ویدیوهای آموزشی در طبقه بندی های مختلف دسترسی دارید. همچنین می توانید از فایل های صوتی و متن های نوشتاری هر درس هم استفاده کنید</p>
            </div>
          </div>
          <div class="card tilt" data-reveal="up" data-delay="360">
            <div class="card-media"><img src="assets/img/about-boxes-3.jpg" alt=""></div>
            <div class="card-icon"><i class="bx bx-user-check"></i></div>
            <div class="card-body">
              <h5 class="card-title">برای چه کسی مناسبه؟</h5>
              <p class="card-text">این درسها بیشتر برای افرادی که سطح زبان انگلیسی متوسط به بالا دارند مناسب تره ولی با این حال تمام زبان آموزان در هر سطحی می تونن ازش استفاده کنن</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ======= Features Section ======= -->
    <section id="features" class="features">
      <div class="container">
        <div class="method-panel" data-reveal="zoom">
          <div>
            <div class="method-tab"><i class="bx bx-store-alt"></i>
              <h4>روش آموزش ما چه جوریه؟</h4>
            </div>
            <h5 class="method-text" data-reveal="blur" data-delay="150">
              ما تو ویدیوهای آموزشیمون، ابتدا یه متن در مورد یه
              موضوع پرکاربرد روزمره روخونی می کنیم، و بعد به
              تجزیه و تحلیلش می پردازیم. ما تو آموزش هامون همواره
              سعی داشتیم مهمترین و کابردی ترین نکات رو به همراه
              توضیحات کامل شامل تلفظ صحیح و ترجمه ی لغات و
              عبارات استفاده کنیم. آموزشها بگونه ای طراحی شده اند که تو
              هر سطحی نکته های برای یادگیری داشته باشند. شما میتونید
              آموزشها رو بصورت صوتی هم در حین رانندگی و یا
              انجام کارهای روزمره گوش کنید و نکات مربوطه رو یاد
              بگیرید
            </h5>
          </div>
          <div class="method-media" data-reveal="right" data-delay="250">
            <img src="assets/img/features-1.png" alt="" data-speed="-0.06">
          </div>
        </div>
      </div>
    </section>

    <!-- ======= Testimonials Section ======= -->
    <section id="testimonials" class="testimonials sec">
      <div class="container">
        <div class="testi" data-reveal="up">
          <div class="q"><i class="bx bxs-quote-alt-right"></i></div>
          <p>
            من دانشجو ام و تازه اومدم امریکا. میتونم بگم که ویدیوهای آموزشی آناناس، بهترین روش برای یادگیری انگلیسی روزمره برای تازه واردهایی مثل منه که با خیلی چیزها اینجا آشنایی نداریم
          </p>
          <div class="testi-who">
            <img src="assets/img/testimonials/testimonials-4.jpg" alt="دانیال عزیزی">
            <div>
              <h3>دانیال عزیزی</h3>
              <h4>دانشجو</h4>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Marquee -->
    <div class="marquee" aria-hidden="true">
      <div class="mq-row"><span>Listen <i class="star">✦</i> Learn <i class="star">✦</i> Speak <i class="star">✦</i> گوش کن <i class="star">✦</i> یاد بگیر <i class="star">✦</i> صحبت کن <i class="star">✦</i></span><span>Listen <i class="star">✦</i> Learn <i class="star">✦</i> Speak <i class="star">✦</i> گوش کن <i class="star">✦</i> یاد بگیر <i class="star">✦</i> صحبت کن <i class="star">✦</i></span></div>
      <div class="mq-row rev"><span>ANANAS <i class="star">✦</i> English <i class="star">✦</i> ANANAS <i class="star">✦</i> English <i class="star">✦</i></span><span>ANANAS <i class="star">✦</i> English <i class="star">✦</i> ANANAS <i class="star">✦</i> English <i class="star">✦</i></span></div>
    </div>

    <!-- ======= Portfolio Section ======= -->
    <section id="portfolio" class="portfolio sec">
      <div class="container">
        <div class="sec-head">
          <span class="kicker" data-reveal="up"><i class="bx bx-video"></i> ویدیو</span>
          <h2 class="sec-title" data-reveal="up" data-delay="80">نمونه درس های رایگان</h2>
        </div>

        <div class="videos">
          <a class="v-card" href="https://youtu.be/9fRZnXefxyQ?si=bblxVCZu85PH8eT6" target="_blank" rel="noopener" data-reveal="up" data-delay="0">
            <img src="images/videoCover1.png" alt="">
            <span class="v-play"><i class="bx bx-play"></i></span>
            <div class="v-info">
              <h4>نمونه درس رایگان لغات ایلتس و تافل - M.JORDAN</h4>
              <span class="v-link"><i class="bx bx-link"></i></span>
            </div>
          </a>
          <a class="v-card" href="https://youtu.be/CiuUu5ofyQ0?si=dsY6uI2473D5PoT9" target="_blank" rel="noopener" data-reveal="up" data-delay="120">
            <img src="images/videoCover2.png" alt="">
            <span class="v-play"><i class="bx bx-play"></i></span>
            <div class="v-info">
              <h4>نمونه درس رایگان زندگی روزمره - مراجعه به دندانپزشکی</h4>
              <span class="v-link"><i class="bx bx-link"></i></span>
            </div>
          </a>
          <a class="v-card" href="https://youtu.be/IxRO7JLIxao?si=9bwFADFDizV7_yCI" target="_blank" rel="noopener" data-reveal="up" data-delay="0">
            <img src="images/videoCover3.png" class="contain" alt="">
            <span class="v-play"><i class="bx bx-play"></i></span>
            <div class="v-info">
              <h4>نمونه درس رایگان انگلیسی با اخبار - MOROCCO</h4>
              <span class="v-link"><i class="bx bx-link"></i></span>
            </div>
          </a>
          <div class="v-card soon" data-reveal="up" data-delay="120">
            <span class="soon-badge">به‌زودی</span>
            <img src="images/videoCover4.png" alt="">
            <div class="v-info">
              <h4>نمونه درس رایگان آموزش گرامر - گرامر زمان آینده استمراری</h4>
              <span class="v-link"><i class="bx bx-time-five"></i></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ======= Download Section ======= -->
    <section id="download">
      <div class="container">
        <div class="dl-panel" data-reveal="zoom">
          <div>
            <h3 class="dl-title" data-reveal="up">دانلود اپلیکیشن آناناس</h3>
            <p class="dl-desc" data-reveal="up" data-delay="100">با دانلود اپلیکیشن آناناس به دنیای یادگیری ویدیوهای آموزشی دسترسی پیدا کنید. از آموزش‌های مختلف، آزمون‌های IELTS و TOEFL تا مهارت‌های شغلی و تفریحی، همه در یک اپلیکیشن جامع برای شما فراهم شده است. هم اکنون دانلود کنید و تجربه‌ای جدید از یادگیری را آغاز کنید.</p>
            <div class="dl-list">
              <a class="dl-item" href="/app/ananas-v1.0.58.apk" data-reveal="left" data-delay="150">
                <span class="dl-arrow"><img src="/images/s_left_arrow.svg" alt=""></span>
                <h3>دانلود نسخه اندروید به صورت مستقیم برای کاربران داخل ایران</h3>
                <img class="dl-badge" src="/images/direct_download.svg" alt="دانلود مستقیم">
              </a>
              <a class="dl-item" href="https://play.google.com/store/apps/details?id=com.ananaslc.app.ananas2" target="_blank" rel="noopener" data-reveal="left" data-delay="230">
                <span class="dl-arrow"><img src="/images/s_left_arrow.svg" alt=""></span>
                <h3>دانلود نسخه اندروید از گوگل پلی برای کاربران خارج از ایران</h3>
                <img class="dl-badge" src="/images/googlePlayLogo.svg" alt="Google Play">
              </a>
              <a class="dl-item" href="https://sibapp.com/applications/Ananas?from=search" target="_blank" rel="noopener" data-reveal="left" data-delay="310">
                <span class="dl-arrow"><img src="/images/s_left_arrow.svg" alt=""></span>
                <h3>دانلود نسخه ios برای کاربران داخل ایران از طریق سیب اپ</h3>
                <img class="dl-badge" src="/images/sib_download.svg" alt="سیب اپ">
              </a>
              <a class="dl-item" href="https://apps.apple.com/us/app/ananas-lc/id6479347890" target="_blank" rel="noopener" data-reveal="left" data-delay="390">
                <span class="dl-arrow"><img src="/images/s_left_arrow.svg" alt=""></span>
                <h3>دانلود نسخه ios برای کاربران خارج از ایران از طریق App Store</h3>
                <img class="dl-badge" src="/images/appstore_download.svg" alt="App Store">
              </a>
            </div>
          </div>
          <div class="dl-visual" data-reveal="right" data-delay="200">
            <img class="phone p1" src="/images/download2.svg" alt="">
            <img class="phone p2" src="/images/download1.svg" alt="">
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- ======= Footer ======= -->
  <footer id="footer">
    <div id="contact"></div>
    <div class="ft-word">ANANAS</div>
    <div class="container">
      <div class="ft-top">
        <div class="ft-brand"><div data-pine="footer"></div><b>آناناس</b></div>
        <a class="ft-mail" href="mailto:support@ananaslc.com"><i class="bx bx-envelope"></i><span class="ltr">support@ananaslc.com</span></a>
      </div>
      <div class="footerS">
        <div class="clsf1">
          ایمیل: <a href="mailto:support@ananaslc.com">support@ananaslc.com</a>
        </div>
        <div class="clsf2">
          &copy; Copyright تمام حقوق اين وب‌سايت محفوظ است.
        </div>
        <div class="clsf3">
          <a href="https://ananaslc.com/privacy.html">Privacy and policy</a>
        </div>
      </div>
    </div>
  </footer>

  <a href="#hero" class="back-to-top scrollto" aria-label="بازگشت به بالا">
    <svg viewBox="0 0 54 54"><circle cx="27" cy="27" r="25" /></svg>
    <i class="bi bi-arrow-up-short"></i>
  </a>

  <script>
    (function () {
      var $ = function (s, c) { return (c || document).querySelector(s); };
      var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
      var fa = function (n) { return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; }); };
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
      var lite = document.documentElement.classList.contains('lite');

      /* ---- pineapples ---- */
      $$('[data-pine="hero"]').forEach(function (el) { el.outerHTML = window.pineSVG('hero-pine'); });
      $$('[data-pine="footer"]').forEach(function (el) { el.outerHTML = window.pineSVG('footer-pine'); });

      /* ---- loader ---- */
      var loader = $('#loader'), bar = $('.ld-bar i'), pct = $('.ld-pct');
      var p = 0, ready = false, finished = false;
      var MIN = reduce ? 300 : 3000;
      function markReady() {
        var wait = Math.max(0, MIN - (performance.now() - window.__t0));
        setTimeout(function () { ready = true; }, wait);
      }
      if (document.readyState === 'complete') markReady(); else window.addEventListener('load', markReady);
      setTimeout(function () { ready = true; }, 9000);

      function tick() {
        var target = ready ? 100 : 90;
        p += (target - p) * (ready ? 0.12 : 0.025);
        if (ready && p > 99.4) p = 100;
        bar.style.width = p + '%';
        pct.textContent = fa(Math.round(p)) + '٪';
        if (p < 100) requestAnimationFrame(tick); else finish();
      }
      requestAnimationFrame(tick);

      function finish() {
        if (finished) return; finished = true;
        setTimeout(function () {
          loader.classList.add('done');
          document.documentElement.classList.remove('is-loading');
          document.body.classList.add('loaded');
          startReveal();
          setTimeout(function () { loader.remove(); }, 1200);
        }, 250);
      }

      /* ---- reveal ---- */
      function startReveal() {
        var els = $$('[data-reveal]');
        els.forEach(function (el) { el.style.transitionDelay = (el.dataset.delay || 0) + 'ms'; });
        if (!('IntersectionObserver' in window)) { els.forEach(function (el) { el.classList.add('in'); }); return; }
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            if (e.isIntersecting) {
              e.target.classList.add('in');
              io.unobserve(e.target);
              setTimeout(function () { e.target.style.transitionDelay = ''; }, 1400 + (+e.target.dataset.delay || 0));
            }
          });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        els.forEach(function (el) { io.observe(el); });

        var cio = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            if (!e.isIntersecting) return;
            cio.unobserve(e.target);
            countUp(e.target);
          });
        }, { threshold: 0.6 });
        $$('[data-count]').forEach(function (el) { cio.observe(el); });
      }

      function countUp(el) {
        var end = +el.dataset.count, pre = el.dataset.prefix || '', dur = reduce ? 1 : 1800, t0 = performance.now();
        (function step(now) {
          var t = Math.min(1, (now - t0) / dur);
          var e = t === 1 ? 1 : 1 - Math.pow(2, -10 * t);
          el.textContent = fa(pre + Math.round(end * e));
          if (t < 1) requestAnimationFrame(step);
        })(t0);
      }

      /* ---- header / progress / back to top / parallax ---- */
      var header = $('#header'), prog = $('.scroll-progress'), btt = $('.back-to-top'), ring = $('.back-to-top circle');
      var speedEls = $$('[data-speed]');
      var ticking = false;
      function onScroll() {
        var y = window.scrollY, h = document.documentElement.scrollHeight - innerHeight;
        var r = h > 0 ? y / h : 0;
        header.classList.toggle('scrolled', y > 30);
        prog.style.transform = 'scaleX(' + r + ')';
        btt.classList.toggle('show', y > 500);
        ring.style.strokeDashoffset = 157 - 157 * r;
        if (!reduce && !lite) speedEls.forEach(function (el) {
          var rect = el.getBoundingClientRect();
          var mid = rect.top + rect.height / 2 - innerHeight / 2;
          el.style.translate = '0 ' + (mid * +el.dataset.speed).toFixed(1) + 'px';
        });
        ticking = false;
      }
      window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
      onScroll();

      /* ---- scrollspy ---- */
      var links = $$('.nav-link');
      var spy = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          if (!e.isIntersecting) return;
          var id = e.target.id === 'footer' ? 'contact' : e.target.id;
          links.forEach(function (a) { a.classList.toggle('active', a.getAttribute('href') === '#' + id); });
        });
      }, { rootMargin: '-45% 0px -50% 0px' });
      ['hero', 'about', 'portfolio', 'download', 'footer'].forEach(function (id) { var s = document.getElementById(id); if (s) spy.observe(s); });

      /* ---- mobile menu ---- */
      var toggle = $('.mobile-nav-toggle');
      function setMenu(open) {
        header.classList.toggle('open', open);
        toggle.innerHTML = open ? '<i class="bi bi-x-lg"></i>' : '<i class="bi bi-list"></i>';
      }
      toggle.addEventListener('click', function () { setMenu(!header.classList.contains('open')); });
      $('.nav-overlay').addEventListener('click', function () { setMenu(false); });
      $$('.navbar a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
      if (window.innerWidth > 992) $$('.mobile-only').forEach(function (li) { li.style.display = 'none'; });
      window.addEventListener('resize', function () {
        $$('.mobile-only').forEach(function (li) { li.style.display = window.innerWidth > 992 ? 'none' : ''; });
      });

      /* ---- pause animations of sections that are off screen ---- */
      var pauseIO = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) { e.target.classList.toggle('off', !e.isIntersecting); });
      }, { rootMargin: '100px 0px' });
      $$('#hero, #about, #features, #testimonials, .marquee, #portfolio, #download, #footer').forEach(function (el) { pauseIO.observe(el); });

      if (reduce || lite || !finePointer) return;

      /* ---- hero mouse parallax ---- */
      var hero = $('#hero'), depthEls = $$('[data-depth]', hero);
      hero.addEventListener('mousemove', function (e) {
        var x = e.clientX / innerWidth - .5, y = e.clientY / innerHeight - .5;
        depthEls.forEach(function (el) {
          var d = +el.dataset.depth;
          el.style.transform = 'translate(' + (x * d).toFixed(1) + 'px,' + (y * d).toFixed(1) + 'px)';
        });
      });
      hero.addEventListener('mouseleave', function () { depthEls.forEach(function (el) { el.style.transform = ''; }); });

      /* ---- tilt cards ---- */
      $$('.tilt').forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
          var r = card.getBoundingClientRect();
          var x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
          card.style.transform = 'translateY(-6px) rotateX(' + (-y * 8).toFixed(2) + 'deg) rotateY(' + (x * 8).toFixed(2) + 'deg)';
        });
        card.addEventListener('mouseleave', function () { card.style.transform = ''; });
      });

      /* ---- magnetic buttons ---- */
      $$('.magnetic').forEach(function (b) {
        b.addEventListener('mousemove', function (e) {
          var r = b.getBoundingClientRect();
          var x = e.clientX - r.left - r.width / 2, y = e.clientY - r.top - r.height / 2;
          b.style.transform = 'translate(' + (x * .25).toFixed(1) + 'px,' + (y * .35).toFixed(1) + 'px)';
        });
        b.addEventListener('mouseleave', function () { b.style.transform = ''; });
      });
    })();
  </script>

</body>

</html>
