<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transmetro – Sistema de Control</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.47.0/tabler-icons.min.css">
<style>
:root{
  --green:#6ABF0B;
  --green-dark:#4E8F08;
  --green-light:#EBF7D9;
  --green-mid:#D4F0A0;
}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:system-ui,-apple-system,sans-serif;background:#f5f5f3;color:#1a1a18}

/* ── SIDEBAR ── */
.sidebar{width:210px;background:#1a1a18;flex-shrink:0;position:fixed;top:0;left:0;height:100vh;overflow-y:auto;z-index:100}
.sidebar-logo{padding:18px 16px 14px;border-bottom:1px solid rgba(255,255,255,0.08);display:flex;align-items:center;gap:10px}
.sidebar-logo-icon{width:36px;height:36px;background:var(--green);border-radius:8px;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:18px;color:#fff;font-style:italic;flex-shrink:0}
.sidebar-logo h1{font-size:14px;font-weight:600;color:#fff}
.sidebar-logo p{font-size:10px;color:rgba(255,255,255,0.4);margin-top:1px}
.nav-section{padding:16px 16px 4px;font-size:9px;text-transform:uppercase;letter-spacing:0.1em;color:rgba(255,255,255,0.3);font-weight:600}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 16px;font-size:13px;color:rgba(255,255,255,0.6);cursor:pointer;border-left:2px solid transparent;transition:all 0.15s;margin:1px 0}
.nav-item:hover{background:rgba(255,255,255,0.06);color:#fff}
.nav-item.active{color:#fff;border-left-color:var(--green);background:rgba(106,191,11,0.12)}
.nav-item.active i{color:var(--green)}
.nav-item i{font-size:16px;color:rgba(255,255,255,0.4)}

/* ── MAIN ── */
.main{flex:1;margin-left:210px;min-width:0}
.app{display:flex;min-height:100vh}

/* ── TOPBAR ── */
.topbar{background:#fff;border-bottom:0.5px solid rgba(0,0,0,0.1);padding:14px 24px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:10}
.topbar h2{font-size:15px;font-weight:600;color:#1a1a18}
.topbar-right{display:flex;align-items:center;gap:12px}
.alert-badge{background:#FCEBEB;color:#A32D2D;font-size:11px;padding:3px 8px;border-radius:20px;font-weight:500;display:flex;align-items:center;gap:4px}
.connected-badge{font-size:11px;color:#3B6D11;background:var(--green-light);padding:3px 8px;border-radius:20px;display:flex;align-items:center;gap:4px}

/* ── CONTENT ── */
.content{padding:20px 24px}
.section{display:none}
.section.active{display:block}

/* ── METRICS ── */
.metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px}
.metric-card{background:#fff;border:0.5px solid rgba(0,0,0,0.08);border-radius:10px;padding:16px;transition:all 0.3s;border-top:3px solid var(--green)}
.metric-label{font-size:11px;color:#888;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em;font-weight:500}
.metric-value{font-size:28px;font-weight:700;color:#1a1a18;transition:all 0.3s}
.metric-sub{font-size:11px;color:#888;margin-top:4px}

/* ── CARDS ── */
.card{background:#fff;border:0.5px solid rgba(0,0,0,0.08);border-radius:12px;padding:16px 20px;margin-bottom:16px}
.card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;gap:8px;flex-wrap:wrap}
.card-title{font-size:13px;font-weight:600;color:#1a1a18;display:flex;align-items:center;gap:8px}
.card-title i{font-size:16px;color:var(--green)}

/* ── TABLA ── */
.table{width:100%;border-collapse:collapse;font-size:13px}
.table th{text-align:left;font-weight:600;font-size:10px;color:#888;padding:0 8px 10px 0;border-bottom:1px solid #f0f0ee;text-transform:uppercase;letter-spacing:0.06em;white-space:nowrap}
.table td{padding:11px 8px 11px 0;border-bottom:0.5px solid #f5f5f3;color:#1a1a18;vertical-align:middle}
.table tr:last-child td{border-bottom:none}
.table-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch}

/* ── BADGES ── */
.badge{display:inline-flex;align-items:center;gap:4px;font-size:11px;padding:3px 8px;border-radius:20px;font-weight:500;white-space:nowrap}
.badge-green{background:var(--green-light);color:#3B6D11}
.badge-amber{background:#FAEEDA;color:#854F0B}
.badge-red{background:#FCEBEB;color:#A32D2D}
.badge-gray{background:#F1EFE8;color:#5F5E5A}
.badge-blue{background:#E6F1FB;color:#185FA5}

/* ── BARRAS ── */
.cap-bar{height:6px;border-radius:4px;background:#f0f0ee;width:90px;overflow:hidden}
.cap-fill{height:100%;border-radius:4px;transition:width 0.5s ease}
.cap-ok{background:var(--green)}.cap-warn{background:#EF9F27}.cap-danger{background:#E24B4A}

/* ── BOTONES ── */
.btn{font-size:12px;padding:7px 13px;border-radius:8px;border:0.5px solid rgba(0,0,0,0.15);background:transparent;color:#1a1a18;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:all 0.15s;white-space:nowrap;font-weight:500}
.btn:hover{background:#f5f5f3}
.btn-primary{background:var(--green);color:white;border-color:var(--green)}
.btn-primary:hover{background:var(--green-dark);border-color:var(--green-dark)}
.btn-danger{color:#A32D2D;border-color:#F7C1C1}
.btn-danger:hover{background:#FCEBEB}
.btn-sm{padding:4px 9px;font-size:11px}

/* ── GRID ── */
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px}

/* ── INPUTS ── */
.input-row{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap}
.input-row input,.input-row select{font-size:13px;padding:8px 12px;border-radius:8px;border:0.5px solid rgba(0,0,0,0.2);background:#fff;color:#1a1a18;min-height:38px}
.input-row input{flex:1;min-width:140px}

/* ── AVATAR ── */
.avatar{width:38px;height:38px;border-radius:50%;background:var(--green-light);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:var(--green-dark);flex-shrink:0}
.avatar-sm{width:30px;height:30px;font-size:11px}

/* ── PILOT CARD ── */
.pilot-card{display:flex;align-items:center;gap:12px;padding:13px 0;border-bottom:0.5px solid #f5f5f3}
.pilot-card:last-child{border-bottom:none}
.pilot-info{flex:1;min-width:0}
.pilot-info p{font-size:13px;font-weight:600;color:#1a1a18}
.pilot-info span{font-size:12px;color:#888}

/* ── BUS CARDS móvil ── */
.bus-cards{display:none;flex-direction:column;gap:12px}
.bus-card{background:#fff;border:0.5px solid rgba(0,0,0,0.08);border-radius:12px;padding:14px 16px;border-left:3px solid var(--green)}
.bus-card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
.bus-card-code{font-size:15px;font-weight:700;color:#1a1a18}
.bus-card-row{display:flex;justify-content:space-between;align-items:center;font-size:12px;color:#666;margin-bottom:6px}
.bus-card-row strong{color:#1a1a18}

/* ── MODAL ── */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.4);display:none;align-items:flex-end;justify-content:center;z-index:200}
.modal-overlay.open{display:flex}
.modal{background:#fff;border-radius:16px 16px 0 0;padding:24px;width:100%;max-width:480px;max-height:90vh;overflow-y:auto}
.modal-handle{width:40px;height:4px;background:#e0e0e0;border-radius:2px;margin:0 auto 18px}
.modal h3{font-size:15px;font-weight:600;margin-bottom:16px;color:#1a1a18;display:flex;align-items:center;gap:8px}
.modal h3 i{color:var(--green)}
.form-group{margin-bottom:13px}
.form-group label{font-size:11px;color:#888;display:block;margin-bottom:5px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em}
.form-group input,.form-group select{width:100%;font-size:14px;padding:10px 12px;border-radius:10px;border:0.5px solid rgba(0,0,0,0.2);background:#fff;color:#1a1a18;-webkit-appearance:none}
.form-group input:focus,.form-group select:focus{outline:none;border-color:var(--green);box-shadow:0 0 0 3px rgba(106,191,11,0.15)}
.modal-actions{display:flex;gap:8px;margin-top:20px}
.modal-actions .btn{flex:1;justify-content:center;padding:11px}
.err{font-size:11px;color:#A32D2D;margin-top:4px;display:none}

/* ── ALERTAS ── */
.alert-item{display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:0.5px solid #f5f5f3}
.alert-item:last-child{border-bottom:none}
.alert-icon{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.alert-icon.danger{background:#FCEBEB;color:#A32D2D}
.alert-icon.warn{background:#FAEEDA;color:#854F0B}
.alert-text p{font-size:13px;color:#1a1a18;font-weight:600}
.alert-text span{font-size:12px;color:#888}

/* ── LÍNEAS ── */
.linea-row{display:flex;align-items:center;justify-content:space-between;padding:13px 0;border-bottom:0.5px solid #f5f5f3;cursor:pointer;gap:8px}
.linea-row:last-child{border-bottom:none}
.linea-dot{width:10px;height:10px;border-radius:50%;background:var(--green);flex-shrink:0}
.linea-nombre{font-size:13px;font-weight:600;color:#1a1a18;transition:color 0.15s}
.linea-row:hover .linea-nombre{color:var(--green)}
.linea-meta{font-size:12px;color:#888;margin-top:2px}
.buses-sub{background:#f9f9f7;border-radius:10px;padding:14px 16px;margin-top:16px;border:0.5px solid rgba(0,0,0,0.06)}
.buses-sub-title{font-size:12px;font-weight:600;color:#1a1a18;margin-bottom:10px;text-transform:uppercase;letter-spacing:0.05em}

/* ── SIMULACIÓN ── */
.sim-container{display:flex;flex-direction:column;gap:16px}
.sim-controls{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.sim-controls select{font-size:13px;padding:8px 12px;border-radius:8px;border:0.5px solid rgba(0,0,0,0.2);background:#fff;color:#1a1a18;flex:1;min-width:150px;min-height:38px}
.sim-speed{display:flex;align-items:center;gap:8px;font-size:12px;color:#666}
.sim-speed input[type=range]{accent-color:var(--green)}
.sim-status{font-size:11px;padding:4px 10px;border-radius:20px;font-weight:600}
.sim-status.corriendo{background:var(--green-light);color:#3B6D11}
.sim-status.detenido{background:#F1EFE8;color:#5F5E5A}
.sim-status.esperando{background:#FAEEDA;color:#854F0B}
.route-map{background:#fff;border:0.5px solid rgba(0,0,0,0.08);border-radius:12px;padding:24px;overflow-x:auto;-webkit-overflow-scrolling:touch}
.route-track{display:flex;align-items:center;min-width:max-content;padding:16px 0}
.station-node{display:flex;flex-direction:column;align-items:center;position:relative;z-index:2}
.station-circle{width:46px;height:46px;border-radius:50%;border:3px solid #ddd;background:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;transition:all 0.4s}
.station-circle.active{border-color:var(--green);background:var(--green-light);box-shadow:0 0 0 6px rgba(106,191,11,0.2)}
.station-circle.visited{border-color:var(--green-dark);background:var(--green-light)}
.station-circle.alert{border-color:#E24B4A;background:#FCEBEB;animation:pulse 1s infinite}
.station-label{font-size:11px;color:#666;margin-top:8px;text-align:center;max-width:80px;line-height:1.3;font-weight:500}
.station-dist{font-size:10px;color:#aaa;margin-top:2px}
.route-line{flex:1;height:3px;background:#e8e8e8;min-width:40px;transition:background 0.4s}
.route-line.passed{background:var(--green)}
.route-line.active-line{background:linear-gradient(90deg,var(--green) 50%,#e8e8e8 50%);background-size:200% 100%;animation:lineMove 1s linear infinite}
.sim-info-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.sim-info-card{background:#fff;border:0.5px solid rgba(0,0,0,0.08);border-radius:10px;padding:14px 16px;border-top:3px solid var(--green)}
.sim-info-label{font-size:10px;color:#888;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.05em;font-weight:600}
.sim-info-value{font-size:20px;font-weight:700;color:#1a1a18;transition:all 0.3s}
.sim-info-sub{font-size:11px;color:#888;margin-top:3px}
.event-log{background:#fff;border:0.5px solid rgba(0,0,0,0.08);border-radius:12px;padding:16px 20px;max-height:220px;overflow-y:auto}
.event-log-title{font-size:12px;font-weight:600;color:#1a1a18;margin-bottom:10px;text-transform:uppercase;letter-spacing:0.05em}
.log-item{display:flex;align-items:flex-start;gap:10px;padding:7px 0;border-bottom:0.5px solid #f5f5f3;font-size:12px}
.log-item:last-child{border-bottom:none}
.log-time{color:#bbb;flex-shrink:0;font-family:monospace;font-size:11px}
.log-msg{color:#555}
.log-msg.danger{color:#A32D2D;font-weight:600}
.log-msg.warn{color:#854F0B;font-weight:600}
.log-msg.info{color:var(--green-dark);font-weight:500}
.occ-bar-wrap{height:8px;border-radius:6px;background:#f0f0ee;overflow:hidden;margin-top:6px}
.occ-bar{height:100%;border-radius:6px;transition:width 0.8s ease,background 0.5s}

/* ── BOTTOM NAV ── */
.bottom-nav{display:none;position:fixed;bottom:0;left:0;right:0;background:#1a1a18;z-index:100;padding:4px 0 env(safe-area-inset-bottom,4px)}
.bottom-nav-inner{display:flex;justify-content:space-around}
.bnav-item{display:flex;flex-direction:column;align-items:center;gap:2px;padding:7px 8px;cursor:pointer;border-radius:10px;transition:all 0.15s;min-width:48px}
.bnav-item i{font-size:20px;color:rgba(255,255,255,0.4);transition:color 0.15s}
.bnav-item span{font-size:9px;color:rgba(255,255,255,0.4);transition:color 0.15s}
.bnav-item.active i,.bnav-item.active span{color:var(--green)}

/* ── GUARDIA / OPERADOR CARDS ── */
.person-card{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:0.5px solid #f5f5f3}
.person-card:last-child{border-bottom:none}
.person-info{flex:1;min-width:0}
.person-info p{font-size:13px;font-weight:600;color:#1a1a18}
.person-info span{font-size:12px;color:#888}
.turno-badge{font-size:10px;padding:2px 8px;border-radius:20px;font-weight:600}
.turno-mat{background:#FFF8E1;color:#8B6914}
.turno-ves{background:#E8F5E9;color:#2E7D32}
.turno-noc{background:#E8EAF6;color:#3949AB}

.empty{text-align:center;color:#aaa;padding:24px;font-size:13px}
.loading{text-align:center;color:#aaa;padding:16px;font-size:13px}

@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(226,75,74,0.4)}50%{box-shadow:0 0 0 10px rgba(226,75,74,0)}}
@keyframes lineMove{0%{background-position:100% 0}100%{background-position:0% 0}}
@keyframes flashRed{0%,100%{border-top-color:var(--green)}50%{border-top-color:#E24B4A;background:#FFF5F5}}
.flash-red{animation:flashRed 0.7s ease}

/* ── RESPONSIVE iPad ── */
@media(max-width:1024px){
  .sidebar{display:none}
  .main{margin-left:0;padding-bottom:72px}
  .bottom-nav{display:block}
  .content{padding:16px}
  .metrics{grid-template-columns:repeat(2,1fr);gap:10px}
  .grid2{grid-template-columns:1fr}
  .topbar{padding:12px 16px}
  .sim-info-grid{grid-template-columns:repeat(3,1fr)}
}

/* ── RESPONSIVE Móvil ── */
@media(max-width:767px){
  .content{padding:12px}
  .metrics{grid-template-columns:repeat(2,1fr);gap:8px}
  .metric-value{font-size:22px}
  .metric-card{padding:12px}
  .buses-table-wrap{display:none}
  .bus-cards{display:flex}
  .col-muni,.col-guardias{display:none}
  .grid2{grid-template-columns:1fr}
  .sim-info-grid{grid-template-columns:1fr 1fr}
  .sim-controls{flex-direction:column;align-items:stretch}
  .sim-controls select{width:100%}
  .input-row{flex-direction:column}
}
</style>
</head>
<body>
<div class="app">
  <div class="sidebar">
    <div class="sidebar-logo">
      <div class="sidebar-logo-icon">T</div>
      <div><h1>Transmetro</h1><p>Sistema de control</p></div>
    </div>
    <div class="nav-section">Principal</div>
    <div class="nav-item active" onclick="showSection('dashboard',this,'db')"><i class="ti ti-layout-dashboard"></i>Dashboard</div>
    <div class="nav-item" onclick="showSection('simulacion',this,'sim')"><i class="ti ti-player-play"></i>Simulación</div>
    <div class="nav-section">Gestión</div>
    <div class="nav-item" onclick="showSection('lineas',this,'lin')"><i class="ti ti-route"></i>Líneas</div>
    <div class="nav-item" onclick="showSection('buses',this,'bus')"><i class="ti ti-bus"></i>Buses</div>
    <div class="nav-item" onclick="showSection('pilotos',this,'pil')"><i class="ti ti-users"></i>Pilotos</div>
    <div class="nav-item" onclick="showSection('operadores',this,'op')"><i class="ti ti-id-badge"></i>Operadores</div>
    <div class="nav-item" onclick="showSection('guardias',this,'gd')"><i class="ti ti-shield"></i>Guardias</div>
    <div class="nav-section">Infraestructura</div>
    <div class="nav-item" onclick="showSection('parqueos',this,'pq')"><i class="ti ti-parking"></i>Parqueos</div>
  </div>

  <div class="main">
    <div class="topbar">
      <h2 id="page-title">Dashboard general</h2>
      <div class="topbar-right">
        <div class="alert-badge"><i class="ti ti-alert-triangle"></i><span id="alert-count-text">—</span></div>
        <div class="connected-badge"><i class="ti ti-circle-check"></i><span class="hide-xs">Conectado</span></div>
      </div>
    </div>

    <div class="content">

      <!-- DASHBOARD -->
      <div class="section active" id="section-dashboard">
        <div class="metrics">
          <div class="metric-card"><div class="metric-label">Líneas activas</div><div class="metric-value" id="m-lineas">—</div><div class="metric-sub">Ciudad y municipios</div></div>
          <div class="metric-card"><div class="metric-label">Buses en ruta</div><div class="metric-value" id="m-buses">—</div><div class="metric-sub" id="m-buses-sub"></div></div>
          <div class="metric-card"><div class="metric-label">Pilotos activos</div><div class="metric-value" id="m-pilotos">—</div><div class="metric-sub" id="m-pilotos-sub"></div></div>
          <div class="metric-card"><div class="metric-label">Alertas activas</div><div class="metric-value" id="m-alertas" style="color:#A32D2D">—</div><div class="metric-sub" style="color:#A32D2D">Capacidad excedida</div></div>
        </div>
        <div class="grid2">
          <div class="card">
            <div class="card-header"><div class="card-title"><i class="ti ti-alert-triangle" style="color:#A32D2D !important"></i>Alertas activas</div></div>
            <div id="dash-alerts"><p class="loading">Cargando...</p></div>
          </div>
          <div class="card">
            <div class="card-header"><div class="card-title"><i class="ti ti-route"></i>Estado por línea</div></div>
            <div class="table-scroll">
              <table class="table"><thead><tr><th>Línea</th><th>Est.</th><th>Buses</th><th>Estado</th></tr></thead><tbody id="dash-lineas"></tbody></table>
            </div>
          </div>
        </div>
        <div class="grid2">
          <div class="card">
            <div class="card-header"><div class="card-title"><i class="ti ti-id-badge"></i>Operadores en turno</div></div>
            <div id="dash-operadores"><p class="loading">Cargando...</p></div>
          </div>
          <div class="card">
            <div class="card-header"><div class="card-title"><i class="ti ti-shield"></i>Guardias de seguridad</div></div>
            <div id="dash-guardias"><p class="loading">Cargando...</p></div>
          </div>
        </div>
      </div>

      <!-- SIMULACIÓN -->
      <div class="section" id="section-simulacion">
        <div class="sim-container">
          <div class="card">
            <div class="card-header">
              <div class="card-title"><i class="ti ti-player-play"></i>Control de simulación</div>
              <span class="sim-status detenido" id="sim-status-badge">Detenido</span>
            </div>
            <div class="sim-controls">
              <select id="sim-linea-sel" onchange="initSim()"><option value="">— Seleccionar línea —</option></select>
              <select id="sim-bus-sel" onchange="simBusChanged()"><option value="">— Seleccionar bus —</option></select>
              <button class="btn btn-primary" id="sim-play-btn" onclick="toggleSim()"><i class="ti ti-player-play"></i>Iniciar</button>
              <button class="btn" onclick="resetSim()"><i class="ti ti-refresh"></i>Reiniciar</button>
              <div class="sim-speed"><i class="ti ti-clock"></i>Velocidad:<input type="range" id="sim-speed" min="1" max="5" value="2"><span id="sim-speed-label">Normal</span></div>
            </div>
          </div>
          <div class="route-map" id="route-map"><div style="text-align:center;color:#aaa;font-size:13px;padding:30px">Seleccioná una línea para ver el recorrido</div></div>
          <div class="sim-info-grid" id="sim-info-grid" style="display:none">
            <div class="sim-info-card"><div class="sim-info-label">Estación actual</div><div class="sim-info-value" id="si-estacion" style="font-size:14px">—</div><div class="sim-info-sub" id="si-siguiente">Siguiente: —</div></div>
            <div class="sim-info-card"><div class="sim-info-label">Pasajeros a bordo</div><div class="sim-info-value" id="si-pasajeros">0</div><div class="sim-info-sub"><div class="occ-bar-wrap"><div class="occ-bar" id="si-occ-bar" style="width:0%;background:var(--green)"></div></div></div></div>
            <div class="sim-info-card"><div class="sim-info-label">Bus activo</div><div class="sim-info-value" id="si-bus" style="font-size:14px">—</div><div class="sim-info-sub" id="si-piloto">Piloto: —</div></div>
          </div>
          <div class="event-log" id="event-log" style="display:none">
            <div class="event-log-title"><i class="ti ti-list" style="vertical-align:-2px;margin-right:6px;color:var(--green)"></i>Registro de eventos</div>
            <div id="log-items"></div>
          </div>
        </div>
      </div>

      <!-- LÍNEAS -->
      <div class="section" id="section-lineas">
        <div class="card">
          <div class="card-header" id="lineas-header">
            <div class="card-title"><i class="ti ti-route"></i>Líneas registradas</div>
            <button class="btn btn-primary" onclick="openModal('modal-linea')"><i class="ti ti-plus"></i>Nueva línea</button>
          </div>
          <div id="lineas-list"><p class="loading">Cargando...</p></div>
        </div>
        <div id="linea-detalle" style="display:none">
          <div class="card">
            <div class="card-header">
              <div class="card-title" id="detalle-title"><i class="ti ti-map-pin"></i>Estaciones</div>
              <div style="display:flex;gap:8px">
                <button class="btn" onclick="cerrarDetalle()"><i class="ti ti-arrow-left"></i>Volver</button>
                <button class="btn btn-primary" onclick="openModal('modal-estacion')"><i class="ti ti-plus"></i>Agregar</button>
              </div>
            </div>
            <div class="table-scroll">
              <table class="table">
                <thead><tr><th>#</th><th>Estación</th><th class="col-muni">Municipalidad</th><th>Accesos</th><th class="col-guardias">Guardias</th><th>Dist.</th><th>Operador</th><th></th></tr></thead>
                <tbody id="estaciones-body"></tbody>
              </table>
            </div>
            <div style="margin-top:12px;font-size:12px;color:#888;display:flex;gap:16px;padding-top:12px;border-top:0.5px solid #f0f0ee;flex-wrap:wrap">
              <span><i class="ti ti-ruler" style="vertical-align:-2px;color:var(--green)"></i> Total: <strong id="dist-total">—</strong></span>
              <span><i class="ti ti-bus" style="vertical-align:-2px;color:var(--green)"></i> Buses mín/máx: <strong id="buses-minmax">—</strong></span>
            </div>
            <div class="buses-sub">
              <div class="buses-sub-title"><i class="ti ti-bus" style="margin-right:6px;color:var(--green)"></i>Buses de esta línea</div>
              <div class="table-scroll">
                <table class="table"><thead><tr><th>Código</th><th>Piloto</th><th>Cap.</th><th>Ocupación</th><th>Estado</th></tr></thead><tbody id="linea-buses-body"></tbody></table>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- BUSES -->
      <div class="section" id="section-buses">
        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="ti ti-bus"></i>Control de buses</div>
            <button class="btn btn-primary" onclick="openModal('modal-bus')"><i class="ti ti-plus"></i>Registrar</button>
          </div>
          <div class="input-row">
            <input type="text" placeholder="Buscar por código o piloto..." id="bus-search" oninput="filtrarBuses()">
            <select id="bus-filter" onchange="filtrarBuses()"><option value="">Todas las líneas</option></select>
          </div>
          <div class="buses-table-wrap table-scroll">
            <table class="table"><thead><tr><th>Código</th><th>Línea</th><th>Piloto</th><th>Cap.</th><th>Ocupación</th><th>Parqueo</th><th>Estado</th><th></th></tr></thead><tbody id="buses-body"></tbody></table>
          </div>
          <div class="bus-cards" id="bus-cards"></div>
        </div>
      </div>

      <!-- PILOTOS -->
      <div class="section" id="section-pilotos">
        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="ti ti-users"></i>Gestión de pilotos</div>
            <button class="btn btn-primary" onclick="openModal('modal-piloto')"><i class="ti ti-plus"></i>Nuevo</button>
          </div>
          <div class="input-row">
            <input type="text" placeholder="Buscar piloto..." id="pilot-search" oninput="filtrarPilotos()">
            <select id="pilot-filter" onchange="filtrarPilotos()"><option value="">Todos</option><option value="activo">Activo</option><option value="descanso">En descanso</option></select>
          </div>
          <div id="pilotos-list"><p class="loading">Cargando...</p></div>
        </div>
      </div>

      <!-- OPERADORES -->
      <div class="section" id="section-operadores">
        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="ti ti-id-badge"></i>Operadores de estación</div>
            <button class="btn btn-primary" onclick="openModal('modal-operador')"><i class="ti ti-plus"></i>Nuevo operador</button>
          </div>
          <div class="input-row">
            <input type="text" placeholder="Buscar operador..." id="op-search" oninput="filtrarOperadores()">
            <select id="op-filter" onchange="filtrarOperadores()"><option value="">Todos los turnos</option><option value="Matutino">Matutino</option><option value="Vespertino">Vespertino</option><option value="Nocturno">Nocturno</option></select>
          </div>
          <div id="operadores-list"><p class="loading">Cargando...</p></div>
        </div>
      </div>

      <!-- GUARDIAS -->
      <div class="section" id="section-guardias">
        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="ti ti-shield"></i>Guardias de seguridad</div>
            <button class="btn btn-primary" onclick="openModal('modal-guardia')"><i class="ti ti-plus"></i>Nuevo guardia</button>
          </div>
          <div class="input-row">
            <input type="text" placeholder="Buscar guardia..." id="gd-search" oninput="filtrarGuardias()">
            <select id="gd-filter" onchange="filtrarGuardias()"><option value="">Todas las estaciones</option></select>
          </div>
          <div id="guardias-list"><p class="loading">Cargando...</p></div>
        </div>
      </div>

      <!-- PARQUEOS -->
      <div class="section" id="section-parqueos">
        <div class="card">
          <div class="card-header">
            <div class="card-title"><i class="ti ti-parking"></i>Parqueos</div>
            <button class="btn btn-primary" onclick="openModal('modal-parqueo')"><i class="ti ti-plus"></i>Nuevo</button>
          </div>
          <div class="table-scroll">
            <table class="table"><thead><tr><th>Código</th><th>Nombre</th><th class="col-muni">Municipalidad</th><th>Cap.</th><th>Asignados</th><th>Estado</th><th></th></tr></thead><tbody id="parqueos-body"></tbody></table>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- BOTTOM NAV -->
  <nav class="bottom-nav">
    <div class="bottom-nav-inner">
      <div class="bnav-item active" id="bnav-db" onclick="showSection('dashboard',this,'db')"><i class="ti ti-layout-dashboard"></i><span>Inicio</span></div>
      <div class="bnav-item" id="bnav-sim" onclick="showSection('simulacion',this,'sim')"><i class="ti ti-player-play"></i><span>Sim.</span></div>
      <div class="bnav-item" id="bnav-lin" onclick="showSection('lineas',this,'lin')"><i class="ti ti-route"></i><span>Líneas</span></div>
      <div class="bnav-item" id="bnav-bus" onclick="showSection('buses',this,'bus')"><i class="ti ti-bus"></i><span>Buses</span></div>
      <div class="bnav-item" id="bnav-pil" onclick="showSection('pilotos',this,'pil')"><i class="ti ti-users"></i><span>Pilotos</span></div>
      <div class="bnav-item" id="bnav-op" onclick="showSection('operadores',this,'op')"><i class="ti ti-id-badge"></i><span>Oper.</span></div>
      <div class="bnav-item" id="bnav-gd" onclick="showSection('guardias',this,'gd')"><i class="ti ti-shield"></i><span>Guard.</span></div>
      <div class="bnav-item" id="bnav-pq" onclick="showSection('parqueos',this,'pq')"><i class="ti ti-parking"></i><span>Parq.</span></div>
    </div>
  </nav>
</div>

<!-- MODALS -->
<div class="modal-overlay" id="modal-linea" onclick="closeModal('modal-linea')">
  <div class="modal" onclick="event.stopPropagation()">
    <div class="modal-handle"></div>
    <h3><i class="ti ti-route"></i>Nueva línea</h3>
    <div class="form-group"><label>Nombre de la línea</label><input type="text" id="f-linea-nombre" placeholder="Ej: Línea 5 – Villa Canales"><div class="err" id="e-linea-nombre">Campo requerido</div></div>
    <div class="form-group"><label>Municipalidad</label><select id="f-linea-muni"><option>Guatemala</option><option>Mixco</option><option>Villa Nueva</option><option>San Miguel Petapa</option><option>Chinautla</option><option>Santa Catarina Pinula</option></select></div>
    <div class="modal-actions"><button class="btn" onclick="closeModal('modal-linea')">Cancelar</button><button class="btn btn-primary" onclick="guardarLinea()">Guardar</button></div>
  </div>
</div>

<div class="modal-overlay" id="modal-estacion" onclick="closeModal('modal-estacion')">
  <div class="modal" onclick="event.stopPropagation()">
    <div class="modal-handle"></div>
    <h3><i class="ti ti-map-pin"></i>Nueva estación</h3>
    <div class="form-group"><label>Nombre</label><input type="text" id="f-est-nombre" placeholder="Ej: Estación Norte"><div class="err" id="e-est-nombre">Campo requerido</div></div>
    <div class="form-group"><label>Número de accesos</label><input type="number" id="f-est-accesos" min="1" value="2"></div>
    <div class="form-group"><label>Guardias por acceso</label><input type="number" id="f-est-guardias" min="1" value="1"></div>
    <div class="form-group"><label>Distancia desde estación anterior (km)</label><input type="number" id="f-est-dist" min="0" step="0.1" value="1.5"></div>
    <div class="modal-actions"><button class="btn" onclick="closeModal('modal-estacion')">Cancelar</button><button class="btn btn-primary" onclick="guardarEstacion()">Guardar</button></div>
  </div>
</div>

<div class="modal-overlay" id="modal-bus" onclick="closeModal('modal-bus')">
  <div class="modal" onclick="event.stopPropagation()">
    <div class="modal-handle"></div>
    <h3><i class="ti ti-bus"></i>Registrar bus</h3>
    <div class="form-group"><label>Código</label><input type="text" id="f-bus-codigo" placeholder="Ej: TM-025"><div class="err" id="e-bus-codigo">Campo requerido</div></div>
    <div class="form-group"><label>Línea asignada</label><select id="f-bus-linea"><option value="">Sin asignar</option></select></div>
    <div class="form-group"><label>Piloto asignado</label><select id="f-bus-piloto"><option value="">Sin piloto</option></select></div>
    <div class="form-group"><label>Capacidad máxima de pasajeros</label><input type="number" id="f-bus-cap" min="1" value="80"></div>
    <div class="form-group"><label>Ocupación actual</label><input type="number" id="f-bus-ocup" min="0" value="0"></div>
    <div class="form-group"><label>Parqueo asignado</label><select id="f-bus-parqueo"><option value="">Sin parqueo</option></select></div>
    <div class="modal-actions"><button class="btn" onclick="closeModal('modal-bus')">Cancelar</button><button class="btn btn-primary" onclick="guardarBus()">Guardar</button></div>
  </div>
</div>

<div class="modal-overlay" id="modal-piloto" onclick="closeModal('modal-piloto')">
  <div class="modal" onclick="event.stopPropagation()">
    <div class="modal-handle"></div>
    <h3><i class="ti ti-user"></i>Nuevo piloto</h3>
    <div class="form-group"><label>Nombre completo</label><input type="text" id="f-p-nombre" placeholder="Ej: Carlos Mendoza López"><div class="err" id="e-p-nombre">Campo requerido</div></div>
    <div class="form-group"><label>DPI</label><input type="text" id="f-p-dpi" placeholder="Ej: 1234567890101"></div>
    <div class="form-group"><label>Teléfono</label><input type="text" id="f-p-tel" placeholder="Ej: 5555-1234"></div>
    <div class="form-group"><label>Municipio de residencia</label><input type="text" id="f-p-muni" placeholder="Ej: Mixco"></div>
    <div class="form-group"><label>Nivel educativo</label><select id="f-p-edu"><option>Primaria</option><option>Básico</option><option selected>Diversificado</option><option>Universidad</option></select></div>
    <div class="form-group"><label>Estado</label><select id="f-p-estado"><option value="activo">Activo</option><option value="descanso">En descanso</option></select></div>
    <div class="modal-actions"><button class="btn" onclick="closeModal('modal-piloto')">Cancelar</button><button class="btn btn-primary" onclick="guardarPiloto()">Guardar</button></div>
  </div>
</div>

<div class="modal-overlay" id="modal-operador" onclick="closeModal('modal-operador')">
  <div class="modal" onclick="event.stopPropagation()">
    <div class="modal-handle"></div>
    <h3><i class="ti ti-id-badge"></i>Nuevo operador</h3>
    <div class="form-group"><label>Nombre completo</label><input type="text" id="f-op-nombre" placeholder="Ej: Ana García López"><div class="err" id="e-op-nombre">Campo requerido</div></div>
    <div class="form-group"><label>DPI</label><input type="text" id="f-op-dpi" placeholder="Ej: 1234567890101"></div>
    <div class="form-group"><label>Teléfono</label><input type="text" id="f-op-tel" placeholder="Ej: 5555-1234"></div>
    <div class="form-group"><label>Estación asignada</label><select id="f-op-estacion"><option value="">Sin asignar</option></select></div>
    <div class="form-group"><label>Turno</label><select id="f-op-turno"><option value="Matutino">Matutino (6am – 2pm)</option><option value="Vespertino">Vespertino (2pm – 10pm)</option><option value="Nocturno">Nocturno (10pm – 6am)</option></select></div>
    <div class="modal-actions"><button class="btn" onclick="closeModal('modal-operador')">Cancelar</button><button class="btn btn-primary" onclick="guardarOperador()">Guardar</button></div>
  </div>
</div>

<div class="modal-overlay" id="modal-guardia" onclick="closeModal('modal-guardia')">
  <div class="modal" onclick="event.stopPropagation()">
    <div class="modal-handle"></div>
    <h3><i class="ti ti-shield"></i>Nuevo guardia</h3>
    <div class="form-group"><label>Nombre completo</label><input type="text" id="f-gd-nombre" placeholder="Ej: José Ramírez"><div class="err" id="e-gd-nombre">Campo requerido</div></div>
    <div class="form-group"><label>DPI</label><input type="text" id="f-gd-dpi" placeholder="Ej: 1234567890101"></div>
    <div class="form-group"><label>Teléfono</label><input type="text" id="f-gd-tel" placeholder="Ej: 5555-1234"></div>
    <div class="form-group"><label>Estación asignada</label><select id="f-gd-estacion"><option value="">Sin asignar</option></select></div>
    <div class="form-group"><label>Acceso que custodia</label><input type="text" id="f-gd-acceso" placeholder="Ej: Acceso Norte"></div>
    <div class="form-group"><label>Turno</label><select id="f-gd-turno"><option value="Matutino">Matutino (6am – 2pm)</option><option value="Vespertino">Vespertino (2pm – 10pm)</option><option value="Nocturno">Nocturno (10pm – 6am)</option></select></div>
    <div class="modal-actions"><button class="btn" onclick="closeModal('modal-guardia')">Cancelar</button><button class="btn btn-primary" onclick="guardarGuardia()">Guardar</button></div>
  </div>
</div>

<div class="modal-overlay" id="modal-parqueo" onclick="closeModal('modal-parqueo')">
  <div class="modal" onclick="event.stopPropagation()">
    <div class="modal-handle"></div>
    <h3><i class="ti ti-parking"></i>Nuevo parqueo</h3>
    <div class="form-group"><label>Código</label><input type="text" id="f-pq-codigo" placeholder="Ej: P-05"><div class="err" id="e-pq-codigo">Campo requerido</div></div>
    <div class="form-group"><label>Nombre</label><input type="text" id="f-pq-nombre" placeholder="Ej: Parqueo Norte"><div class="err" id="e-pq-nombre">Campo requerido</div></div>
    <div class="form-group"><label>Municipalidad</label><select id="f-pq-muni"><option>Guatemala</option><option>Mixco</option><option>Villa Nueva</option><option>San Miguel Petapa</option></select></div>
    <div class="form-group"><label>Capacidad (buses)</label><input type="number" id="f-pq-cap" min="1" value="10"></div>
    <div class="modal-actions"><button class="btn" onclick="closeModal('modal-parqueo')">Cancelar</button><button class="btn btn-primary" onclick="guardarParqueo()">Guardar</button></div>
  </div>
</div>

<script>
const API='api';
let state={lineas:[],buses:[],pilotos:[],parqueos:[],operadores:[],guardias:[]};
let currentLineaId=null;
let sim={running:false,lineaId:null,busData:null,estaciones:[],currentIdx:0,pasajeros:0,interval:null};

// datos iniciales en memoria para operadores y guardias
let opSeq=100,gdSeq=100;

async function api(endpoint,method='GET',body=null){
  const opts={method,headers:{'Content-Type':'application/json'}};
  if(body)opts.body=JSON.stringify(body);
  const res=await fetch(`${API}/${endpoint}`,opts);
  return res.json();
}

function estadoBus(b){const p=(b.ocupacion/b.capacidad)*100;if(p>=50)return'alerta';if(p<25&&b.ocupacion>0)return'espera';return'normal';}
function badgeEstado(e){
  if(e==='alerta')return'<span class="badge badge-red"><i class="ti ti-alert-triangle" style="font-size:10px"></i> Alerta</span>';
  if(e==='espera')return'<span class="badge badge-amber"><i class="ti ti-clock" style="font-size:10px"></i> +5 min</span>';
  return'<span class="badge badge-green">Normal</span>';
}
function turnoBadge(t){
  if(t==='Matutino')return`<span class="turno-badge turno-mat">${t}</span>`;
  if(t==='Vespertino')return`<span class="turno-badge turno-ves">${t}</span>`;
  return`<span class="turno-badge turno-noc">${t}</span>`;
}

function showSection(id,el,key){
  document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
  document.querySelectorAll('.bnav-item').forEach(n=>n.classList.remove('active'));
  document.getElementById('section-'+id).classList.add('active');
  if(el)el.classList.add('active');
  if(key){const b=document.getElementById('bnav-'+key);if(b)b.classList.add('active');}
  const titles={dashboard:'Dashboard general',simulacion:'Simulación de recorrido',lineas:'Líneas y estaciones',buses:'Control de buses',pilotos:'Gestión de pilotos',operadores:'Operadores de estación',guardias:'Guardias de seguridad',parqueos:'Parqueos'};
  document.getElementById('page-title').textContent=titles[id];
  if(id==='dashboard')loadDashboard();
  if(id==='simulacion')loadSimulacion();
  if(id==='lineas'){currentLineaId=null;cerrarDetalle();loadLineas();}
  if(id==='buses')loadBuses();
  if(id==='pilotos')loadPilotos();
  if(id==='operadores')loadOperadores();
  if(id==='guardias'){poblarEstacionesGuardias();loadGuardias();}
  if(id==='parqueos')loadParqueos();
}

// ── SIMULACIÓN ──
async function loadSimulacion(){
  if(!state.lineas.length){const[l,b,p]=await Promise.all([api('lineas.php'),api('buses.php'),api('pilotos.php')]);state.lineas=l;state.buses=b;state.pilotos=p;}
  const sel=document.getElementById('sim-linea-sel');
  sel.innerHTML='<option value="">— Seleccionar línea —</option>'+state.lineas.map(l=>`<option value="${l.id}">${l.nombre}</option>`).join('');
  document.getElementById('sim-speed').oninput=function(){const lb=['Muy lento','Lento','Normal','Rápido','Muy rápido'];document.getElementById('sim-speed-label').textContent=lb[this.value-1];};
}
function initSim(){
  const lineaId=document.getElementById('sim-linea-sel').value;if(!lineaId)return;
  stopSim();sim.lineaId=lineaId;
  const linea=state.lineas.find(l=>l.id==lineaId);sim.estaciones=linea?linea.estaciones:[];
  const busSel=document.getElementById('sim-bus-sel');
  const busesL=state.buses.filter(b=>b.linea_id==lineaId);
  busSel.innerHTML='<option value="">— Seleccionar bus —</option>'+busesL.map(b=>`<option value="${b.id}">${b.codigo} (cap. ${b.capacidad})</option>`).join('');
  renderRouteMap();document.getElementById('sim-info-grid').style.display='grid';document.getElementById('event-log').style.display='block';document.getElementById('log-items').innerHTML='';sim.currentIdx=0;sim.pasajeros=0;updateSimInfo();
}
function simBusChanged(){const busId=document.getElementById('sim-bus-sel').value;if(!busId)return;sim.busData=state.buses.find(b=>b.id==busId);if(sim.busData){sim.pasajeros=sim.busData.ocupacion||0;updateSimInfo();addLog(`Bus ${sim.busData.codigo} seleccionado. Piloto: ${sim.busData.piloto||'Sin asignar'}`,'info');}}
function renderRouteMap(){
  const map=document.getElementById('route-map');
  if(!sim.estaciones.length){map.innerHTML='<div style="text-align:center;color:#aaa;padding:20px;font-size:13px">Sin estaciones</div>';return;}
  let html='<div class="route-track">';
  sim.estaciones.forEach((e,i)=>{
    const op=state.operadores.find(o=>o.estacion_id==e.id);
    html+=`<div class="station-node" id="snode-${i}"><div class="station-circle" id="scircle-${i}"><i class="ti ti-map-pin" style="font-size:16px;color:#bbb"></i></div><div class="station-label">${e.nombre}</div>${op?`<div class="station-dist" style="color:var(--green)">👤 ${op.nombre.split(' ')[0]}</div>`:(i>0?`<div class="station-dist">${e.distancia_anterior}km</div>`:'')} </div>`;
    if(i<sim.estaciones.length-1)html+=`<div class="route-line" id="rline-${i}"></div>`;
  });
  html+='</div>';map.innerHTML=html;
}
function updateRouteMap(){
  sim.estaciones.forEach((e,i)=>{
    const c=document.getElementById(`scircle-${i}`);const l=document.getElementById(`rline-${i}`);if(!c)return;
    c.className='station-circle';
    if(i<sim.currentIdx){c.classList.add('visited');c.innerHTML='<i class="ti ti-check" style="font-size:14px;color:var(--green-dark)"></i>';if(l)l.className='route-line passed';}
    else if(i===sim.currentIdx){c.classList.add('active');c.innerHTML='🚌';if(l)l.className='route-line active-line';}
    else{c.innerHTML='<i class="ti ti-map-pin" style="font-size:16px;color:#bbb"></i>';if(l)l.className='route-line';}
  });
}
function updateSimInfo(){
  const est=sim.estaciones[sim.currentIdx];const next=sim.estaciones[sim.currentIdx+1];
  document.getElementById('si-estacion').textContent=est?est.nombre:'—';
  document.getElementById('si-siguiente').textContent=next?`Siguiente: ${next.nombre}`:'Última estación';
  const cap=sim.busData?sim.busData.capacidad:80;
  document.getElementById('si-pasajeros').textContent=sim.pasajeros;
  document.getElementById('si-bus').textContent=sim.busData?sim.busData.codigo:'—';
  document.getElementById('si-piloto').textContent=sim.busData?`Piloto: ${sim.busData.piloto||'Sin asignar'}`:'Piloto: —';
  const pct=Math.min(100,Math.round((sim.pasajeros/cap)*100));
  const bar=document.getElementById('si-occ-bar');bar.style.width=pct+'%';bar.style.background=pct>=50?'#E24B4A':pct>=25?'var(--green)':'#EF9F27';
}
function addLog(msg,type=''){
  const now=new Date();const time=now.toTimeString().slice(0,8);
  const div=document.getElementById('log-items');
  div.innerHTML=`<div class="log-item"><span class="log-time">${time}</span><span class="log-msg ${type}">${msg}</span></div>`+div.innerHTML;
}
function simStep(){
  if(!sim.busData){addLog('Seleccioná un bus primero','warn');stopSim();return;}
  const cap=sim.busData.capacidad;const est=sim.estaciones[sim.currentIdx];if(!est){stopSim();addLog('Recorrido completado ✓','info');return;}
  const bajan=Math.floor(Math.random()*Math.min(sim.pasajeros,15));const suben=Math.floor(Math.random()*20);
  sim.pasajeros=Math.min(cap,Math.max(0,sim.pasajeros-bajan+suben));
  const pct=(sim.pasajeros/cap)*100;
  const op=state.operadores.find(o=>o.estacion_id==est.id);
  addLog(`Llegó a ${est.nombre}${op?' (Op: '+op.nombre.split(' ')[0]+')'  :''} — ${bajan} bajan, ${suben} suben → ${sim.pasajeros} pasajeros`);
  if(pct>=50){addLog(`⚠ ALERTA en ${est.nombre}: ${Math.round(pct)}% ocupación. Se requiere bus adicional.`,'danger');document.getElementById(`scircle-${sim.currentIdx}`).classList.add('alert');const mc=document.getElementById('m-alertas').closest('.metric-card');if(mc){mc.classList.add('flash-red');setTimeout(()=>mc.classList.remove('flash-red'),700);}}
  if(pct<25&&sim.pasajeros>0)addLog(`⏱ Baja ocupación en ${est.nombre} (${Math.round(pct)}%) — esperará 5 min adicionales`,'warn');
  updateSimInfo();updateRouteMap();sim.currentIdx++;
  if(sim.currentIdx>=sim.estaciones.length){stopSim();addLog('✓ Recorrido completo. Bus regresa al parqueo.','info');setBadge('Completado','corriendo');}
}
function toggleSim(){if(!document.getElementById('sim-linea-sel').value)return;if(!document.getElementById('sim-bus-sel').value){addLog('Seleccioná un bus primero','warn');return;}sim.running?pauseSim():startSim();}
function startSim(){if(sim.currentIdx>=sim.estaciones.length){sim.currentIdx=0;sim.pasajeros=sim.busData?sim.busData.ocupacion||0:0;}sim.running=true;document.getElementById('sim-play-btn').innerHTML='<i class="ti ti-player-pause"></i>Pausar';setBadge('Corriendo','corriendo');const speeds=[4000,3000,2000,1200,700];const spd=speeds[parseInt(document.getElementById('sim-speed').value)-1];sim.interval=setInterval(simStep,spd);addLog('Simulación iniciada','info');}
function pauseSim(){sim.running=false;clearInterval(sim.interval);document.getElementById('sim-play-btn').innerHTML='<i class="ti ti-player-play"></i>Continuar';setBadge('Pausado','esperando');addLog('Simulación pausada');}
function stopSim(){sim.running=false;clearInterval(sim.interval);document.getElementById('sim-play-btn').innerHTML='<i class="ti ti-player-play"></i>Iniciar';setBadge('Detenido','detenido');}
function resetSim(){stopSim();sim.currentIdx=0;sim.pasajeros=sim.busData?sim.busData.ocupacion||0:0;renderRouteMap();updateSimInfo();document.getElementById('log-items').innerHTML='';addLog('Simulación reiniciada','info');}
function setBadge(txt,cls){const b=document.getElementById('sim-status-badge');b.textContent=txt;b.className='sim-status '+cls;}

// ── DASHBOARD ──
async function loadDashboard(){
  const[lineas,buses,pilotos]=await Promise.all([api('lineas.php'),api('buses.php'),api('pilotos.php')]);
  state.lineas=lineas;state.buses=buses;state.pilotos=pilotos;
  document.getElementById('m-lineas').textContent=lineas.length;
  document.getElementById('m-buses').textContent=buses.filter(b=>b.linea_id).length;
  document.getElementById('m-buses-sub').textContent=buses.length+' registrados';
  const act=pilotos.filter(p=>p.estado==='activo').length;
  document.getElementById('m-pilotos').textContent=act;
  document.getElementById('m-pilotos-sub').textContent=pilotos.length+' registrados';
  const alertas=buses.filter(b=>estadoBus(b)==='alerta');
  document.getElementById('m-alertas').textContent=alertas.length;
  document.getElementById('alert-count-text').textContent=alertas.length+' alerta'+(alertas.length!==1?'s':'');
  const al=document.getElementById('dash-alerts');
  if(!alertas.length)al.innerHTML='<p class="empty">Sin alertas activas</p>';
  else al.innerHTML=alertas.map(b=>`<div class="alert-item"><div class="alert-icon danger"><i class="ti ti-alert-triangle"></i></div><div class="alert-text"><p>${b.codigo} – ${b.linea||'Sin línea'}</p><span>Ocupación al ${Math.round((b.ocupacion/b.capacidad)*100)}% · Se requiere bus adicional</span></div></div>`).join('');
  document.getElementById('dash-lineas').innerHTML=lineas.map(l=>{const lb=buses.filter(b=>b.linea_id==l.id);const al=lb.some(b=>estadoBus(b)==='alerta');return`<tr><td style="font-weight:600">${l.nombre}</td><td>${l.estaciones.length}</td><td>${lb.length}</td><td>${al?'<span class="badge badge-red">Alerta</span>':'<span class="badge badge-green">Normal</span>'}</td></tr>`;}).join('');
  const[operadores,guardias]=await Promise.all([api('operadores.php'),api('guardias.php')]);
  state.operadores=operadores;state.guardias=guardias;
  const dop=document.getElementById('dash-operadores');
  dop.innerHTML=operadores.slice(0,4).map(o=>`<div class="person-card"><div class="avatar avatar-sm">${o.nombre.split(' ').slice(0,2).map(x=>x[0]).join('')}</div><div class="person-info"><p>${o.nombre}</p><span>${o.estacion||'Sin estación'}</span></div>${turnoBadge(o.turno)}</div>`).join('');
  const dgd=document.getElementById('dash-guardias');
  dgd.innerHTML=guardias.slice(0,4).map(g=>`<div class="person-card"><div class="avatar avatar-sm" style="background:#FFF3E0;color:#E65100">${g.nombre.split(' ').slice(0,2).map(x=>x[0]).join('')}</div><div class="person-info"><p>${g.nombre}</p><span>${g.estacion||'—'} · ${g.acceso||'—'}</span></div>${turnoBadge(g.turno)}</div>`).join('');
}

// ── LÍNEAS ──
async function loadLineas(){state.lineas=await api('lineas.php');renderLineas();}
function renderLineas(){
  const div=document.getElementById('lineas-list');
  if(!state.lineas.length){div.innerHTML='<p class="empty">No hay líneas registradas</p>';return;}
  div.innerHTML=state.lineas.map(l=>{
    const buses=state.buses.filter(b=>b.linea_id==l.id).length;
    return`<div class="linea-row" onclick="verLinea(${l.id})">
      <div style="display:flex;align-items:center;gap:10px"><div class="linea-dot"></div><div><div class="linea-nombre">${l.nombre}</div><div class="linea-meta">${l.municipalidad} · ${l.estaciones.length} estaciones · ${buses} buses</div></div></div>
      <button class="btn btn-danger btn-sm" onclick="event.stopPropagation();eliminarLinea(${l.id})"><i class="ti ti-trash"></i></button>
    </div>`;
  }).join('');
}
function verLinea(id){
  currentLineaId=id;const l=state.lineas.find(x=>x.id==id);
  document.getElementById('lineas-list').style.display='none';document.getElementById('lineas-header').style.display='none';document.getElementById('linea-detalle').style.display='block';
  document.getElementById('detalle-title').innerHTML=`<i class="ti ti-map-pin"></i>${l.nombre}`;
  renderEstaciones(l);renderLinea_buses(id);
}
function cerrarDetalle(){currentLineaId=null;document.getElementById('lineas-list').style.display='block';document.getElementById('lineas-header').style.display='flex';document.getElementById('linea-detalle').style.display='none';}
function renderEstaciones(l){
  const tbody=document.getElementById('estaciones-body');
  if(!l.estaciones.length){tbody.innerHTML='<tr><td colspan="8" class="empty">Sin estaciones</td></tr>';return;}
  tbody.innerHTML=l.estaciones.map((e,i)=>{
    const op=state.operadores.find(o=>o.estacion_id==e.id);
    return`<tr><td style="color:#aaa">${i+1}</td><td style="font-weight:600">${e.nombre}</td><td class="col-muni">${l.municipalidad}</td><td>${e.accesos}</td><td class="col-guardias">${e.guardias}</td><td>${i===0?'—':e.distancia_anterior+' km'}</td><td>${op?`<span class="badge badge-green">${op.nombre.split(' ')[0]}</span>`:'<span class="badge badge-gray">Sin operador</span>'}</td><td><button class="btn btn-danger btn-sm" onclick="eliminarEstacion(${e.id})"><i class="ti ti-trash"></i></button></td></tr>`;
  }).join('');
  const total=l.estaciones.reduce((a,e,i)=>a+(i===0?0:parseFloat(e.distancia_anterior)),0);
  document.getElementById('dist-total').textContent=total.toFixed(1)+' km';
  document.getElementById('buses-minmax').textContent=l.estaciones.length+' mín / '+(l.estaciones.length*2)+' máx';
}
function renderLinea_buses(lineaId){
  const buses=state.buses.filter(b=>b.linea_id==lineaId);const tbody=document.getElementById('linea-buses-body');
  if(!buses.length){tbody.innerHTML='<tr><td colspan="5" class="empty">No hay buses asignados</td></tr>';return;}
  tbody.innerHTML=buses.map(b=>{const pct=Math.round((b.ocupacion/b.capacidad)*100);const cls=pct>=50?'cap-danger':(pct<25&&b.ocupacion>0?'cap-warn':'cap-ok');return`<tr><td style="font-weight:600">${b.codigo}</td><td>${b.piloto||'—'}</td><td>${b.capacidad}</td><td><div style="display:flex;align-items:center;gap:8px"><div class="cap-bar"><div class="cap-fill ${cls}" style="width:${pct}%"></div></div><span style="font-size:12px;color:#888">${pct}%</span></div></td><td>${badgeEstado(estadoBus(b))}</td></tr>`;}).join('');
}

// ── BUSES ──
async function loadBuses(){
  state.buses=await api('buses.php');
  const sel=document.getElementById('bus-filter');const prev=sel.value;
  sel.innerHTML='<option value="">Todas las líneas</option>'+state.lineas.map(l=>`<option value="${l.id}">${l.nombre}</option>`).join('');sel.value=prev;filtrarBuses();
}
function filtrarBuses(){
  const search=(document.getElementById('bus-search').value||'').toLowerCase();const filter=document.getElementById('bus-filter').value;
  const filtered=state.buses.filter(b=>{const ms=b.codigo.toLowerCase().includes(search)||(b.piloto||'').toLowerCase().includes(search);const mf=!filter||b.linea_id==filter;return ms&&mf;});
  const tbody=document.getElementById('buses-body');
  if(!filtered.length)tbody.innerHTML='<tr><td colspan="8" class="empty">Sin resultados</td></tr>';
  else tbody.innerHTML=filtered.map(b=>{const pct=Math.round((b.ocupacion/b.capacidad)*100);const cls=pct>=50?'cap-danger':(pct<25&&b.ocupacion>0?'cap-warn':'cap-ok');return`<tr><td style="font-weight:600">${b.codigo}</td><td>${b.linea||'Sin línea'}</td><td>${b.piloto||'—'}</td><td>${b.capacidad}</td><td><div style="display:flex;align-items:center;gap:8px"><div class="cap-bar"><div class="cap-fill ${cls}" style="width:${pct}%"></div></div><span style="font-size:12px;color:#888">${pct}%</span></div></td><td>${b.parqueo||'—'}</td><td>${badgeEstado(estadoBus(b))}</td><td><button class="btn btn-danger btn-sm" onclick="eliminarBus(${b.id})"><i class="ti ti-trash"></i></button></td></tr>`;}).join('');
  const cards=document.getElementById('bus-cards');
  if(!filtered.length)cards.innerHTML='<p class="empty">Sin resultados</p>';
  else cards.innerHTML=filtered.map(b=>{const pct=Math.round((b.ocupacion/b.capacidad)*100);const cls=pct>=50?'cap-danger':(pct<25&&b.ocupacion>0?'cap-warn':'cap-ok');return`<div class="bus-card"><div class="bus-card-header"><span class="bus-card-code"><i class="ti ti-bus" style="color:var(--green);margin-right:6px"></i>${b.codigo}</span>${badgeEstado(estadoBus(b))}</div><div class="bus-card-row"><span>Línea</span><strong>${b.linea||'Sin línea'}</strong></div><div class="bus-card-row"><span>Piloto</span><strong>${b.piloto||'—'}</strong></div><div class="bus-card-row"><span>Ocupación</span><strong>${pct}%</strong></div><div class="cap-bar" style="width:100%;margin:6px 0 10px"><div class="cap-fill ${cls}" style="width:${pct}%"></div></div><button class="btn btn-danger btn-sm" style="width:100%;justify-content:center" onclick="eliminarBus(${b.id})"><i class="ti ti-trash"></i> Eliminar</button></div>`;}).join('');
}

// ── PILOTOS ──
async function loadPilotos(){state.pilotos=await api('pilotos.php');filtrarPilotos();}
function filtrarPilotos(){
  const search=(document.getElementById('pilot-search').value||'').toLowerCase();const filter=document.getElementById('pilot-filter').value;
  const filtered=state.pilotos.filter(p=>{const m=p.nombre.toLowerCase().includes(search)||(p.municipio_residencia||'').toLowerCase().includes(search);const f=!filter||p.estado===filter;return m&&f;});
  const list=document.getElementById('pilotos-list');
  if(!filtered.length){list.innerHTML='<p class="empty">Sin resultados</p>';return;}
  list.innerHTML=filtered.map(p=>{const ini=p.nombre.split(' ').slice(0,2).map(x=>x[0]).join('');const badge=p.estado==='activo'?'<span class="badge badge-green">Activo</span>':'<span class="badge badge-gray">Descanso</span>';return`<div class="pilot-card"><div class="avatar">${ini}</div><div class="pilot-info"><p>${p.nombre}</p><span>DPI: ${p.dpi||'—'} · ${p.municipio_residencia||'—'} · ${p.nivel_educativo}</span></div><div style="text-align:right;flex-shrink:0">${badge}<br><button class="btn btn-danger btn-sm" style="margin-top:8px" onclick="eliminarPiloto(${p.id})"><i class="ti ti-trash"></i></button></div></div>`;}).join('');
}

// ── OPERADORES ──
async function loadOperadores(){state.operadores=await api('operadores.php');filtrarOperadores();}
function filtrarOperadores(){
  const search=(document.getElementById('op-search').value||'').toLowerCase();const filter=document.getElementById('op-filter').value;
  const filtered=state.operadores.filter(o=>{const m=o.nombre.toLowerCase().includes(search)||(o.estacion||'').toLowerCase().includes(search);const f=!filter||o.turno===filter;return m&&f;});
  const list=document.getElementById('operadores-list');
  if(!filtered.length){list.innerHTML='<p class="empty">Sin operadores registrados</p>';return;}
  list.innerHTML=filtered.map(o=>{const ini=o.nombre.split(' ').slice(0,2).map(x=>x[0]).join('');return`<div class="person-card"><div class="avatar">${ini}</div><div class="person-info"><p>${o.nombre}</p><span>DPI: ${o.dpi||'—'} · Tel: ${o.telefono||'—'} · ${o.estacion||'Sin estación'}</span></div><div style="text-align:right;flex-shrink:0">${turnoBadge(o.turno)}<br><button class="btn btn-danger btn-sm" style="margin-top:8px" onclick="eliminarOperador(${o.id})"><i class="ti ti-trash"></i></button></div></div>`;}).join('');
}
function poblarEstacionesOperadores(){
  const sel=document.getElementById('f-op-estacion');
  const todasEst=state.lineas.flatMap(l=>l.estaciones.map(e=>({id:e.id,nombre:e.nombre,linea:l.nombre})));
  sel.innerHTML='<option value="">Sin asignar</option>'+todasEst.map(e=>`<option value="${e.id}" data-nombre="${e.nombre}">${e.nombre} (${e.linea})</option>`).join('');
}

// ── GUARDIAS ──
async function loadGuardias(){state.guardias=await api('guardias.php');filtrarGuardias();}
function filtrarGuardias(){
  const search=(document.getElementById('gd-search').value||'').toLowerCase();const filter=document.getElementById('gd-filter').value;
  const filtered=state.guardias.filter(g=>{const m=g.nombre.toLowerCase().includes(search)||(g.estacion||'').toLowerCase().includes(search);const f=!filter||g.estacion_id==filter;return m&&f;});
  const list=document.getElementById('guardias-list');
  if(!filtered.length){list.innerHTML='<p class="empty">Sin guardias registrados</p>';return;}
  list.innerHTML=filtered.map(g=>{const ini=g.nombre.split(' ').slice(0,2).map(x=>x[0]).join('');return`<div class="person-card"><div class="avatar" style="background:#FFF3E0;color:#E65100">${ini}</div><div class="person-info"><p>${g.nombre}</p><span>${g.estacion||'—'} · ${g.acceso||'—'} · Tel: ${g.telefono||'—'}</span></div><div style="text-align:right;flex-shrink:0">${turnoBadge(g.turno)}<br><button class="btn btn-danger btn-sm" style="margin-top:8px" onclick="eliminarGuardia(${g.id})"><i class="ti ti-trash"></i></button></div></div>`;}).join('');
}
function poblarEstacionesGuardias(){
  const sel=document.getElementById('gd-filter');const selModal=document.getElementById('f-gd-estacion');
  const todasEst=state.lineas.flatMap(l=>l.estaciones.map(e=>({id:e.id,nombre:e.nombre})));
  sel.innerHTML='<option value="">Todas las estaciones</option>'+todasEst.map(e=>`<option value="${e.id}">${e.nombre}</option>`).join('');
  selModal.innerHTML='<option value="">Sin asignar</option>'+todasEst.map(e=>`<option value="${e.id}" data-nombre="${e.nombre}">${e.nombre}</option>`).join('');
}

// ── PARQUEOS ──
async function loadParqueos(){state.parqueos=await api('parqueos.php');renderParqueos();}
function renderParqueos(){
  const tbody=document.getElementById('parqueos-body');
  if(!state.parqueos.length){tbody.innerHTML='<tr><td colspan="7" class="empty">Sin parqueos</td></tr>';return;}
  tbody.innerHTML=state.parqueos.map(p=>{const disp=p.capacidad-p.asignados;const badge=disp>3?'<span class="badge badge-green">Disponible</span>':disp>0?'<span class="badge badge-amber">Casi lleno</span>':'<span class="badge badge-red">Lleno</span>';return`<tr><td style="font-weight:600">${p.codigo}</td><td>${p.nombre}</td><td class="col-muni">${p.municipalidad}</td><td>${p.capacidad}</td><td>${p.asignados}</td><td>${badge}</td><td><button class="btn btn-danger btn-sm" onclick="eliminarParqueo(${p.id})"><i class="ti ti-trash"></i></button></td></tr>`;}).join('');
}

// ── GUARDAR ──
async function guardarLinea(){const nombre=document.getElementById('f-linea-nombre').value.trim();if(!nombre){document.getElementById('e-linea-nombre').style.display='block';return;}document.getElementById('e-linea-nombre').style.display='none';await api('lineas.php','POST',{nombre,municipalidad:document.getElementById('f-linea-muni').value});document.getElementById('f-linea-nombre').value='';closeModal('modal-linea');await loadLineas();loadDashboard();}
async function guardarEstacion(){const nombre=document.getElementById('f-est-nombre').value.trim();if(!nombre){document.getElementById('e-est-nombre').style.display='block';return;}document.getElementById('e-est-nombre').style.display='none';await api('estaciones.php','POST',{nombre,linea_id:currentLineaId,accesos:parseInt(document.getElementById('f-est-accesos').value)||2,guardias:parseInt(document.getElementById('f-est-guardias').value)||1,distancia_anterior:parseFloat(document.getElementById('f-est-dist').value)||0});document.getElementById('f-est-nombre').value='';closeModal('modal-estacion');state.lineas=await api('lineas.php');const l=state.lineas.find(x=>x.id==currentLineaId);renderEstaciones(l);}
async function guardarBus(){const codigo=document.getElementById('f-bus-codigo').value.trim();if(!codigo){document.getElementById('e-bus-codigo').style.display='block';return;}document.getElementById('e-bus-codigo').style.display='none';await api('buses.php','POST',{codigo,linea_id:document.getElementById('f-bus-linea').value||null,piloto_id:document.getElementById('f-bus-piloto').value||null,parqueo_id:document.getElementById('f-bus-parqueo').value||null,capacidad:parseInt(document.getElementById('f-bus-cap').value)||80,ocupacion:parseInt(document.getElementById('f-bus-ocup').value)||0});document.getElementById('f-bus-codigo').value='';closeModal('modal-bus');loadBuses();}
async function guardarPiloto(){const nombre=document.getElementById('f-p-nombre').value.trim();if(!nombre){document.getElementById('e-p-nombre').style.display='block';return;}document.getElementById('e-p-nombre').style.display='none';await api('pilotos.php','POST',{nombre,dpi:document.getElementById('f-p-dpi').value,telefono:document.getElementById('f-p-tel').value,municipio_residencia:document.getElementById('f-p-muni').value,nivel_educativo:document.getElementById('f-p-edu').value,estado:document.getElementById('f-p-estado').value});document.getElementById('f-p-nombre').value='';closeModal('modal-piloto');loadPilotos();}
async function guardarParqueo(){const codigo=document.getElementById('f-pq-codigo').value.trim();const nombre=document.getElementById('f-pq-nombre').value.trim();let err=false;if(!codigo){document.getElementById('e-pq-codigo').style.display='block';err=true;}else document.getElementById('e-pq-codigo').style.display='none';if(!nombre){document.getElementById('e-pq-nombre').style.display='block';err=true;}else document.getElementById('e-pq-nombre').style.display='none';if(err)return;await api('parqueos.php','POST',{codigo,nombre,municipalidad:document.getElementById('f-pq-muni').value,capacidad:parseInt(document.getElementById('f-pq-cap').value)||10});document.getElementById('f-pq-codigo').value='';document.getElementById('f-pq-nombre').value='';closeModal('modal-parqueo');loadParqueos();}

async function guardarOperador(){
  const nombre=document.getElementById('f-op-nombre').value.trim();if(!nombre){document.getElementById('e-op-nombre').style.display='block';return;}document.getElementById('e-op-nombre').style.display='none';
  const estSel=document.getElementById('f-op-estacion');const estId=estSel.value;
  await api('operadores.php','POST',{nombre,dpi:document.getElementById('f-op-dpi').value,telefono:document.getElementById('f-op-tel').value,estacion_id:estId||null,turno:document.getElementById('f-op-turno').value});
  document.getElementById('f-op-nombre').value='';closeModal('modal-operador');loadOperadores();
}
async function guardarGuardia(){
  const nombre=document.getElementById('f-gd-nombre').value.trim();if(!nombre){document.getElementById('e-gd-nombre').style.display='block';return;}document.getElementById('e-gd-nombre').style.display='none';
  const estSel=document.getElementById('f-gd-estacion');const estId=estSel.value;
  await api('guardias.php','POST',{nombre,dpi:document.getElementById('f-gd-dpi').value,telefono:document.getElementById('f-gd-tel').value,estacion_id:estId||null,acceso:document.getElementById('f-gd-acceso').value,turno:document.getElementById('f-gd-turno').value});
  document.getElementById('f-gd-nombre').value='';closeModal('modal-guardia');loadGuardias();
}

// ── ELIMINAR ──
async function eliminarLinea(id){if(!confirm('¿Eliminar esta línea?'))return;await api('lineas.php?id='+id,'DELETE');loadLineas();loadDashboard();}
async function eliminarEstacion(id){if(!confirm('¿Eliminar esta estación?'))return;await api('estaciones.php?id='+id,'DELETE');state.lineas=await api('lineas.php');const l=state.lineas.find(x=>x.id==currentLineaId);renderEstaciones(l);}
async function eliminarBus(id){if(!confirm('¿Eliminar este bus?'))return;await api('buses.php?id='+id,'DELETE');loadBuses();}
async function eliminarPiloto(id){if(!confirm('¿Eliminar este piloto?'))return;await api('pilotos.php?id='+id,'DELETE');loadPilotos();}
async function eliminarParqueo(id){if(!confirm('¿Eliminar este parqueo?'))return;await api('parqueos.php?id='+id,'DELETE');loadParqueos();}
async function eliminarOperador(id){if(!confirm('¿Eliminar este operador?'))return;await api('operadores.php?id='+id,'DELETE');loadOperadores();}
async function eliminarGuardia(id){if(!confirm('¿Eliminar este guardia?'))return;await api('guardias.php?id='+id,'DELETE');loadGuardias();}

// ── MODALS ──
function openModal(id){
  if(id==='modal-bus'){document.getElementById('f-bus-linea').innerHTML='<option value="">Sin asignar</option>'+state.lineas.map(l=>`<option value="${l.id}">${l.nombre}</option>`).join('');document.getElementById('f-bus-piloto').innerHTML='<option value="">Sin piloto</option>'+state.pilotos.map(p=>`<option value="${p.id}">${p.nombre}</option>`).join('');document.getElementById('f-bus-parqueo').innerHTML='<option value="">Sin parqueo</option>'+state.parqueos.map(p=>`<option value="${p.id}">${p.codigo} – ${p.nombre}</option>`).join('');}
  if(id==='modal-operador')poblarEstacionesOperadores();
  if(id==='modal-guardia')poblarEstacionesGuardias();
  document.getElementById(id).classList.add('open');
}
function closeModal(id){document.getElementById(id).classList.remove('open');}

loadDashboard();
</script>
</body>
</html>
