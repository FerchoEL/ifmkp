<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="Content-Type" content="text/html;">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie-edge">
  <title>e-IFM | Verificaciones físico-mecánicas</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <style>
    :root{
      --ink:#303336;
      --fog:#838b96;
      --ash:#55606e;
      --mist:#f2f5f7;
      --paper:#ffffff;
      --hairline:#dfe3e8;
      --blue:#2576eb;
      --blue-soft:#5c9cf5;
      --success:#2f9e5c;
      --warning:#d6a200;
      --danger:#d45b57;
      --muted-chip:#eaf2ff;
      --shadow:0 2px 8px rgba(0,0,0,.10), 0 0 2px rgba(0,0,0,.08);
      --shadow-soft:0 10px 24px rgba(0,0,0,.08), 0 2px 4px rgba(0,0,0,.05);
      --radius:18px;
    }
    *, *:before, *:after{
      box-sizing:border-box;
    }
    html,body{
      background:var(--mist);
      color:var(--ink);
      font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text","SF Pro Display","Segoe UI",Roboto,Helvetica,Arial,sans-serif;
      min-height:100%;
    }
    body{overflow-x:hidden;}
    a{color:var(--blue);}
    a:hover{color:#1a5fb8; text-decoration:none;}
    .page{
      max-width:1180px;
      margin:0 auto;
      padding:18px 18px 56px;
    }
    .topbar{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:20px;
      padding:8px 0 24px;
    }
    .brand{
      display:flex;
      align-items:center;
      gap:12px;
      color:var(--ink);
      font-weight:700;
      font-size:18px;
      letter-spacing:-.01em;
    }
    .brand-mark{
      width:34px;
      height:34px;
      border-radius:10px;
      background:linear-gradient(145deg,#4f91fb,#2576eb);
      box-shadow:var(--shadow);
      position:relative;
      flex:none;
    }
    .brand-mark:after{
      content:"";
      position:absolute;
      left:10px;
      top:8px;
      width:12px;
      height:7px;
      border-left:3px solid #fff;
      border-bottom:3px solid #fff;
      transform:rotate(-45deg);
    }
    .navlinks{
      display:flex;
      flex-wrap:wrap;
      justify-content:flex-end;
      gap:18px;
      color:var(--ash);
      font-size:15px;
      align-items:center;
    }
    .navlinks a{color:var(--ash);}
    .navlinks .login-link{
      color:var(--blue);
      font-weight:600;
    }
    .hero{
      display:grid;
      grid-template-columns:1fr 1.05fr;
      gap:28px;
      align-items:center;
      padding:26px 0 30px;
    }
    .hero-copy{
      padding:14px 0;
    }
    .eyebrow{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:7px 12px;
      border-radius:9999px;
      background:#eaf2ff;
      color:var(--blue);
      font-size:13px;
      font-weight:600;
      margin-bottom:16px;
    }
    h1{
      margin:0;
      color:var(--ink);
      font-size:46px;
      line-height:1.08;
      font-weight:800;
      letter-spacing:-.03em;
    }
    .subtitle{
      margin:18px 0 0;
      max-width:620px;
      font-size:18px;
      line-height:1.65;
      color:var(--fog);
    }
    .cta-row{
      margin-top:26px;
      display:flex;
      flex-wrap:wrap;
      gap:12px;
      align-items:center;
    }
    .btn-blue{
      background:var(--blue);
      border:1px solid var(--blue);
      color:#fff;
      border-radius:8px;
      padding:11px 18px;
      font-weight:600;
      box-shadow:0 1px 0 rgba(0,0,0,.04);
    }
    .btn-blue:hover{background:#1f65cb; border-color:#1f65cb; color:#fff;}
    .btn-ghost{
      background:#fff;
      color:var(--blue);
      border:1px solid var(--hairline);
      border-radius:8px;
      padding:11px 18px;
      font-weight:600;
    }
    .btn-ghost:hover{background:#f8fbff; color:#1a5fb8;}
    .hero-visual{
      position:relative;
      min-height:620px;
    }
    .mockup{
      background:var(--paper);
      border-radius:var(--radius);
      box-shadow:var(--shadow-soft);
      border:1px solid rgba(223,227,232,.65);
      overflow:hidden;
      position:absolute;
      will-change:transform;
    }
    .mockup.small{width:305px; height:220px;}
    .mockup.medium{width:355px; height:255px;}
    .mockup.large{width:470px; height:320px;}
    .mockup.tiny{width:250px; height:180px;}
    .mockup .frame{
      height:100%;
      background:linear-gradient(180deg,#fff 0%,#fcfdff 100%);
      padding:18px;
    }
    .mockup .titlebar{
      display:flex;
      align-items:center;
      justify-content:space-between;
      margin-bottom:14px;
    }
    .mockup .title{
      font-size:14px;
      font-weight:700;
      color:var(--ink);
    }
    .dots{
      display:flex;
      gap:6px;
    }
    .dots span{
      width:8px; height:8px; border-radius:50%;
      background:#dfe3e8;
    }
    .dots span:nth-child(1){background:#d45b57;}
    .dots span:nth-child(2){background:#d6a200;}
    .dots span:nth-child(3){background:#2f9e5c;}
    .metric-row{display:grid; grid-template-columns:repeat(3,1fr); gap:10px;}
    .metric{
      background:#f8fbff;
      border:1px solid #e6eef9;
      border-radius:14px;
      padding:12px 12px 10px;
    }
    .metric .num{font-size:20px; font-weight:800; color:var(--ink); line-height:1;}
    .metric .label{font-size:12px; color:var(--fog); margin-top:6px;}
    .mini-chart{
      display:flex;
      align-items:flex-end;
      gap:8px;
      height:84px;
      padding-top:8px;
    }
    .mini-chart .bar{
      flex:1;
      border-radius:10px 10px 4px 4px;
      background:linear-gradient(180deg,#67a4f8,#2576eb);
      opacity:.95;
    }
    .mini-chart .bar.alt{background:linear-gradient(180deg,#9db5d6,#6b7f97);}
    .mini-chart .bar.soft{background:linear-gradient(180deg,#8bd2a8,#2f9e5c);}
    .map-grid{
      position:relative;
      height:148px;
      border-radius:14px;
      background:
        linear-gradient(90deg, rgba(223,227,232,.72) 1px, transparent 1px) 0 0/28px 28px,
        linear-gradient(rgba(223,227,232,.72) 1px, transparent 1px) 0 0/28px 28px,
        linear-gradient(180deg,#fbfdff,#f4f7fb);
      border:1px solid #e5ebf2;
      overflow:hidden;
    }
    .map-grid:before,
    .map-grid:after{
      content:"";
      position:absolute;
      border-radius:9999px;
      background:rgba(37,118,235,.09);
    }
    .map-grid:before{width:180px; height:180px; right:-48px; top:-58px;}
    .map-grid:after{width:110px; height:110px; left:-20px; bottom:-40px;}
    .pin{
      position:absolute;
      left:54%;
      top:44%;
      width:18px;
      height:18px;
      border-radius:50%;
      background:var(--blue);
      box-shadow:0 0 0 8px rgba(37,118,235,.14);
      transform:translate(-50%,-50%);
    }
    .pin:after{
      content:"";
      position:absolute;
      left:50%;
      top:16px;
      width:0;height:0;
      border-left:7px solid transparent;
      border-right:7px solid transparent;
      border-top:12px solid var(--blue);
      transform:translateX(-50%);
      filter:drop-shadow(0 1px 0 rgba(0,0,0,.06));
    }
    .map-chip{
      position:absolute;
      left:16px;
      bottom:16px;
      background:rgba(255,255,255,.92);
      color:var(--ash);
      border:1px solid var(--hairline);
      border-radius:9999px;
      padding:7px 10px;
      font-size:12px;
      box-shadow:0 2px 8px rgba(0,0,0,.05);
    }
    .hero-metric{
      display:grid;
      grid-template-columns:repeat(3,1fr);
      gap:10px;
      margin-top:14px;
    }
    .hero-metric .box{
      background:#fff;
      border:1px solid var(--hairline);
      border-radius:14px;
      padding:12px;
    }
    .hero-metric .num{font-size:19px; font-weight:800; color:var(--ink);}
    .hero-metric .text{font-size:12px; color:var(--fog); margin-top:3px;}
    .stack-1{right:16px; top:18px; transform:rotate(2.4deg);}
    .stack-2{left:28px; top:128px; transform:rotate(-3deg);}
    .stack-3{right:72px; top:248px; transform:rotate(1.7deg);}
    .stack-4{left:112px; top:344px; transform:rotate(-1.8deg);}
    .section{padding:18px 0 20px;}
    .panel{
      background:var(--paper);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
      border:1px solid rgba(223,227,232,.7);
      padding:26px;
    }
    .section-title{
      margin:0 0 10px;
      color:var(--ink);
      font-size:24px;
      line-height:1.2;
      font-weight:800;
      letter-spacing:-.02em;
    }
    .section-text{
      margin:0;
      color:var(--fog);
      font-size:16px;
      line-height:1.65;
      max-width:820px;
    }
    .stats-grid{
      display:grid;
      grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
      gap:14px;
      margin-top:18px;
      align-items:stretch;
    }
    .stat{
      background:#fff;
      border:1px solid var(--hairline);
      border-radius:18px;
      padding:20px 18px;
      box-shadow:0 1px 0 rgba(0,0,0,.02);
      min-height:168px;
      min-width:0;
      width:100%;
      display:flex;
      flex-direction:column;
      justify-content:flex-start;
      gap:12px;
      overflow:visible;
    }
    .stat .big{
      font-size:28px;
      line-height:1;
      font-weight:800;
      color:var(--ink);
      letter-spacing:-.03em;
      flex:none;
    }
    .stat .stat-label{
      display:block;
      width:100%;
      color:var(--blue-soft);
      margin:0;
      padding:0;
      font-size:14px;
      line-height:1.45;
      font-weight:600;
      text-align:left;
      white-space:normal;
      overflow-wrap:break-word;
      word-break:normal;
      flex:1;
    }
    .stat .sub{
      margin-top:auto;
      color:var(--ash);
      font-size:12px;
      font-weight:700;
      display:inline-flex;
      align-self:flex-start;
      align-items:center;
      max-width:100%;
      padding:7px 11px;
      border-radius:9999px;
      background:#f5f8fc;
      border:1px solid #e6eef9;
      line-height:1.1;
      white-space:normal;
      overflow-wrap:break-word;
      word-break:normal;
    }
    .layout-2{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:18px;
      align-items:start;
    }
    .form-mock{
      background:#fff;
      border:1px solid var(--hairline);
      border-radius:18px;
      box-shadow:var(--shadow);
      padding:20px;
    }
    .field-row{display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-top:14px;}
    .field{
      background:#f8fbff;
      border:1px solid #e5ecf5;
      border-radius:12px;
      padding:12px 12px 10px;
    }
    .field .k{font-size:12px; color:var(--fog); text-transform:uppercase; letter-spacing:.03em;}
    .field .v{margin-top:6px; font-size:15px; font-weight:700; color:var(--ink);}
    .result-card{
      margin-top:14px;
      background:#fff;
      border:1px solid var(--hairline);
      border-radius:18px;
      box-shadow:var(--shadow);
      overflow:hidden;
    }
    .result-head{
      padding:16px 18px;
      border-bottom:1px solid var(--hairline);
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:14px;
    }
    .status{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:7px 12px;
      border-radius:9999px;
      font-size:13px;
      font-weight:700;
    }
    .status.approved{background:#eaf7ee; color:var(--success);}
    .status.cond{background:#fff7df; color:#a57900;}
    .status.nok{background:#fdeeee; color:#c43f39;}
    .result-body{
      padding:18px;
    }
    .result-grid{
      display:grid;
      grid-template-columns:1.1fr .9fr;
      gap:14px;
    }
    .defect-list{
      list-style:none;
      margin:0;
      padding:0;
    }
    .defect-list li{
      display:flex;
      justify-content:space-between;
      gap:12px;
      padding:10px 0;
      border-bottom:1px solid #edf1f5;
      font-size:14px;
    }
    .defect-list li:last-child{border-bottom:none;}
    .defect-list .d-left{color:var(--ink); font-weight:600;}
    .defect-list .d-right{color:var(--fog); text-align:right;}
    .btn-map{
      display:inline-block;
      margin-top:14px;
      background:#f3f8ff;
      color:var(--blue);
      border:1px solid #d8e6fb;
      border-radius:8px;
      padding:10px 14px;
      font-weight:700;
      font-size:14px;
    }
    .btn-map:hover{background:#eaf2ff; color:#1a5fb8;}
    .map-mock{
      background:linear-gradient(180deg,#fbfdff,#f4f7fb);
      border:1px solid var(--hairline);
      border-radius:18px;
      box-shadow:var(--shadow);
      overflow:hidden;
      min-height:340px;
      position:relative;
      padding:18px;
    }
    .roads{
      position:absolute;
      inset:0;
      background:
        linear-gradient(120deg, transparent 0 28%, rgba(223,227,232,.65) 28% 29%, transparent 29% 100%),
        linear-gradient(70deg, transparent 0 56%, rgba(223,227,232,.65) 56% 57%, transparent 57% 100%),
        linear-gradient(180deg, rgba(223,227,232,.45) 1px, transparent 1px) 0 0/100% 32px,
        linear-gradient(90deg, rgba(223,227,232,.45) 1px, transparent 1px) 0 0/32px 100%;
      opacity:.7;
    }
    .map-center{
      position:absolute;
      left:50%;
      top:52%;
      transform:translate(-50%,-50%);
      width:86px;
      height:86px;
      border-radius:50%;
      background:rgba(37,118,235,.10);
    }
    .map-center:before{
      content:"";
      position:absolute;
      left:50%;
      top:50%;
      width:20px;
      height:20px;
      border-radius:50%;
      background:var(--blue);
      transform:translate(-50%,-50%);
      box-shadow:0 0 0 12px rgba(37,118,235,.12), 0 0 0 24px rgba(37,118,235,.05);
    }
    .map-center:after{
      content:"";
      position:absolute;
      left:50%;
      top:60px;
      width:0;height:0;
      border-left:10px solid transparent;
      border-right:10px solid transparent;
      border-top:16px solid var(--blue);
      transform:translateX(-50%);
    }
    .map-info{
      position:absolute;
      left:18px;
      bottom:18px;
      right:18px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
      background:rgba(255,255,255,.95);
      border:1px solid var(--hairline);
      border-radius:14px;
      padding:12px 14px;
      box-shadow:0 2px 8px rgba(0,0,0,.05);
    }
    .map-info .small{
      color:var(--fog);
      font-size:13px;
      line-height:1.4;
    }
    .map-info .coord{
      font-size:13px;
      color:var(--ash);
      font-weight:600;
      text-align:right;
    }
    .report-grid{
      display:grid;
      grid-template-columns:repeat(2,1fr);
      gap:18px;
      margin-top:18px;
    }
    .report-card{
      background:#fff;
      border:1px solid var(--hairline);
      border-radius:18px;
      box-shadow:var(--shadow);
      padding:18px;
      overflow:hidden;
      min-height:240px;
    }
    .report-card h3{
      margin:0;
      font-size:17px;
      font-weight:800;
      color:var(--ink);
    }
    .report-card .desc{
      margin:8px 0 14px;
      font-size:14px;
      color:var(--fog);
      line-height:1.55;
    }
    .bars{
      height:128px;
      display:flex;
      align-items:flex-end;
      gap:10px;
      padding-top:8px;
    }
    .bars .bar{
      flex:1;
      border-radius:12px 12px 4px 4px;
      background:linear-gradient(180deg,#7cb0fb,#2576eb);
      min-height:28px;
    }
    .bars .bar.alt{background:linear-gradient(180deg,#c1c9d2,#7c8b9b);}
    .bars .bar.soft{background:linear-gradient(180deg,#8bd2a8,#2f9e5c);}
    .bars .bar.warn{background:linear-gradient(180deg,#f0cd69,#d6a200);}
    .bars .bar.danger{background:linear-gradient(180deg,#ef9a97,#d45b57);}
    .legend{
      display:flex;
      flex-wrap:wrap;
      gap:12px 16px;
      margin-top:14px;
      font-size:13px;
      color:var(--ash);
    }
    .legend span{
      display:inline-flex;
      align-items:center;
      gap:7px;
    }
    .legend i{
      width:10px;
      height:10px;
      border-radius:3px;
      display:inline-block;
    }
    .table-mock{
      border:1px solid #edf1f5;
      border-radius:14px;
      overflow:hidden;
      background:#fff;
    }
    .table-row{
      display:grid;
      grid-template-columns:1.1fr .9fr .9fr .6fr;
      gap:8px;
      padding:12px 14px;
      border-bottom:1px solid #edf1f5;
      font-size:13px;
    }
    .table-row.head{
      background:#f8fbff;
      color:var(--ash);
      font-weight:700;
      text-transform:uppercase;
      letter-spacing:.03em;
      font-size:12px;
    }
    .table-row:last-child{border-bottom:none;}
    .badge-pill{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding:5px 9px;
      border-radius:9999px;
      font-size:12px;
      font-weight:700;
    }
    .badge-pill.blue{background:#eaf2ff; color:var(--blue);}
    .badge-pill.green{background:#eaf7ee; color:var(--success);}
    .badge-pill.warn{background:#fff7df; color:#a57900;}
    .badge-pill.red{background:#fdeeee; color:#c43f39;}
    .table-scores{
      margin-top:14px;
    }
    .score-row{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
      margin-bottom:10px;
      font-size:13px;
      color:var(--ash);
    }
    .score-bar{
      flex:1;
      height:10px;
      border-radius:9999px;
      background:#edf1f5;
      overflow:hidden;
      margin-left:12px;
    }
    .score-bar span{
      display:block;
      height:100%;
      border-radius:9999px;
      background:var(--blue);
    }
    .score-bar .green{background:var(--success);}
    .score-bar .warn{background:var(--warning);}
    .score-bar .red{background:var(--danger);}
    .cta-final{
      display:grid;
      grid-template-columns:1.15fr .85fr;
      gap:18px;
      align-items:center;
    }
    .cta-card{
      background:#fff;
      border-radius:18px;
      border:1px solid var(--hairline);
      box-shadow:var(--shadow);
      padding:24px;
    }
    .mini-summary{
      display:grid;
      grid-template-columns:repeat(2,1fr);
      gap:12px;
      margin-top:16px;
    }
    .mini-summary .piece{
      background:#f8fbff;
      border:1px solid #e6eef9;
      border-radius:14px;
      padding:14px;
      min-height:96px;
    }
    .mini-summary .piece .n{font-size:22px; font-weight:800; color:var(--ink);}
    .mini-summary .piece .t{font-size:13px; color:var(--fog); margin-top:6px; line-height:1.45;}
    .cta-visual{
      position:relative;
      min-height:260px;
    }
    .cta-visual .stack{
      position:absolute;
      inset:0;
    }
    .cta-visual .stack .mockup{
      position:absolute;
    }
    .footer{
      padding:26px 0 0;
      text-align:center;
      color:#9299a4;
      font-size:13px;
    }
    .fade-up{animation:fadeUp .7s ease both;}
    @keyframes fadeUp{
      from{opacity:0; transform:translateY(14px);}
      to{opacity:1; transform:translateY(0);}
    }
    .delay-1{animation-delay:.06s;}
    .delay-2{animation-delay:.12s;}
    .delay-3{animation-delay:.18s;}
    .delay-4{animation-delay:.24s;}
    .delay-5{animation-delay:.30s;}
    .delay-6{animation-delay:.36s;}
    @media (max-width: 1100px){
      .hero{grid-template-columns:1fr; }
      .hero-visual{min-height:560px;}
      .stack-1{right:0;}
      .stack-2{left:10px;}
      .stack-3{right:32px;}
      .stack-4{left:48px;}
      .layout-2{grid-template-columns:1fr;}
      .report-grid{grid-template-columns:1fr;}
      .cta-final{grid-template-columns:1fr;}
    }
    @media (max-width: 700px){
      .page{padding-left:12px; padding-right:12px;}
      .topbar{flex-direction:column; align-items:flex-start;}
      .navlinks{justify-content:flex-start;}
      h1{font-size:32px;}
      .subtitle{font-size:16px;}
      .field-row{grid-template-columns:1fr;}
      .table-row{grid-template-columns:1fr 1fr;}
      .table-row.head{display:none;}
      .table-row span{display:block;}
      .mini-summary{grid-template-columns:1fr;}
      .hero-visual{min-height:740px;}
      .mockup.large{width:100%; max-width:360px; height:300px;}
      .mockup.medium{width:100%; max-width:320px; height:240px;}
      .mockup.small{width:100%; max-width:280px; height:200px;}
      .mockup.tiny{width:100%; max-width:240px; height:170px;}
      .stack-1{right:0; left:auto;}
      .stack-2{left:0;}
      .stack-3{right:0;}
      .stack-4{left:0;}
      .map-info{flex-direction:column; align-items:flex-start;}
      .stat{min-height:0; padding:18px 16px;}
    }
  </style>
</head>
<body>
  <div class="page">
    <header class="topbar fade-up">
      <div class="brand">
        <div class="brand-mark" aria-hidden="true"></div>
        <div>e-IFM KPGroup</div>
      </div>
      <nav class="navlinks" aria-label="Navegación principal">
        <a href="#inicio">Inicio</a>
        <a href="#operacion">Operación</a>
        <a href="#consulta">Consulta</a>
        <a href="#reportes">Reportes</a>
        <a href="#geolocalizacion">Geolocalización</a>
        <a class="login-link" href="login.php">Iniciar sesión</a>
      </nav>
    </header>

    <section id="inicio" class="hero">
      <div class="hero-copy fade-up delay-1">
        <div class="eyebrow">Plataforma operativa de inspección</div>
        <h1>Control inteligente de inspecciones físico-mecánicas</h1>
        <p class="subtitle">Centraliza inspecciones, evidencia, geolocalización, defectos y reportes en una sola plataforma operativa para unidades de transporte.</p>
        <div class="cta-row">
          <a class="btn btn-blue" href="login.php">Iniciar sesión</a>
          <a class="btn btn-ghost" href="#operacion">Ver producto</a>
        </div>
      </div>

      <div class="hero-visual fade-up delay-2" aria-hidden="true">
        <div class="mockup large stack-1">
          <div class="frame">
            <div class="titlebar"><div class="title">Dashboard general</div><div class="dots"><span></span><span></span><span></span></div></div>
            <div class="metric-row">
              <div class="metric"><div class="num">181,860</div><div class="label">inspecciones históricas</div></div>
              <div class="metric"><div class="num">87.5%</div><div class="label">aprobado mayo 2026</div></div>
              <div class="metric"><div class="num">6.5%</div><div class="label">no aprobado mayo 2026</div></div>
            </div>
            <div class="mini-chart" style="margin-top:14px;">
              <div class="bar" style="height:72%;"></div>
              <div class="bar alt" style="height:44%;"></div>
              <div class="bar soft" style="height:88%;"></div>
              <div class="bar" style="height:58%;"></div>
              <div class="bar alt" style="height:36%;"></div>
              <div class="bar soft" style="height:62%;"></div>
              <div class="bar" style="height:80%;"></div>
            </div>
            <div class="hero-metric">
              <div class="box"><div class="num">30,583</div><div class="text">unidades</div></div>
              <div class="box"><div class="num">4,549</div><div class="text">transportistas</div></div>
              <div class="box"><div class="num">139</div><div class="text">ubicaciones</div></div>
            </div>
          </div>
        </div>

        <div class="mockup medium stack-2">
          <div class="frame">
            <div class="titlebar"><div class="title">Mapa de inspección</div><div class="dots"><span></span><span></span><span></span></div></div>
            <div class="map-grid">
              <div class="pin"></div>
              <div class="map-chip">Folio 12843 · APROBADO</div>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:12px; color:var(--fog); font-size:12px;">
              <span>Lat 22.1491</span><span>Lng -100.9805</span>
            </div>
          </div>
        </div>

        <div class="mockup small stack-3">
          <div class="frame">
            <div class="titlebar"><div class="title">Reporte de cumplimiento</div><div class="dots"><span></span><span></span><span></span></div></div>
            <div class="bars">
              <div class="bar" style="height:56%"></div>
              <div class="bar" style="height:68%"></div>
              <div class="bar soft" style="height:82%"></div>
              <div class="bar warn" style="height:34%"></div>
              <div class="bar danger" style="height:26%"></div>
            </div>
            <div class="legend" style="margin-top:10px;">
              <span><i style="background:var(--blue)"></i>Aprobado</span>
              <span><i style="background:var(--warning)"></i>Condicionado</span>
              <span><i style="background:var(--danger)"></i>No aprobado</span>
            </div>
          </div>
        </div>

        <div class="mockup tiny stack-4">
          <div class="frame">
            <div class="titlebar"><div class="title">Consulta rápida</div><div class="dots"><span></span><span></span><span></span></div></div>
            <div class="field" style="margin-bottom:8px;"><div class="k">Folio</div><div class="v">12843</div></div>
            <div class="field"><div class="k">Placa</div><div class="v">RH24041</div></div>
          </div>
        </div>
      </div>
    </section>

    <section id="operacion" class="section">
      <div class="panel fade-up">
        <h2 class="section-title">Operación comprobada</h2>
        <p class="section-text">La plataforma presenta un panorama ejecutivo realista de la operación: volumen histórico, base instalada y cobertura operativa para sostener decisiones rápidas y trazables.</p>
        <div class="stats-grid">
          <div class="stat">
            <div class="big">181,860</div>
            <div class="stat-label">Verificaciones históricas registradas en la plataforma.</div>
            <div class="sub">Histórico acumulado</div>
          </div>
          <div class="stat">
            <div class="big">30,583</div>
            <div class="stat-label">Unidades dadas de alta y listas para seguimiento operativo.</div>
            <div class="sub">Unidades registradas</div>
          </div>
          <div class="stat">
            <div class="big">4,549</div>
            <div class="stat-label">Transportistas con trazabilidad de verificaciones y evidencias.</div>
            <div class="sub">Transportistas</div>
          </div>
          <div class="stat">
            <div class="big">139</div>
            <div class="stat-label">Ubicaciones o puntos operativos activos para inspección.</div>
            <div class="sub">Cobertura operativa</div>
          </div>
        </div>
      </div>
    </section>

    <section id="consulta" class="section">
      <div class="layout-2">
        <div class="panel fade-up delay-1">
          <h2 class="section-title">Consulta inteligente</h2>
          <p class="section-text">Busca por folio, placa o calcomanía y revisa el último registro capturado con su estatus, transportista, fecha, defectos y acceso a geolocalización.</p>
          <div class="form-mock" style="margin-top:18px;">
            <div class="titlebar"><div class="title">Buscar verificación</div><div class="badge-pill blue">Consulta rápida</div></div>
            <div class="field-row">
              <div class="field"><div class="k">Folio</div><div class="v">12843</div></div>
              <div class="field"><div class="k">Placa</div><div class="v">RH24041</div></div>
              <div class="field"><div class="k">Calcomanía</div><div class="v">7NN4474</div></div>
            </div>
          </div>

          <div class="result-card">
            <div class="result-head">
              <div>
                <div style="font-weight:800; color:var(--ink);">Resultado de verificación</div>
                <div style="color:var(--fog); font-size:13px; margin-top:4px;">Consulta del último registro encontrado</div>
              </div>
              <div class="status approved">APROBADO</div>
            </div>
            <div class="result-body">
              <div class="result-grid">
                <div>
                  <div class="field" style="margin-bottom:10px;"><div class="k">Unidad</div><div class="v">Tractor Kenworth / Full Plataforma</div></div>
                  <div class="field" style="margin-bottom:10px;"><div class="k">Transportista</div><div class="v">TRANSPORTES R CANALES VELASA DE CV</div></div>
                  <div class="field"><div class="k">Fecha</div><div class="v">12/05/2026 · 08:41</div></div>
                </div>
                <div>
                  <div class="field" style="margin-bottom:10px;"><div class="k">Defectos detectados</div><div class="v">3 registros</div></div>
                  <ul class="defect-list">
                    <li><span class="d-left">Sistema de frenos</span><span class="d-right">Crítico</span></li>
                    <li><span class="d-left">Iluminación</span><span class="d-right">No crítico</span></li>
                    <li><span class="d-left">Suspensión</span><span class="d-right">Condicionado</span></li>
                  </ul>
                  <a class="btn-map" href="login.php">Ver en Google Maps</a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="panel fade-up delay-2" id="geolocalizacion">
          <h2 class="section-title">Geolocalización</h2>
          <p class="section-text">Cada verificación puede almacenar latitud y longitud, mostrar la ubicación en mapa y abrirla en Google Maps para validar el punto exacto de la inspección.</p>
          <div class="map-mock" style="margin-top:18px;">
            <div class="roads"></div>
            <div class="map-center"></div>
            <div class="map-info">
              <div>
                <div style="font-weight:800; color:var(--ink);">Ubicación registrada</div>
                <div class="small">Folio: 12843 - APROBADO</div>
              </div>
              <div class="coord">
                Lat 22.1491<br>Lng -100.9805
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="reportes" class="section">
      <div class="panel fade-up">
        <h2 class="section-title">Reportes ejecutivos</h2>
        <p class="section-text">Visualiza cumplimiento, defectos por sistema, comportamiento por transportista y distribución de estatus para convertir la operación en decisiones claras.</p>

        <div class="report-grid">
          <div class="report-card">
            <h3>Inspecciones por mes</h3>
            <p class="desc">Tendencia de volumen y actividad operativa con lectura inmediata por periodo.</p>
            <div class="bars">
              <div class="bar" style="height:52%"></div>
              <div class="bar alt" style="height:48%"></div>
              <div class="bar" style="height:66%"></div>
              <div class="bar soft" style="height:76%"></div>
              <div class="bar warn" style="height:60%"></div>
              <div class="bar" style="height:86%"></div>
              <div class="bar alt" style="height:74%"></div>
              <div class="bar soft" style="height:92%"></div>
            </div>
            <div class="legend">
              <span><i style="background:var(--blue)"></i>Volumen</span>
              <span><i style="background:#7c8b9b"></i>Mes base</span>
              <span><i style="background:var(--success)"></i>Pico operativo</span>
            </div>
          </div>

          <div class="report-card">
            <h3>Distribución de estatus</h3>
            <p class="desc">Mayo 2026: 87.5% aprobado, 6.1% condicionado y 6.5% no aprobado.</p>
            <div class="table-scores">
              <div class="score-row"><span>Aprobado</span><span class="score-bar"><span class="green" style="width:87.5%"></span></span><strong style="margin-left:8px;">87.5%</strong></div>
              <div class="score-row"><span>Condicionado</span><span class="score-bar"><span class="warn" style="width:6.1%"></span></span><strong style="margin-left:8px;">6.1%</strong></div>
              <div class="score-row"><span>No aprobado</span><span class="score-bar"><span class="red" style="width:6.5%"></span></span><strong style="margin-left:8px;">6.5%</strong></div>
            </div>
            <div class="legend">
              <span><i style="background:var(--success)"></i>Aprobado</span>
              <span><i style="background:var(--warning)"></i>Condicionado</span>
              <span><i style="background:var(--danger)"></i>No aprobado</span>
            </div>
          </div>

          <div class="report-card">
            <h3>Defectos por sistema</h3>
            <p class="desc">Lectura visual de los sistemas con más incidencias en el periodo.</p>
            <div class="table-mock">
              <div class="table-row head"><span>Sistema</span><span>Casos</span><span>Tendencia</span><span>Estatus</span></div>
              <div class="table-row"><span>Frenos neumáticos</span><span>28</span><span><div class="score-bar" style="margin:0;"><span style="width:72%"></span></div></span><span class="badge-pill warn">Atención</span></div>
              <div class="table-row"><span>Iluminación</span><span>19</span><span><div class="score-bar" style="margin:0;"><span style="width:54%"></span></div></span><span class="badge-pill blue">Observado</span></div>
              <div class="table-row"><span>Suspensión</span><span>16</span><span><div class="score-bar" style="margin:0;"><span class="green" style="width:48%"></span></div></span><span class="badge-pill green">Controlado</span></div>
              <div class="table-row"><span>Acoplamiento</span><span>11</span><span><div class="score-bar" style="margin:0;"><span class="red" style="width:34%"></span></div></span><span class="badge-pill red">Crítico</span></div>
            </div>
          </div>

          <div class="report-card">
            <h3>Ranking de transportistas</h3>
            <p class="desc">Mide cumplimiento y volumen histórico de forma comparativa.</p>
            <div class="table-scores">
              <div class="score-row"><span>TRANSPORTES1 S.A. DE C.V.</span><span class="score-bar"><span style="width:92%"></span></span><strong style="margin-left:8px;">92</strong></div>
              <div class="score-row"><span>TRANSPORTES2 S.A. DE C.V.</span><span class="score-bar"><span style="width:84%"></span></span><strong style="margin-left:8px;">84</strong></div>
              <div class="score-row"><span>TRANSPORTES3 S.A. DE C.V.</span><span class="score-bar"><span style="width:76%"></span></span><strong style="margin-left:8px;">76</strong></div>
              <div class="score-row"><span>TRANSPORTES4 S.A. DE C.V.</span><span class="score-bar"><span style="width:63%"></span></span><strong style="margin-left:8px;">63</strong></div>
            </div>
            <div class="legend">
              <span><i style="background:var(--blue)"></i>Mejor desempeño</span>
              <span><i style="background:var(--success)"></i>Cumplimiento</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="cta-final">
        <div class="cta-card fade-up delay-1">
          <h2 class="section-title">Convierte cada verificación en información útil para tomar decisiones</h2>
          <p class="section-text">Control, trazabilidad, evidencia y reportes en una sola plataforma. Diseñada para operaciones que necesitan claridad visual y control operativo real.</p>
          <div class="cta-row" style="margin-top:20px;">
            <a class="btn btn-blue" href="login.php">Acceder a la plataforma</a>
            <a class="btn btn-ghost" href="#consulta">Ver consulta inteligente</a>
          </div>
          <div class="mini-summary">
            <div class="piece">
              <div class="n">181,860</div>
              <div class="t">verificaciones históricas para auditoría y seguimiento.</div>
            </div>
            <div class="piece">
              <div class="n">139</div>
              <div class="t">ubicaciones operativas con contexto geolocalizado.</div>
            </div>
          </div>
        </div>
        <div class="cta-visual fade-up delay-2" aria-hidden="true">
          <div class="stack">
            <div class="mockup medium" style="right:20px; top:18px; transform:rotate(2.2deg);">
              <div class="frame">
                <div class="titlebar"><div class="title">Resumen operativo</div><div class="dots"><span></span><span></span><span></span></div></div>
                <div class="hero-metric" style="grid-template-columns:1fr 1fr; margin-top:6px;">
                  <div class="box"><div class="num">Control</div><div class="text">de unidades</div></div>
                  <div class="box"><div class="num">Trazabilidad</div><div class="text">por folio</div></div>
                  <div class="box"><div class="num">Evidencia</div><div class="text">y comentarios</div></div>
                  <div class="box"><div class="num">Reportes</div><div class="text">ejecutivos</div></div>
                </div>
              </div>
            </div>
            <div class="mockup small" style="left:12px; top:106px; transform:rotate(-3deg);">
              <div class="frame">
                <div class="titlebar"><div class="title">Consulta</div><div class="dots"><span></span><span></span><span></span></div></div>
                <div class="field" style="margin-bottom:8px;"><div class="k">Resultado</div><div class="v">APROBADO</div></div>
                <div class="field"><div class="k">Google Maps</div><div class="v">Disponible</div></div>
              </div>
            </div>
            <div class="mockup tiny" style="right:70px; bottom:8px; transform:rotate(1deg);">
              <div class="frame">
                <div class="titlebar"><div class="title">Defectos</div><div class="dots"><span></span><span></span><span></span></div></div>
                <div class="field" style="margin-bottom:8px;"><div class="k">Frenos</div><div class="v">Crítico</div></div>
                <div class="field"><div class="k">Iluminación</div><div class="v">Observado</div></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer class="footer">
      Plataforma Inspecciones físico-mecánicas.
    </footer>
  </div>
</body>
</html>
