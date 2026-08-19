<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Devrise Agency — Code that ships. Growth that compounds.</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,600;12..96,700;12..96,800&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{
    --ink:#0b0f1a;
    --surface:#131a2b;
    --surface-2:#1a2338;
    --stroke: rgba(243,241,234,0.09);
    --amber:#ffb020;
    --amber-soft: rgba(255,176,32,0.14);
    --teal:#4fd1c5;
    --teal-soft: rgba(79,209,197,0.14);
    --paper:#f3f1ea;
    --muted:#8b93a7;
    --muted-2:#5b6478;
    --radius: 16px;
    --maxw: 1180px;
  }

  *{box-sizing:border-box; margin:0; padding:0;}
  html{scroll-behavior:smooth;}
  body{
    background:var(--ink);
    color:var(--paper);
    font-family:'Inter', system-ui, sans-serif;
    font-size:16px;
    line-height:1.6;
    -webkit-font-smoothing:antialiased;
  }
  @media (prefers-reduced-motion: reduce){
    *{animation-duration:0.01ms !important; animation-iteration-count:1 !important; transition-duration:0.01ms !important;}
  }

  h1,h2,h3,h4{
    font-family:'Bricolage Grotesque', sans-serif;
    font-weight:700;
    letter-spacing:-0.02em;
    line-height:1.05;
  }
  .mono{
    font-family:'IBM Plex Mono', monospace;
    letter-spacing:0.02em;
  }
  a{color:inherit; text-decoration:none;}
  img{max-width:100%; display:block;}
  .wrap{max-width:var(--maxw); margin:0 auto; padding:0 32px;}
  section{position:relative;}

  ::selection{background:var(--amber); color:var(--ink);}
  :focus-visible{outline:2px solid var(--amber); outline-offset:3px; border-radius:4px;}

  /* ---------- Nav ---------- */
  header.nav{
    position:sticky; top:0; z-index:50;
    background:rgba(11,15,26,0.82);
    backdrop-filter:blur(10px);
    border-bottom:1px solid var(--stroke);
  }
  .nav-inner{
    display:flex; align-items:center; justify-content:space-between;
    padding:18px 32px; max-width:var(--maxw); margin:0 auto;
  }
  .logo{
    font-family:'Bricolage Grotesque', sans-serif;
    font-weight:800; font-size:1.25rem; letter-spacing:-0.02em;
    display:flex; align-items:center; gap:8px;
  }
  .logo .dot{color:var(--amber);}
  nav.links{display:flex; gap:32px; align-items:center;}
  nav.links a{
    font-size:0.92rem; color:var(--muted); font-weight:500;
    transition:color .2s ease;
  }
  nav.links a:hover{color:var(--paper);}
  .btn{
    display:inline-flex; align-items:center; gap:8px;
    padding:11px 22px; border-radius:999px;
    font-weight:600; font-size:0.92rem;
    transition:transform .2s ease, box-shadow .2s ease, background .2s ease;
    cursor:pointer; border:none;
  }
  .btn-primary{
    background:var(--amber); color:var(--ink);
  }
  .btn-primary:hover{transform:translateY(-2px); box-shadow:0 10px 24px -8px rgba(255,176,32,0.5);}
  .btn-ghost{
    background:transparent; color:var(--paper); border:1px solid var(--stroke);
  }
  .btn-ghost:hover{border-color:var(--teal); color:var(--teal);}

  /* ---------- Hero ---------- */
  .hero{padding:96px 0 60px; overflow:hidden;}
  .eyebrow{
    display:inline-flex; align-items:center; gap:10px;
    font-size:0.78rem; color:var(--teal);
    text-transform:uppercase; letter-spacing:0.14em;
    margin-bottom:22px;
  }
  .eyebrow::before{content:''; width:22px; height:1px; background:var(--teal);}
  .hero h1{
    font-size:clamp(2.4rem, 5.4vw, 4.6rem);
    max-width:16ch;
  }
  .hero h1 .accent{color:var(--amber);}
  .hero p.lead{
    margin-top:24px; max-width:46ch;
    color:var(--muted); font-size:1.08rem;
  }
  .hero-cta{display:flex; gap:14px; margin-top:36px; flex-wrap:wrap;}

  .hero-grid{
    display:grid; grid-template-columns:1.1fr 0.9fr; gap:48px; align-items:center;
  }

  /* signature graphic: ascending code-growth line */
  .signature{
    position:relative; height:360px;
    display:flex; align-items:center; justify-content:center;
  }
  .signature svg{width:100%; height:100%;}
  .growth-path{
    fill:none; stroke:url(#lineGrad); stroke-width:2.5;
    stroke-linecap:round;
    stroke-dasharray:900; stroke-dashoffset:900;
    animation:draw 2.2s ease forwards 0.3s;
  }
  @keyframes draw{ to{stroke-dashoffset:0;} }
  .node-glyph{
    font-family:'IBM Plex Mono', monospace; font-size:13px; font-weight:500;
    fill:var(--paper); opacity:0; animation:fadeIn .5s ease forwards;
  }
  .node-dot{fill:var(--amber); opacity:0; animation:fadeIn .5s ease forwards;}
  @keyframes fadeIn{ to{opacity:1;} }
  .metric-tag{
    position:absolute; font-family:'IBM Plex Mono', monospace; font-size:0.75rem;
    background:var(--surface); border:1px solid var(--stroke); border-radius:10px;
    padding:6px 10px; color:var(--muted); opacity:0; animation:fadeIn .6s ease forwards;
  }
  .metric-tag.t1{top:8%; right:6%; animation-delay:1.8s;}
  .metric-tag.t2{bottom:14%; left:2%; animation-delay:2.1s;}
  .metric-tag .up{color:var(--teal);}

  /* ---------- Stat bar ---------- */
  .stats{
    border-top:1px solid var(--stroke); border-bottom:1px solid var(--stroke);
    background:var(--surface);
  }
  .stats-inner{
    max-width:var(--maxw); margin:0 auto; padding:0 32px;
    display:grid; grid-template-columns:repeat(4, 1fr);
  }
  .stat{
    padding:34px 20px; border-right:1px solid var(--stroke);
  }
  .stat:last-child{border-right:none;}
  .stat .num{
    font-family:'Bricolage Grotesque', sans-serif; font-weight:800;
    font-size:2rem; color:var(--paper); display:flex; align-items:baseline; gap:4px;
  }
  .stat .num span{color:var(--amber); font-size:1.2rem;}
  .stat .label{
    margin-top:6px; font-size:0.82rem; color:var(--muted-2);
    text-transform:uppercase; letter-spacing:0.08em;
  }

  /* ---------- Section heading pattern ---------- */
  .section-head{max-width:640px; margin-bottom:56px;}
  .section-head .eyebrow{margin-bottom:14px;}
  .section-head h2{font-size:clamp(1.9rem, 3.4vw, 2.6rem);}
  .section-head p{color:var(--muted); margin-top:16px; font-size:1.02rem;}

  section.pad{padding:96px 0;}

  /* ---------- Services / pillars ---------- */
  .pillars{display:grid; grid-template-columns:1fr 1fr; gap:24px;}
  .pillar{
    background:var(--surface); border:1px solid var(--stroke); border-radius:var(--radius);
    padding:38px 34px; transition:border-color .25s ease, transform .25s ease;
  }
  .pillar:hover{transform:translateY(-4px);}
  .pillar.dev:hover{border-color:var(--teal);}
  .pillar.growth:hover{border-color:var(--amber);}
  .pillar .tag{
    display:inline-block; font-family:'IBM Plex Mono', monospace; font-size:0.72rem;
    padding:4px 10px; border-radius:6px; margin-bottom:20px;
  }
  .pillar.dev .tag{background:var(--teal-soft); color:var(--teal);}
  .pillar.growth .tag{background:var(--amber-soft); color:var(--amber);}
  .pillar h3{font-size:1.5rem; margin-bottom:14px;}
  .pillar p.desc{color:var(--muted); margin-bottom:24px; font-size:0.98rem;}
  .pillar ul{list-style:none;}
  .pillar li{
    display:flex; align-items:flex-start; gap:10px;
    padding:10px 0; border-top:1px solid var(--stroke);
    font-size:0.94rem; color:var(--paper);
  }
  .pillar li:first-child{border-top:none;}
  .pillar.dev li::before{content:'</>'; font-family:'IBM Plex Mono',monospace; color:var(--teal); font-size:0.78rem; flex-shrink:0; padding-top:2px;}
  .pillar.growth li::before{content:'↗'; color:var(--amber); flex-shrink:0; font-weight:700;}

  /* ---------- Process ---------- */
  .process{
    background:var(--surface); border-top:1px solid var(--stroke); border-bottom:1px solid var(--stroke);
  }
  .process-grid{
    display:grid; grid-template-columns:repeat(4,1fr); gap:1px;
    background:var(--stroke); border:1px solid var(--stroke); border-radius:var(--radius); overflow:hidden;
  }
  .step{
    background:var(--ink); padding:34px 26px; min-height:210px;
    display:flex; flex-direction:column; justify-content:space-between;
  }
  .step .idx{
    font-family:'IBM Plex Mono', monospace; color:var(--muted-2); font-size:0.85rem;
  }
  .step h4{font-size:1.15rem; margin-top:38px;}
  .step p{color:var(--muted); font-size:0.88rem; margin-top:10px;}

  /* ---------- Founder ---------- */
  .founder{
    background:var(--surface); border:1px solid var(--stroke); border-radius:var(--radius);
    padding:50px; display:grid; grid-template-columns:220px 1fr; gap:44px; align-items:center;
    position:relative; overflow:hidden;
  }
  .founder::before{
    content:''; position:absolute; top:-40%; right:-10%; width:280px; height:280px;
    background:radial-gradient(circle, var(--amber-soft), transparent 70%);
    pointer-events:none;
  }
  .founder-photo{
    width:220px; height:220px; border-radius:14px; overflow:hidden;
    background:var(--surface-2); border:1px solid var(--stroke);
    display:flex; align-items:center; justify-content:center;
    font-family:'IBM Plex Mono', monospace; color:var(--muted-2); font-size:0.78rem; text-align:center;
    position:relative; z-index:1;
  }
  .founder-photo img{width:100%; height:100%; object-fit:cover;}
  .founder-body{position:relative; z-index:1;}
  .founder-body .tag{
    font-family:'IBM Plex Mono', monospace; font-size:0.72rem; color:var(--amber);
    text-transform:uppercase; letter-spacing:0.12em; margin-bottom:16px; display:block;
  }
  .founder-body blockquote{
    font-family:'Bricolage Grotesque', sans-serif; font-size:1.35rem; font-weight:500;
    line-height:1.4; max-width:52ch; color:var(--paper);
  }
  .founder-signoff{margin-top:22px; display:flex; align-items:center; gap:14px;}
  .founder-signoff .name{font-weight:600; font-size:1rem;}
  .founder-signoff .role{color:var(--muted); font-size:0.86rem;}

  /* ---------- Work ---------- */
  .work-grid{display:grid; grid-template-columns:repeat(3,1fr); gap:24px;}
  .work-card{
    border:1px solid var(--stroke); border-radius:var(--radius); overflow:hidden;
    background:var(--surface); transition:transform .25s ease, border-color .25s ease;
  }
  .work-card:hover{transform:translateY(-4px); border-color:var(--teal);}
  .work-thumb{
    height:170px; background:linear-gradient(135deg, var(--surface-2), var(--ink));
    display:flex; align-items:center; justify-content:center;
    font-family:'IBM Plex Mono', monospace; color:var(--muted-2); font-size:0.78rem;
    border-bottom:1px solid var(--stroke);
  }
  .work-body{padding:22px 24px;}
  .work-body .cat{font-family:'IBM Plex Mono', monospace; font-size:0.72rem; color:var(--teal); text-transform:uppercase; letter-spacing:0.08em;}
  .work-body h4{margin-top:10px; font-size:1.1rem;}
  .work-body p{margin-top:8px; color:var(--muted); font-size:0.88rem;}

  /* ---------- Testimonials ---------- */
  .testi-grid{display:grid; grid-template-columns:repeat(3,1fr); gap:24px;}
  .testi{
    background:var(--surface); border:1px solid var(--stroke); border-radius:var(--radius);
    padding:28px 26px;
  }
  .testi p{font-size:0.98rem; color:var(--paper);}
  .testi .who{margin-top:18px; display:flex; flex-direction:column; font-size:0.85rem;}
  .testi .who .n{font-weight:600;}
  .testi .who .r{color:var(--muted-2);}

  /* ---------- CTA ---------- */
  .cta-band{
    background:linear-gradient(120deg, var(--surface), var(--surface-2));
    border:1px solid var(--stroke); border-radius:var(--radius);
    padding:64px 60px; display:flex; align-items:center; justify-content:space-between; gap:40px;
  }
  .cta-band h2{font-size:clamp(1.8rem, 3vw, 2.3rem); max-width:16ch;}
  .cta-band p{color:var(--muted); margin-top:10px;}

  /* ---------- Contact ---------- */
  .contact-grid{display:grid; grid-template-columns:1fr 1fr; gap:56px;}
  .contact-info h3{font-size:1.6rem; margin-bottom:16px;}
  .contact-info p{color:var(--muted); max-width:42ch;}
  .contact-list{margin-top:30px; display:flex; flex-direction:column; gap:16px;}
  .contact-list .row{display:flex; gap:14px; align-items:center; font-size:0.94rem;}
  .contact-list .ic{
    width:34px; height:34px; border-radius:8px; background:var(--surface-2);
    display:flex; align-items:center; justify-content:center; color:var(--amber);
    font-family:'IBM Plex Mono', monospace; font-size:0.85rem; flex-shrink:0;
  }
  .social-row{display:flex; gap:10px; margin-top:28px;}
  .social-row a{
    width:38px; height:38px; border-radius:9px; border:1px solid var(--stroke);
    display:flex; align-items:center; justify-content:center; font-size:0.8rem;
    color:var(--muted); transition:all .2s ease;
  }
  .social-row a:hover{border-color:var(--teal); color:var(--teal);}

  form.contact-form{
    background:var(--surface); border:1px solid var(--stroke); border-radius:var(--radius);
    padding:34px; display:flex; flex-direction:column; gap:16px;
  }
  .field{display:flex; flex-direction:column; gap:8px;}
  .field label{font-size:0.8rem; color:var(--muted); font-family:'IBM Plex Mono', monospace;}
  .field input, .field textarea, .field select{
    background:var(--ink); border:1px solid var(--stroke); border-radius:10px;
    padding:12px 14px; color:var(--paper); font-family:'Inter', sans-serif; font-size:0.94rem;
    transition:border-color .2s ease;
  }
  .field input:focus, .field textarea:focus, .field select:focus{border-color:var(--amber); outline:none;}
  .field textarea{resize:vertical; min-height:100px;}
  .row2{display:grid; grid-template-columns:1fr 1fr; gap:16px;}
  form.contact-form .btn{margin-top:6px; justify-content:center;}

  /* ---------- Directors ---------- */
  .directors{
    background:var(--surface); border-top:1px solid var(--stroke); border-bottom:1px solid var(--stroke);
  }
  .director-grid{display:grid; grid-template-columns:repeat(2, 1fr); gap:24px;}
  .director-card{
    background:var(--ink); border:1px solid var(--stroke); border-radius:var(--radius);
    padding:32px; display:flex; flex-direction:column; gap:20px;
    transition:border-color .25s ease, transform .25s ease;
  }
  .director-card:hover{transform:translateY(-4px); border-color:var(--amber);}
  .director-top{display:flex; align-items:center; gap:18px;}
  .director-photo{
    width:84px; height:84px; border-radius:50%; overflow:hidden; flex-shrink:0;
    background:var(--surface-2); border:1px solid var(--stroke);
    display:flex; align-items:center; justify-content:center;
    font-family:'IBM Plex Mono', monospace; color:var(--muted-2); font-size:0.62rem; text-align:center; line-height:1.3;
  }
  .director-photo img{width:100%; height:100%; object-fit:cover;}
  .director-name{font-family:'Bricolage Grotesque', sans-serif; font-weight:700; font-size:1.08rem;}
  .director-role{font-family:'IBM Plex Mono', monospace; font-size:0.74rem; color:var(--amber); margin-top:4px;}
  .director-card blockquote{color:var(--muted); font-size:0.95rem; line-height:1.55;}
  .director-card blockquote::before{content:'"'; color:var(--amber); font-family:'Bricolage Grotesque', sans-serif; font-size:1.4rem;}

  /* ---------- Footer ---------- */
  footer{border-top:1px solid var(--stroke); padding:36px 0;}
  .footer-inner{display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;}
  .footer-inner .mono{color:var(--muted-2); font-size:0.82rem;}
  .footer-links{display:flex; gap:22px;}
  .footer-links a{color:var(--muted); font-size:0.85rem;}
  .footer-links a:hover{color:var(--paper);}

  /* ---------- Responsive ---------- */
  @media (max-width:980px){
    .hero-grid{grid-template-columns:1fr;}
    .signature{height:260px; order:-1;}
    .stats-inner{grid-template-columns:repeat(2,1fr);}
    .stat:nth-child(2){border-right:none;}
    .stat{border-bottom:1px solid var(--stroke);}
    .pillars{grid-template-columns:1fr;}
    .process-grid{grid-template-columns:1fr 1fr;}
    .founder{grid-template-columns:1fr; text-align:left;}
    .founder-photo{width:140px; height:140px;}
    .work-grid{grid-template-columns:1fr;}
    .testi-grid{grid-template-columns:1fr;}
    .cta-band{flex-direction:column; align-items:flex-start; padding:44px 32px;}
    .contact-grid{grid-template-columns:1fr;}
  }
  @media (max-width:640px){
    nav.links{display:none;}
    .wrap{padding:0 20px;}
    .row2{grid-template-columns:1fr;}
    .process-grid{grid-template-columns:1fr;}
  }


  /* Inquiry Success Message */
.inquiry-success {
    width: 100%;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 18px;
    margin-bottom: 22px;

    background: linear-gradient(
        135deg,
        #ecfdf5,
        #d1fae5
    );

    border: 1px solid #86efac;
    border-left: 5px solid #16a34a;
    border-radius: 12px;

    color: #166534;

    box-shadow: 0 8px 24px rgba(22, 163, 74, 0.10);

    animation: successSlide 0.4s ease-out;
}

.success-icon {
    width: 38px;
    height: 38px;
    min-width: 38px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #16a34a;
    color: #ffffff;

    border-radius: 50%;

    font-size: 21px;
    font-weight: 700;
}

.success-content {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.success-content strong {
    font-size: 16px;
    font-weight: 700;
    line-height: 1.4;
}

.success-content span {
    font-size: 14px;
    font-weight: 500;
    color: #15803d;
    line-height: 1.5;
}

@keyframes successSlide {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>
<body>

<header class="nav">
  <div class="nav-inner">
    <div class="logo">devrise<span class="dot">.</span></div>
    <nav class="links">
      <a href="#services">Services</a>
      <a href="#process">Process</a>
      <a href="#work">Work</a>
      <a href="#founder">About</a>
      <a href="#directors">Directors</a>
      <a href="#contact">Contact</a>
    </nav>
    <a href="#contact" class="btn btn-primary">Start a project</a>
  </div>
</header>

<!-- ---------------- HERO ---------------- -->
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <div class="eyebrow">Web Development × Social Growth</div>
      <h1>Code that ships.<br>Growth that <span class="accent">compounds</span>.</h1>
      <p class="lead">Devrise builds fast, conversion-ready websites and runs the social presence that fills them with people — one team, two disciplines, one line of accountability.</p>
      <div class="hero-cta">
        <a href="#contact" class="btn btn-primary">Start a project →</a>
        <a href="#work" class="btn btn-ghost">See our work</a>
      </div>
    </div>

    <div class="signature">
      <svg viewBox="0 0 420 320" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="lineGrad" x1="0" y1="1" x2="1" y2="0">
            <stop offset="0%" stop-color="#4fd1c5"/>
            <stop offset="100%" stop-color="#ffb020"/>
          </linearGradient>
        </defs>
        <path class="growth-path" d="M10,280 C 70,270 90,230 130,215 C 170,200 190,150 230,130 C 270,110 290,70 330,55 C 355,46 375,40 410,20"/>
        <g>
          <circle class="node-dot" cx="10" cy="280" r="4" style="animation-delay:.4s"/>
          <circle class="node-dot" cx="130" cy="215" r="4" style="animation-delay:.9s"/>
          <circle class="node-dot" cx="230" cy="130" r="4" style="animation-delay:1.4s"/>
          <circle class="node-dot" cx="330" cy="55" r="4" style="animation-delay:1.8s"/>
          <circle class="node-dot" cx="410" cy="20" r="5" style="animation-delay:2.2s; fill:#ffb020"/>
        </g>
        <text class="node-glyph" x="112" y="205" style="animation-delay:1s">&lt;/&gt;</text>
        <text class="node-glyph" x="212" y="120" style="animation-delay:1.5s">&lt;/&gt;</text>
        <text class="node-glyph" x="312" y="45" style="animation-delay:1.9s">&lt;/&gt;</text>
      </svg>
      <div class="metric-tag t1">followers <span class="up">↑ 214%</span></div>
      <div class="metric-tag t2">build.deploy <span class="up">✓</span></div>
    </div>
  </div>
</section>

<!-- ---------------- STATS ---------------- -->
<section class="stats">
  <div class="stats-inner">
    <div class="stat"><div class="num">42<span>+</span></div><div class="label">Sites shipped</div></div>
    <div class="stat"><div class="num">3.1<span>x</span></div><div class="label">Avg. follower growth</div></div>
    <div class="stat"><div class="num">18</div><div class="label">Brands under active growth</div></div>
    <div class="stat"><div class="num">96<span>%</span></div><div class="label">Client retention</div></div>
  </div>
</section>

<!-- ---------------- SERVICES ---------------- -->
<section class="pad" id="services">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">What we do</div>
      <h2>Two disciplines. One accountable team.</h2>
      <p>Most agencies hand you off between a dev shop and a marketing shop. Devrise builds the site and the audience that fills it, under one roof, with one person who owns the outcome.</p>
    </div>

    <div class="pillars">
      <div class="pillar dev">
        <span class="tag mono">01 — BUILD</span>
        <h3>Web Development</h3>
        <p class="desc">Fast, maintainable websites and web apps — built to convert, not just to look good in a screenshot.</p>
        <ul>
          <li>Custom sites &amp; web apps (Laravel, React)</li>
          <li>E-commerce &amp; booking flows</li>
          <li>Performance, SEO &amp; Core Web Vitals</li>
          <li>Ongoing maintenance &amp; support</li>
        </ul>
      </div>
      <div class="pillar growth">
        <span class="tag mono">02 — GROW</span>
        <h3>Social Media Growth</h3>
        <p class="desc">Audience-building that's measured in customers, not just likes — content, community, and paid working together.</p>
        <ul>
          <li>Content strategy &amp; production</li>
          <li>Organic + paid growth campaigns</li>
          <li>Community &amp; DM management</li>
          <li>Monthly reporting, tied to revenue</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ---------------- PROCESS ---------------- -->
<section class="process" id="process">
  <div class="wrap pad">
    <div class="section-head">
      <div class="eyebrow">How a project runs</div>
      <h2>From brief to compounding growth</h2>
    </div>
    <div class="process-grid">
      <div class="step">
        <span class="idx mono">01</span>
        <div>
          <h4>Discover</h4>
          <p>We map your audience, offer, and current numbers before touching a single pixel.</p>
        </div>
      </div>
      <div class="step">
        <span class="idx mono">02</span>
        <div>
          <h4>Design &amp; build</h4>
          <p>A site that's fast, on-brand, and built to hand straight to the growth team.</p>
        </div>
      </div>
      <div class="step">
        <span class="idx mono">03</span>
        <div>
          <h4>Launch</h4>
          <p>Site goes live, tracking goes in, and social channels start publishing on day one.</p>
        </div>
      </div>
      <div class="step">
        <span class="idx mono">04</span>
        <div>
          <h4>Grow &amp; iterate</h4>
          <p>Monthly reporting drives what we build and post next — nothing runs on guesswork.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ---------------- FOUNDER ---------------- -->
<section class="pad" id="founder">
  <div class="wrap">
    <div class="founder">
      <div class="founder-photo">
        <!-- Replace this div's content with: <img src="your-photo.jpg" alt="Founder name"> -->
        <img src="{{ asset('front-assets/images/founderimg19yes.png') }}" class="img-fluid" alt="User">

        {{-- Your photo here<br>(recommended 560×500px) --}}
      </div>
      <div class="founder-body">
        <span class="tag">From the founder</span>
        <blockquote>"We started Devrise because we kept seeing the same gap — great websites with no one visiting them, and growing audiences with nowhere good to land. We build both halves, on purpose."</blockquote>
        <div class="founder-signoff">
          <div>
            <div class="name">Er - Manish Yadav</div>
            <div class="role">Founder &amp; Lead Developer, Devrise Agency</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ---------------- DIRECTORS ---------------- -->
<section class="directors" id="directors">
  <div class="wrap pad">
    <div class="section-head">
      <div class="eyebrow">Leadership</div>
      <h2>A message from our directors</h2>
      <p>The people setting direction for how Devrise builds and grows client businesses, day to day.</p>
    </div>

    <div class="director-grid">
      <div class="director-card">
        <div class="director-top">
          <div class="director-photo">
            <!-- Replace with: <img src="director-1.jpg" alt="Director name"> -->
            <img src="{{ asset('front-assets/images/nikunj-kushwahimg19.png') }}" class="img-fluid" alt="User">
            {{-- Photo<br>300×300px --}}
          </div>
          <div>
            <div class="director-name">Nikunj Kushwah</div>
            <div class="director-role">Director, Web Development</div>
          </div>
        </div>
        <blockquote>Every project starts with one question — does this actually make it easier for the client's customer to say yes. Everything we build gets measured against that.</blockquote>
      </div>

      <div class="director-card">
        <div class="director-top">
          <div class="director-photo">
            <!-- Replace with: <img src="director-2.jpg" alt="Director name"> -->
            Photo<br>300×300px
          </div>
          <div>
            <div class="director-name">Aarti Bisht</div>
            <div class="director-role">Director, Growth &amp; Social</div>
          </div>
        </div>
        <blockquote>Growth that doesn't show up in revenue isn't growth, it's noise. We report on what actually moves the business, every single month.</blockquote>
      </div>
    </div>
  </div>
</section>

<!-- ---------------- WORK ---------------- -->
<section class="pad" id="work">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">Selected work</div>
      <h2>Recent builds &amp; growth runs</h2>
    </div>
    <div class="work-grid">
      <div class="work-card">
        <div class="work-thumb">project-01.png</div>
        <div class="work-body">
          <div class="cat">Web · D2C</div>
          <h4>Storefront rebuild</h4>
          <p>Full redesign + checkout overhaul, cutting load time by 61%.</p>
        </div>
      </div>
      <div class="work-card">
        <div class="work-thumb">project-02.png</div>
        <div class="work-body">
          <div class="cat">Growth · Hospitality</div>
          <h4>Instagram &amp; content system</h4>
          <p>0 to 40K followers in 8 months with a repeatable content engine.</p>
        </div>
      </div>
      <div class="work-card">
        <div class="work-thumb">project-03.png</div>
        <div class="work-body">
          <div class="cat">Web · SaaS</div>
          <h4>Marketing site + booking app</h4>
          <p>Laravel booking flow shipped alongside a new brand site.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ---------------- TESTIMONIALS ---------------- -->
<section class="pad">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">What clients say</div>
      <h2>Trusted by teams who need both halves done well</h2>
    </div>
    <div class="testi-grid">
      <div class="testi">
        <p>"Devrise rebuilt our site and grew our Instagram in the same quarter — the two teams actually talked to each other, which never happened with our old vendors."</p>
        <div class="who"><span class="n">Client Name</span><span class="r">Founder, Brand Name</span></div>
      </div>
      <div class="testi">
        <p>"Our booking page finally converts. Load times dropped and bounce rate followed."</p>
        <div class="who"><span class="n">Client Name</span><span class="r">Operations Lead, Company</span></div>
      </div>
      <div class="testi">
        <p>"Reporting every month, tied to actual leads — not vanity metrics. First agency that's done that for us."</p>
        <div class="who"><span class="n">Client Name</span><span class="r">Marketing Manager, Company</span></div>
      </div>
    </div>
  </div>
</section>

<!-- ---------------- CTA ---------------- -->
<section class="pad">
  <div class="wrap">
    <div class="cta-band">
      <div>
        <h2>Ready to build the site and the audience?</h2>
        <p>Tell us about your project — we usually reply within a day.</p>
      </div>
      <a href="#contact" class="btn btn-primary">Get in touch →</a>
    </div>
  </div>
</section>

<!-- ---------------- CONTACT ---------------- -->
<section class="pad" id="contact">  
  <div class="wrap contact-grid">  
 
    <div class="contact-info">  
      <h3>Let's talk about your project</h3>  
 
      <p> 
        Whether you need a new site, a growth engine for your socials, or both — tell us where you're starting from. 
      </p>  
 
      <div class="contact-list">  
        <div class="row"> 
          <span class="ic">@</span> manishkumar.dev26@gmail.com 
        </div>  
 
        <div class="row"> 
          <span class="ic">#</span> +91 96501 41194 ,+91 7510046622  
        </div>  
 
        <div class="row"> 
          <span class="ic">•</span> Remote-first · India 
        </div>
        
        <div class="row"> 
          <span class="ic">•</span> Location- Ground Floor, Plot No. 21 & 21A, Sector 142, Noida, Uttar Pradesh 201304 
        </div>  
      </div>  
 
      <div class="social-row">  
        <a href="#" aria-label="Instagram">IG</a>  
        <a href="#" aria-label="LinkedIn">IN</a>  
        <a href="#" aria-label="X / Twitter">X</a>  
      </div>  
    </div>  
 
 
    <!-- Contact Form --> 
    <form  
        action="{{ route('inquiry.store') }}"  
        method="POST"  
        class="contact-form" 
    >  
 
      @csrf
    {{-- SUCCESS MESSAGE --}}
    @if(session('success')) 
        <div class="inquiry-success"> 
            <div class="success-icon">✓</div> 

            <div class="success-content"> 
                <strong>Message Sent Successfully!</strong> 
                <span>{{ session('success') }}</span> 
            </div> 
        </div> 
    @endif
      {{-- SUCCESS MESSAGE --}}
      {{-- @if(session('success'))
          <div class="inquiry-success">
              <div class="success-icon">✓</div>

              <div class="success-content">
                  <strong>Message Sent Successfully!</strong>
                  <span>{{ session('success') }}</span>
              </div>
          </div>
      @endif --}}
 
      <div class="row2">  
 
        <div class="field">  
          <label for="name">Name</label>  
 
          <input  
              type="text"  
              id="name"  
              name="name"  
              value="{{ old('name') }}" 
              required 
          > 
 
          @error('name') 
              <small>{{ $message }}</small> 
          @enderror 
        </div>  
 
 
        <div class="field">  
          <label for="email">Email</label>  
 
          <input  
              type="email"  
              id="email"  
              name="email"  
              value="{{ old('email') }}" 
              required 
          > 
 
          @error('email') 
              <small>{{ $message }}</small> 
          @enderror 
        </div>  
 
      </div>  
 
 
      <div class="field">  
        <label for="need">What do you need?</label>  
 
        <select id="need" name="need">  
          <option value="Web development">Web development</option>  
          <option value="Social media growth">Social media growth</option>  
          <option value="Both">Both</option>  
        </select>  
 
        @error('need') 
            <small>{{ $message }}</small> 
        @enderror 
      </div>  
 
 
      <div class="field">  
        <label for="message">Project details</label>  
 
        <textarea  
            id="message"  
            name="message"  
            required 
        >{{ old('message') }}</textarea> 
 
        @error('message') 
            <small>{{ $message }}</small> 
        @enderror 
      </div>  
 
 
      <button type="submit" class="btn btn-primary"> 
        Send message → 
      </button>  
 
    </form> 
 
  </div>  
</section>

<footer>
  <div class="wrap footer-inner">
    <div class="mono">© 2026 Devrise Agency</div>
    <div class="footer-links">
      <a href="#services">Services</a>
      <a href="#work">Work</a>
      <a href="#contact">Contact</a>
    </div>
  </div>
</footer>

</body>
</html>