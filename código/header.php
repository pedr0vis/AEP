<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>nutrihealth - Exames e Laudos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    :root {
      color-scheme: dark light;
      --bg:#0f172a; --fg:#e5e7eb; --muted:#9ca3af;
      --surface:#0b1020; --surface-elev:#111827; --on-surface:var(--fg);
      --primary:#22c55e; --on-primary:#052e16;
      --danger:#dc2626; --on-danger:#ffffff;
      --hover:#1f2937; --border:#1f2937;
      --sidebar-w:260px; --sidebar-w-collapsed:76px; --topbar-h:56px;
    }
    @media (prefers-color-scheme: light) {
      :root:not(.theme-dark):not(.theme-light) {
        --bg:#f9fafb; --fg:#111827; --muted:#6b7280;
        --surface:#ffffff; --surface-elev:#ffffff; --on-surface:#111827;
        --primary:#16a34a; --on-primary:#052e16;
        --danger:#dc2626; --on-danger:#ffffff;
        --hover:#e5e7eb; --border:#d1d5db;
      }
    }
    .theme-light {
      --bg:#f9fafb; --fg:#111827; --muted:#6b7280;
      --surface:#ffffff; --surface-elev:#ffffff; --on-surface:#111827;
      --primary:#16a34a; --on-primary:#052e16;
      --danger:#dc2626; --on-danger:#ffffff;
      --hover:#e5e7eb; --border:#d1d5db;
    }
    *{box-sizing:border-box}
    html,body{margin:0;padding:0;height:100%;background:linear-gradient(180deg,var(--surface) 0%, var(--bg) 100%);color:var(--fg);font-family:Inter,system-ui,Segoe UI,Roboto,Arial,sans-serif}
    a{color:inherit;text-decoration:none}
    i[data-lucide]{width:18px;height:18px;display:inline-block;vertical-align:middle}
    .layout{display:flex;min-height:100dvh}
    aside.sidebar{position:fixed;inset:0 auto 0 0;width:var(--sidebar-w);background:var(--surface-elev);border-right:1px solid var(--border);padding:14px 12px;display:flex;flex-direction:column;gap:8px;transform:translateX(-100%);transition:transform .25s ease,width .25s ease;z-index:60;}
    .sidebar.open{ transform:translateX(0) }
    .sidebar .brand{display:flex;align-items:center;gap:10px;margin-bottom:6px;font-weight:700}
    .sidebar .badge{font-size:12px;background:rgba(34,197,94,.12);color:#065f46;padding:2px 8px;border-radius:999px;border:1px solid rgba(34,197,94,.25)}
    .nav-group{margin-top:8px;display:flex;flex-direction:column;gap:6px}
    .nav-item{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;background:transparent;border:1px solid transparent;color:var(--on-surface);}
    .nav-item:hover{background:var(--hover);border-color:var(--border)}
    .nav-item.active{background:rgba(34,197,94,.12);border-color:rgba(34,197,94,.25);color:#065f46}
    .nav-item .label{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    header.topbar{position:fixed;top:0;left:0;right:0;height:var(--topbar-h);display:flex;align-items:center;gap:10px;background:var(--surface-elev);border-bottom:1px solid var(--border);padding:0 12px;z-index:50;}
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;height:36px;padding:0 12px;border-radius:10px;border:1px solid var(--border);background:var(--surface-elev);color:var(--on-surface);cursor:pointer}
    .btn:hover{background:var(--hover)}
    .btn-primary{background:var(--primary);border-color:transparent;color:var(--on-primary);font-weight:600}
    .btn-primary:hover{filter:brightness(0.95)}
    .btn-danger{background:var(--danger);border-color:transparent;color:var(--on-danger);font-weight:600}
    .btn-danger:hover{filter:brightness(0.95)}
    main.content{flex:1;width:100%;padding:calc(var(--topbar-h) + 16px) 16px 24px}
    .page-head{margin:6px 0 12px;display:flex;align-items:center;gap:12px}
    .page-title{font-size:22px;font-weight:700}
    .page-sub{font-size:14px;color:var(--muted)}
    .overlay{position:fixed;inset:0;background:rgba(0,0,0,.35);opacity:0;pointer-events:none;transition:opacity .2s ease;z-index:55;}
    .overlay.show{opacity:1;pointer-events:auto}
    
    /* Estilos específicos da página de exames */
    .exam-container{max-width:1200px;margin:0 auto}
    .search-filter-bar{display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap}
    .search-box{flex:1;min-width:200px;position:relative}
    .search-box input{width:100%;height:40px;padding:0 12px 0 40px;border-radius:10px;border:1px solid var(--border);background:var(--surface-elev);color:var(--fg);font-size:14px}
    .search-box i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--muted)}
    .filter-select{height:40px;padding:0 32px 0 12px;border-radius:10px;border:1px solid var(--border);background:var(--surface-elev);color:var(--fg);font-size:14px;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 8px center;cursor:pointer}
    
    .upload-zone{background:var(--surface-elev);border:2px dashed var(--border);border-radius:12px;padding:40px 20px;text-align:center;margin-bottom:24px;cursor:pointer;transition:all .2s ease}
    .upload-zone:hover{border-color:var(--primary);background:rgba(34,197,94,.05)}
    .upload-zone.dragover{border-color:var(--primary);background:rgba(34,197,94,.1)}
    .upload-zone i{width:48px;height:48px;margin-bottom:12px;color:var(--muted)}
    .upload-zone h3{margin:0 0 8px;font-size:16px;font-weight:600}
    .upload-zone p{margin:0;color:var(--muted);font-size:14px}
    .upload-zone input[type="file"]{display:none}
    
    .files-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px;margin-bottom:24px}
    .file-card{background:var(--surface-elev);border:1px solid var(--border);border-radius:12px;padding:16px;transition:all .2s ease}
    .file-card:hover{border-color:var(--primary);box-shadow:0 4px 12px rgba(0,0,0,.1)}
    .file-card-header{display:flex;align-items:center;gap:12px;margin-bottom:12px}
    .file-icon{width:40px;height:40px;border-radius:8px;display:flex;align-items:center;justify-content:center;background:rgba(34,197,94,.12)}
    .file-icon i{width:20px;height:20px;color:var(--primary)}
    .file-info{flex:1;min-width:0}
    .file-name{font-weight:600;font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:2px}
    .file-meta{font-size:12px;color:var(--muted)}
    .file-actions{display:flex;gap:6px}
    .file-actions button{width:32px;height:32px;padding:0;border-radius:8px;display:flex;align-items:center;justify-content:center}
    .file-tags{display:flex;flex-wrap:wrap;gap:6px;margin-top:12px}
    .tag{font-size:11px;padding:4px 8px;border-radius:6px;background:rgba(34,197,94,.12);color:#065f46;border:1px solid rgba(34,197,94,.25)}
    .tag.urgent{background:rgba(220,38,38,.12);color:#991b1b;border-color:rgba(220,38,38,.25)}
    
    .stats-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px}
    .stat-card{background:var(--surface-elev);border:1px solid var(--border);border-radius:12px;padding:16px}
    .stat-value{font-size:28px;font-weight:700;margin-bottom:4px}
    .stat-label{font-size:13px;color:var(--muted)}
    .stat-icon{width:32px;height:32px;border-radius:8px;background:rgba(34,197,94,.12);display:flex;align-items:center;justify-content:center;margin-bottom:12px}
    .stat-icon i{color:var(--primary)}
    
    @media (min-width: 1024px){
      aside.sidebar{transform:none;}
      .overlay{display:none}
      .layout{padding-left:var(--sidebar-w)}
      body.sidebar-collapsed .layout{padding-left:var(--sidebar-w-collapsed)}
      body.sidebar-collapsed aside.sidebar{width:var(--sidebar-w-collapsed)}
      body.sidebar-collapsed .nav-item .label{display:none}
    }
    @media (max-width:640px){
      .files-grid{grid-template-columns:1fr}
      .stats-row{grid-template-columns:1fr}
      .search-filter-bar{flex-direction:column}
      .search-box{min-width:100%}
    }
  </style>
</head>
<body>
  <div class="layout">
    <aside class="sidebar" id="sidebar">
      <div class="brand">
        <i data-lucide="leaf"></i>
        <span class="label">nutrihealth</span>
        <span class="badge label">v1</span>
      </div>
      <nav class="nav-group">
        <a class="nav-item" href="/nutrihealth/public/?action=index"><i data-lucide="users"></i><span class="label">Usuários</span></a>
        <a class="nav-item active" href="#"><i data-lucide="file-text"></i><span class="label">Exames e Laudos</span></a>
        <a class="nav-item" href="#" onclick="Swal.fire('Em breve','Módulo de relatórios','info')"><i data-lucide="bar-chart-2"></i><span class="label">Relatórios</span></a>
      </nav>
    </aside>
    <div class="overlay" id="overlay"></div>
    <header class="topbar">
      <button class="btn" id="btnSidebar" aria-label="Alternar menu"><i data-lucide="menu"></i><span class="label">Menu</span></button>
      <div style="flex:1"></div>
      <button class="btn" id="btnTheme" title="Tema"><i data-lucide="sun"></i></button>
      <button class="btn btn-primary" onclick="document.getElementById('fileInput').click()"><i data-lucide="upload"></i> Upload</button>
    </header>
    <main class="content">
      <div class="page-head">
        <i data-lucide="file-text"></i>
        <div>
          <div class="page-title">Exames e Laudos</div>
          <div class="page-sub">Armazenamento e gestão de documentos médicos</div>
        </div>
      </div>

      <div class="exam-container">
        <div class="stats-row">
          <div class="stat-card">
            <div class="stat-icon"><i data-lucide="file-text"></i></div>
            <div class="stat-value">24</div>
            <div class="stat-label">Total de Arquivos</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i data-lucide="folder"></i></div>
            <div class="stat-value">8</div>
            <div class="stat-label">Pacientes</div>
          </div>
          <div class="stat-card">
            <div class="stat-icon"><i data-lucide="calendar"></i></div>
            <div class="stat-value">3</div>
            <div class="stat-label">Este Mês</div>
          </div>
        </div>

        <div class="upload-zone" id="uploadZone" onclick="document.getElementById('fileInput').click()">
          <i data-lucide="upload-cloud"></i>
          <h3>Arraste arquivos ou clique para enviar</h3>
          <p>PDF, JPG, PNG até 10MB</p>
          <input type="file" id="fileInput" multiple accept=".pdf,.jpg,.jpeg,.png" />
        </div>

        <div class="search-filter-bar">
          <div class="search-box">
            <i data-lucide="search"></i>
            <input type="text" id="searchInput" placeholder="Buscar por nome, paciente ou tipo..." />
          </div>
          <select class="filter-select" id="filterType">
            <option value="">Todos os Tipos</option>
            <option value="exame">Exames</option>
            <option value="laudo">Laudos</option>
            <option value="receita">Receitas</option>
          </select>
          <select class="filter-select" id="filterDate">
            <option value="">Todas as Datas</option>
            <option value="hoje">Hoje</option>
            <option value="semana">Esta Semana</option>
            <option value="mes">Este Mês</option>
          </select>
        </div>

        <div class="files-grid" id="filesGrid">
          <!-- Os arquivos serão inseridos aqui via JavaScript -->
        </div>
      </div>