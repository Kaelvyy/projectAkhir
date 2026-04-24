<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AbsenKu — Sistem Absensi Siswa</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  :root {
    --blue-50: #eff6ff;
    --blue-100: #dbeafe;
    --blue-200: #bfdbfe;
    --blue-400: #60a5fa;
    --blue-500: #3b82f6;
    --blue-600: #2563eb;
    --blue-700: #1d4ed8;
    --blue-800: #1e40af;
    --blue-900: #1e3a8a;
    --slate-50: #f8fafc;
    --slate-100: #f1f5f9;
    --slate-200: #e2e8f0;
    --slate-300: #cbd5e1;
    --slate-400: #94a3b8;
    --slate-500: #64748b;
    --slate-600: #475569;
    --slate-700: #334155;
    --slate-800: #1e293b;
    --slate-900: #0f172a;
    --green-100: #dcfce7;
    --green-500: #22c55e;
    --green-600: #16a34a;
    --yellow-100: #fef9c3;
    --yellow-500: #eab308;
    --orange-100: #ffedd5;
    --orange-500: #f97316;
    --red-100: #fee2e2;
    --red-500: #ef4444;
    --red-600: #dc2626;
    --sidebar-w: 256px;
    --topbar-h: 64px;
    --radius: 12px;
    --radius-sm: 8px;
    --shadow: 0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
    --shadow-md: 0 4px 12px rgba(0,0,0,.1), 0 8px 32px rgba(0,0,0,.08);
    --transition: .2s cubic-bezier(.4,0,.2,1);
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { font-size: 15px; scroll-behavior: smooth; }
  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--slate-50);
    color: var(--slate-800);
    line-height: 1.6;
    min-height: 100vh;
  }

  .hidden { display: none !important; }
  .fade-in { animation: fadeIn .35s ease both; }
  @keyframes fadeIn { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:none; } }

  /* ─── LOGIN PAGE ─── */
  #login-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, var(--blue-700), var(--blue-500));
  position: relative;
  overflow: hidden;
}
  
  .login-card {
    position: relative; background: #fff; border-radius: 20px;
    padding: 48px 40px 40px; width: 100%; max-width: 420px;
    box-shadow: 0 24px 80px rgba(0,0,0,.25);
    animation: slideUp .5s cubic-bezier(.4,0,.2,1) both;
  }
  @keyframes slideUp { from{opacity:0;transform:translateY(40px)} to{opacity:1;transform:none} }

  .login-logo { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; }
  .login-logo .logo-icon {
    width: 44px; height: 44px; border-radius: 12px;
    background: linear-gradient(135deg, var(--blue-600), var(--blue-400));
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 20px;
  }
  .login-logo .logo-text { font-size: 1.4rem; font-weight: 800; color: var(--slate-800); }
  .login-logo .logo-text span { color: var(--blue-600); }
  .login-headline { font-size: 1.25rem; font-weight: 700; color: var(--slate-800); margin-bottom: 4px; }
  .login-sub { font-size: .875rem; color: var(--slate-500); margin-bottom: 28px; }

  .form-group { margin-bottom: 18px; }
  .form-group label { display: block; font-size: .8rem; font-weight: 600; color: var(--slate-600); margin-bottom: 6px; letter-spacing: .04em; text-transform: uppercase; }
  .input-wrap { position: relative; }
  .input-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--slate-400); font-size: .9rem; }
  .input-wrap input {
    width: 100%; padding: 12px 14px 12px 40px;
    border: 1.5px solid var(--slate-200); border-radius: var(--radius-sm);
    font-family: inherit; font-size: .9rem; color: var(--slate-800);
    transition: border-color var(--transition), box-shadow var(--transition);
    background: var(--slate-50);
  }
  .input-wrap input:focus { outline: none; border-color: var(--blue-500); box-shadow: 0 0 0 3px rgba(59,130,246,.12); background: #fff; }
  .input-wrap .toggle-pw { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--slate-400); transition: color var(--transition); }
  .input-wrap .toggle-pw:hover { color: var(--blue-500); }

  .btn-login {
    width: 100%; padding: 13px;
    background: linear-gradient(135deg, var(--blue-600), var(--blue-500));
    color: #fff; border: none; border-radius: var(--radius-sm);
    font-family: inherit; font-size: .95rem; font-weight: 700;
    cursor: pointer; letter-spacing: .02em;
    transition: transform var(--transition), box-shadow var(--transition), filter var(--transition);
    box-shadow: 0 4px 16px rgba(37,99,235,.35); margin-top: 8px;
  }
  .btn-login:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(37,99,235,.4); filter: brightness(1.05); }
  .btn-login:active { transform: none; }

  .login-hint { font-size: .78rem; color: var(--slate-400); text-align: center; margin-top: 18px; }
  .login-hint code { font-family: 'DM Mono', monospace; background: var(--slate-100); padding: 2px 6px; border-radius: 4px; color: var(--slate-600); }

  /* ─── APP SHELL ─── */
  #app { display: flex; min-height: 100vh; }

  /* ─── SIDEBAR ─── */
  .sidebar {
    width: var(--sidebar-w); min-height: 100vh; background: var(--slate-900);
    display: flex; flex-direction: column;
    position: fixed; left: 0; top: 0; bottom: 0; z-index: 100;
    transition: transform var(--transition);
  }
  .sidebar-brand {
    padding: 22px 20px 18px; display: flex; align-items: center; gap: 11px;
    border-bottom: 1px solid rgba(255,255,255,.06);
  }
  .brand-icon {
    width: 36px; height: 36px; border-radius: 10px;
    background: linear-gradient(135deg, var(--blue-600), var(--blue-400));
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 16px; flex-shrink: 0;
  }
  .brand-name { font-size: 1.05rem; font-weight: 800; color: #fff; }
  .brand-name span { color: var(--blue-400); }

  .sidebar-nav { padding: 16px 12px; flex: 1; }
  .nav-label { font-size: .68rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--slate-500); padding: 0 8px; margin-bottom: 6px; margin-top: 12px; }
  .nav-item {
    display: flex; align-items: center; gap: 11px;
    padding: 10px 12px; border-radius: var(--radius-sm);
    color: var(--slate-400); font-size: .875rem; font-weight: 500;
    cursor: pointer; transition: all var(--transition);
    margin-bottom: 2px; user-select: none;
  }
  .nav-item i { width: 18px; text-align: center; font-size: .9rem; }
  .nav-item:hover { background: rgba(255,255,255,.06); color: #fff; }
  .nav-item.active { background: rgba(59,130,246,.18); color: var(--blue-400); font-weight: 600; }
  .nav-item.active i { color: var(--blue-400); }

  .sidebar-footer { padding: 16px 12px; border-top: 1px solid rgba(255,255,255,.06); }
  .user-info {
    display: flex; align-items: center; gap: 10px; padding: 10px;
    border-radius: var(--radius-sm); cursor: pointer; transition: background var(--transition);
  }
  .user-info:hover { background: rgba(255,255,255,.06); }
  .avatar {
    width: 34px; height: 34px; border-radius: 50%;
    background: linear-gradient(135deg, var(--blue-600), var(--blue-400));
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: .8rem; font-weight: 700; flex-shrink: 0;
  }
  .user-name { font-size: .83rem; font-weight: 600; color: #fff; }
  .user-role { font-size: .72rem; color: var(--slate-500); }
  .user-info .logout-btn { margin-left: auto; color: var(--slate-500); font-size: .85rem; transition: color var(--transition); }
  .user-info:hover .logout-btn { color: var(--red-500); }

  /* ─── MAIN CONTENT ─── */
  .main-content { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

  /* ─── TOPBAR ─── */
  .topbar {
    height: var(--topbar-h); background: #fff; border-bottom: 1px solid var(--slate-200);
    display: flex; align-items: center; padding: 0 28px;
    position: sticky; top: 0; z-index: 50; gap: 16px;
  }
  .hamburger { display: none; background: none; border: none; cursor: pointer; font-size: 1.2rem; color: var(--slate-600); padding: 6px; }
  .topbar-title { font-size: 1rem; font-weight: 700; color: var(--slate-800); flex: 1; }
  .topbar-right { display: flex; align-items: center; gap: 12px; }
  .topbar-date {
    font-size: .8rem; color: var(--slate-500); font-weight: 500;
    background: var(--slate-100); padding: 6px 12px; border-radius: 20px;
    display: flex; align-items: center; gap: 6px;
  }
  .topbar-clock { font-family: 'DM Mono', monospace; font-size: .82rem; color: var(--blue-600); font-weight: 500; background: var(--blue-50); padding: 6px 12px; border-radius: 20px; }

  /* ─── PAGE CONTENT ─── */
  .page { padding: 28px; display: none; }
  .page.active { display: block; animation: fadeIn .3s ease both; }

  /* ─── CARDS ─── */
  .card { background: #fff; border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; }
  .card-header {
    padding: 18px 22px; border-bottom: 1px solid var(--slate-100);
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
  }
  .card-title { font-size: .95rem; font-weight: 700; color: var(--slate-800); display: flex; align-items: center; gap: 8px; }
  .card-title i { color: var(--blue-500); }
  .card-body { padding: 22px; }

  /* ─── STAT CARDS ─── */
  .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 24px; }
  .stat-card {
    background: #fff; border-radius: var(--radius); padding: 22px; box-shadow: var(--shadow);
    display: flex; align-items: center; gap: 16px;
    transition: transform var(--transition), box-shadow var(--transition); cursor: default;
  }
  .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
  .stat-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
  .stat-icon.blue { background: var(--blue-100); color: var(--blue-600); }
  .stat-icon.green { background: var(--green-100); color: var(--green-600); }
  .stat-icon.orange { background: var(--orange-100); color: var(--orange-500); }
  .stat-icon.red { background: var(--red-100); color: var(--red-600); }
  .stat-num { font-size: 1.75rem; font-weight: 800; color: var(--slate-800); line-height: 1; }
  .stat-label { font-size: .78rem; color: var(--slate-500); font-weight: 500; margin-top: 3px; }

  /* ─── WELCOME BANNER ─── */
  .welcome-banner {
    background: linear-gradient(135deg, var(--blue-700) 0%, var(--blue-500) 60%, var(--blue-400) 100%);
    border-radius: var(--radius); padding: 28px 30px; color: #fff; margin-bottom: 24px;
    position: relative; overflow: hidden;
  }
  .welcome-banner::before { content:''; position:absolute; right:-40px; top:-40px; width:200px; height:200px; border-radius:50%; background: rgba(255,255,255,.07); }
  .welcome-banner::after { content:''; position:absolute; right:60px; bottom:-60px; width:150px; height:150px; border-radius:50%; background: rgba(255,255,255,.05); }
  .welcome-banner h2 { font-size: 1.35rem; font-weight: 800; margin-bottom: 4px; }
  .welcome-banner p { font-size: .875rem; opacity: .85; }
  .welcome-banner .wb-date { font-size: .8rem; opacity: .7; margin-top: 10px; font-family: 'DM Mono', monospace; }

  /* ─── TABLE ─── */
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: .875rem; }
  thead tr { background: var(--slate-50); }
  th { padding: 12px 16px; text-align: left; font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--slate-500); border-bottom: 1px solid var(--slate-200); white-space: nowrap; }
  td { padding: 13px 16px; border-bottom: 1px solid var(--slate-100); color: var(--slate-700); vertical-align: middle; }
  tbody tr:last-child td { border-bottom: none; }
  tbody tr { transition: background var(--transition); }
  tbody tr:hover td { background: var(--blue-50); }

  /* ─── BADGES ─── */
  .badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 20px; font-size: .72rem; font-weight: 700; letter-spacing: .03em; }
  .badge.hadir { background: var(--green-100); color: var(--green-600); }
  .badge.izin { background: var(--yellow-100); color: #a16207; }
  .badge.sakit { background: var(--orange-100); color: #c2410c; }
  .badge.alpha { background: var(--red-100); color: var(--red-600); }
  .badge.belum { background: var(--slate-100); color: var(--slate-500); }

  /* ─── BUTTONS ─── */
  .btn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 16px; border-radius: var(--radius-sm);
    font-family: inherit; font-size: .83rem; font-weight: 600;
    cursor: pointer; border: none; transition: all var(--transition); white-space: nowrap;
  }
  .btn-primary { background: var(--blue-600); color: #fff; box-shadow: 0 2px 8px rgba(37,99,235,.3); }
  .btn-primary:hover { background: var(--blue-700); box-shadow: 0 4px 14px rgba(37,99,235,.4); transform: translateY(-1px); }
  .btn-sm { padding: 6px 11px; font-size: .78rem; }
  .btn-hadir { background: var(--green-100); color: var(--green-600); }
  .btn-hadir:hover { background: #bbf7d0; }
  .btn-hadir.active-status { background: var(--green-500); color: #fff; }
  .btn-izin { background: var(--yellow-100); color: #854d0e; }
  .btn-izin:hover { background: #fef08a; }
  .btn-izin.active-status { background: var(--yellow-500); color: #fff; }
  .btn-sakit { background: var(--orange-100); color: #9a3412; }
  .btn-sakit:hover { background: #fed7aa; }
  .btn-sakit.active-status { background: var(--orange-500); color: #fff; }
  .btn-alpha { background: var(--red-100); color: var(--red-600); }
  .btn-alpha:hover { background: #fecaca; }
  .btn-alpha.active-status { background: var(--red-500); color: #fff; }
  .btn-cancel { background: var(--slate-100); color: var(--slate-600); }
  .btn-cancel:hover { background: var(--slate-200); }
  .btn-delete { background: var(--red-100); color: var(--red-600); }
  .btn-delete:hover { background: #fecaca; }

  /* ─── SEARCH + FILTER ─── */
  .table-toolbar { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
  .search-box { position: relative; flex: 1; min-width: 180px; }
  .search-box i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--slate-400); font-size: .85rem; }
  .search-box input {
    width: 100%; padding: 9px 14px 9px 36px;
    border: 1.5px solid var(--slate-200); border-radius: var(--radius-sm);
    font-family: inherit; font-size: .85rem; background: var(--slate-50);
    transition: border-color var(--transition);
  }
  .search-box input:focus { outline: none; border-color: var(--blue-400); background: #fff; }

  /* ─── MODAL ─── */
  .modal-overlay {
    position: fixed; inset: 0; z-index: 200;
    background: rgba(15,23,42,.45); backdrop-filter: blur(4px);
    display: flex; align-items: center; justify-content: center; padding: 20px;
  }
  .modal-box {
    background: #fff; border-radius: 16px; width: 100%; max-width: 480px;
    box-shadow: var(--shadow-md); animation: modalIn .25s cubic-bezier(.4,0,.2,1) both;
    max-height: 90vh; overflow-y: auto;
  }
  @keyframes modalIn { from{opacity:0;transform:scale(.95)translateY(10px)} to{opacity:1;transform:none} }
  .modal-header { padding: 20px 24px; border-bottom: 1px solid var(--slate-100); display: flex; align-items: center; justify-content: space-between; }
  .modal-title { font-size: 1rem; font-weight: 700; color: var(--slate-800); }
  .modal-close { background: none; border: none; cursor: pointer; color: var(--slate-400); font-size: 1.1rem; transition: color var(--transition); }
  .modal-close:hover { color: var(--red-500); }
  .modal-body { padding: 24px; }
  .modal-footer { padding: 16px 24px; border-top: 1px solid var(--slate-100); display: flex; gap: 10px; justify-content: flex-end; }

  .mform-group { margin-bottom: 16px; }
  .mform-group label { display: block; font-size: .78rem; font-weight: 600; color: var(--slate-600); margin-bottom: 6px; text-transform: uppercase; letter-spacing: .04em; }
  .mform-group input, .mform-group select {
    width: 100%; padding: 10px 14px;
    border: 1.5px solid var(--slate-200); border-radius: var(--radius-sm);
    font-family: inherit; font-size: .875rem; color: var(--slate-800);
    background: var(--slate-50); transition: border-color var(--transition);
  }
  .mform-group input:focus, .mform-group select:focus { outline: none; border-color: var(--blue-500); background: #fff; }

  /* ─── SECTION HEADER ─── */
  .section-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 20px; gap: 12px; flex-wrap: wrap; }
  .section-title { font-size: 1.2rem; font-weight: 800; color: var(--slate-800); }
  .section-sub { font-size: .825rem; color: var(--slate-500); margin-top: 2px; }

  /* ─── RESPONSIVE ─── */
  .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 99; }
  @media (max-width: 768px) {
    .sidebar { transform: translateX(-100%); }
    .sidebar.open { transform: none; }
    .sidebar-overlay.open { display: block; }
    .main-content { margin-left: 0; }
    .hamburger { display: flex; }
    .topbar { padding: 0 16px; }
    .page { padding: 16px; }
    .topbar-date { display: none; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .welcome-banner { padding: 20px; }
    .card-body { padding: 16px; }
    .modal-overlay { padding: 12px; }
    td .btn-group { flex-wrap: wrap; }
    .rfid-panel { flex-direction: column; }
    .rfid-quick-btns { justify-content: flex-start; }
  }
  @media (max-width: 480px) {
    .stats-grid { grid-template-columns: 1fr; }
    .stat-card { padding: 16px; }
    .stat-num { font-size: 1.5rem; }
  }

  .btn-group { display: flex; gap: 6px; flex-wrap: nowrap; }
  .filter-bar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
  .filter-bar input[type="date"] {
    padding: 8px 12px; border: 1.5px solid var(--slate-200); border-radius: var(--radius-sm);
    font-family: inherit; font-size: .85rem; color: var(--slate-700); background: var(--slate-50);
  }
  .filter-bar input[type="date"]:focus { outline: none; border-color: var(--blue-400); }

  .empty-state { text-align: center; padding: 48px 20px; color: var(--slate-400); }
  .empty-state i { font-size: 2.5rem; margin-bottom: 12px; display: block; }
  .empty-state p { font-size: .875rem; }

  tr.row-hadir td { background: rgba(34,197,94,.04); }
  tr.row-izin td { background: rgba(234,179,8,.04); }
  tr.row-sakit td { background: rgba(249,115,22,.04); }
  tr.row-alpha td { background: rgba(239,68,68,.04); }

  ::-webkit-scrollbar { width: 6px; height: 6px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: var(--slate-300); border-radius: 10px; }

  /* ═══════════════════════════════════════
     RFID SCANNER UI
  ═══════════════════════════════════════ */
  .rfid-panel {
    display: flex; align-items: stretch; gap: 16px;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    border-radius: var(--radius); padding: 20px 22px;
    margin-bottom: 20px; flex-wrap: wrap;
    box-shadow: 0 4px 20px rgba(0,0,0,.18);
    border: 1px solid rgba(255,255,255,.06);
  }
  .rfid-left {
    display: flex; flex-direction: column; justify-content: center; gap: 10px;
    flex: 1; min-width: 220px;
  }
  .rfid-label {
    display: flex; align-items: center; gap: 8px;
    font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em;
    color: var(--blue-400);
  }
  .rfid-label .dot {
    width: 8px; height: 8px; border-radius: 50%; background: var(--blue-400);
    animation: pulse-dot 1.5s ease-in-out infinite;
  }
  @keyframes pulse-dot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(.7)} }
  .rfid-input-row { display: flex; gap: 8px; align-items: center; }
  .rfid-input-wrap { position: relative; flex: 1; }
  .rfid-input-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--blue-400); font-size: .9rem; }
  .rfid-input {
    width: 100%; padding: 11px 14px 11px 38px;
    background: rgba(255,255,255,.07); border: 1.5px solid rgba(255,255,255,.1);
    border-radius: var(--radius-sm); color: #fff;
    font-family: 'DM Mono', monospace; font-size: .95rem; letter-spacing: .05em;
    transition: border-color var(--transition), background var(--transition);
  }
  .rfid-input::placeholder { color: rgba(255,255,255,.3); font-size: .82rem; }
  .rfid-input:focus { outline: none; border-color: var(--blue-400); background: rgba(255,255,255,.1); }
  .rfid-scan-btn {
    padding: 11px 18px; background: linear-gradient(135deg, var(--blue-600), var(--blue-500));
    border: none; border-radius: var(--radius-sm); color: #fff;
    font-family: inherit; font-size: .85rem; font-weight: 700;
    cursor: pointer; white-space: nowrap; transition: all var(--transition);
    display: flex; align-items: center; gap: 7px;
    box-shadow: 0 2px 10px rgba(37,99,235,.4);
  }
  .rfid-scan-btn:hover { filter: brightness(1.1); transform: translateY(-1px); box-shadow: 0 4px 16px rgba(37,99,235,.5); }
  .rfid-scan-btn:active { transform: none; }

  .rfid-divider {
    width: 1px; background: rgba(255,255,255,.08);
    margin: 0 4px; align-self: stretch;
  }
  .rfid-right {
    display: flex; flex-direction: column; justify-content: center; gap: 10px;
    min-width: 200px; flex: 1;
  }
  .rfid-right-label { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: rgba(255,255,255,.4); }
  .rfid-quick-btns { display: flex; flex-wrap: wrap; gap: 7px; }
  .rfid-quick-btn {
    padding: 6px 12px; background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.1); border-radius: 20px;
    color: rgba(255,255,255,.7); font-family: 'DM Mono', monospace;
    font-size: .72rem; cursor: pointer; transition: all var(--transition);
    letter-spacing: .04em;
  }
  .rfid-quick-btn:hover { background: rgba(59,130,246,.2); border-color: var(--blue-400); color: var(--blue-300); }
  .rfid-quick-btn .qb-name { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .7rem; color: rgba(255,255,255,.4); display: block; margin-top: 1px; }

  /* ─── RFID RESULT TOAST ─── */
  .rfid-result {
    position: fixed; bottom: 28px; right: 28px; z-index: 300;
    display: flex; align-items: center; gap: 14px;
    padding: 16px 20px; border-radius: 14px;
    box-shadow: 0 8px 32px rgba(0,0,0,.2);
    min-width: 300px; max-width: 420px;
    animation: toastIn .3s cubic-bezier(.4,0,.2,1) both;
    pointer-events: none;
  }
  @keyframes toastIn { from{opacity:0;transform:translateY(20px) scale(.95)} to{opacity:1;transform:none} }
  .rfid-result.success { background: linear-gradient(135deg, #065f46, #047857); color: #fff; border: 1px solid rgba(255,255,255,.12); }
  .rfid-result.error { background: linear-gradient(135deg, #7f1d1d, #991b1b); color: #fff; border: 1px solid rgba(255,255,255,.12); }
  .rfid-result .toast-icon { font-size: 1.5rem; flex-shrink: 0; }
  .rfid-result .toast-body .toast-title { font-weight: 700; font-size: .9rem; }
  .rfid-result .toast-body .toast-sub { font-size: .78rem; opacity: .8; margin-top: 2px; }
  .rfid-result .toast-uid { font-family: 'DM Mono', monospace; font-size: .72rem; opacity: .5; margin-top: 4px; }

  /* ─── RFID SCANNER ANIMATION on success row ─── */
  @keyframes rowFlash {
    0%   { background: rgba(34,197,94,.25); }
    100% { background: rgba(34,197,94,.04); }
  }
  tr.rfid-flash td { animation: rowFlash .8s ease forwards; }

  /* ─── UID badge in data siswa table ─── */
  .uid-badge {
    font-family: 'DM Mono', monospace; font-size: .72rem;
    background: var(--slate-100); color: var(--slate-500);
    padding: 3px 8px; border-radius: 6px; letter-spacing: .04em;
  }
</style>
</head>
<body>

<!-- ═══════════════ LOGIN PAGE ═══════════════ -->
<div id="login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
      <div class="logo-text">Absen<span>Ku</span></div>
    </div>
    <div class="login-headline">Selamat Datang!</div>
    <div class="login-sub">Masuk ke sistem absensi siswa digital</div>
    <div class="form-group">
      <label>Username</label>
      <div class="input-wrap">
        <i class="fas fa-user"></i>
        <input type="text" id="inp-user" placeholder="Masukkan username" autocomplete="off">
      </div>
    </div>
    <div class="form-group">
      <label>Password</label>
      <div class="input-wrap">
        <i class="fas fa-lock"></i>
        <input type="password" id="inp-pass" placeholder="Masukkan password">
        <span class="toggle-pw" onclick="togglePw()"><i class="fas fa-eye" id="pw-icon"></i></span>
      </div>
    </div>
    <button class="btn-login" onclick="doLogin()">
      <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
    </button>
    <div class="login-hint">
    username <code>admin</code> &nbsp;|&nbsp; password <code>admin123</code>
    </div>
  </div>
</div>

<!-- ═══════════════ APP SHELL ═══════════════ -->
<div id="app" class="hidden">
  <div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>

  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon"><i class="fas fa-graduation-cap"></i></div>
      <div class="brand-name">Absen<span>Ku</span></div>
    </div>
    <nav class="sidebar-nav">
      <div class="nav-label">Menu Utama</div>
      <div class="nav-item active" data-page="dashboard" onclick="navigate(this)"><i class="fas fa-home"></i> Dashboard</div>
      <div class="nav-item" data-page="siswa" onclick="navigate(this)"><i class="fas fa-users"></i> Data Siswa</div>
      <div class="nav-item" data-page="absensi" onclick="navigate(this)"><i class="fas fa-clipboard-check"></i> Absensi</div>
      <div class="nav-item" data-page="riwayat" onclick="navigate(this)"><i class="fas fa-history"></i> Riwayat</div>
    </nav>
    <div class="sidebar-footer">
      <div class="user-info" onclick="doLogout()">
        <div class="avatar">AD</div>
        <div>
          <div class="user-name">Administrator</div>
          <div class="user-role">Guru Wali Kelas</div>
        </div>
        <i class="fas fa-sign-out-alt logout-btn"></i>
      </div>
    </div>
  </aside>

  <div class="main-content">
    <div class="topbar">
      <button class="hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
      <div class="topbar-title" id="topbar-title">Dashboard</div>
      <div class="topbar-right">
        <div class="topbar-date"><i class="fas fa-calendar"></i><span id="top-date"></span></div>
        <div class="topbar-clock" id="top-clock">00:00:00</div>
      </div>
    </div>

    <!-- ── DASHBOARD ── -->
    <div class="page active" id="page-dashboard">
      <div class="welcome-banner">
        <h2>👋 Selamat Datang, Petugas Absensi!</h2>
        <p>Kelola data kehadiran siswa dengan mudah dan efisien.</p>
        <div class="wb-date" id="wb-date"></div>
      </div>
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon blue"><i class="fas fa-users"></i></div>
          <div><div class="stat-num" id="stat-total">36</div><div class="stat-label">Total Siswa</div></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
          <div><div class="stat-num" id="stat-hadir">0</div><div class="stat-label">Hadir Hari Ini</div></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon orange"><i class="fas fa-file-medical"></i></div>
          <div><div class="stat-num" id="stat-sakit">0</div><div class="stat-label">Sakit / Izin</div></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red"><i class="fas fa-times-circle"></i></div>
          <div><div class="stat-num" id="stat-alpha">0</div><div class="stat-label">Tidak Hadir</div></div>
        </div>
      </div>
      <div class="card">
        <div class="card-header">
          <div class="card-title"><i class="fas fa-chart-bar"></i> Ringkasan Absensi Hari Ini</div>
        </div>
        <div class="card-body">
          <div id="summary-empty" class="empty-state">
            <i class="fas fa-clipboard"></i>
            <p>Belum ada data absensi untuk hari ini.<br>Mulai absensi dari menu <strong>Absensi</strong>.</p>
          </div>
          <div class="table-wrap hidden" id="summary-table-wrap">
            <table id="summary-table">
              <thead><tr><th>#</th><th>Nama Siswa</th><th>Kelas</th><th>Status</th></tr></thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ── DATA SISWA ── -->
    <div class="page" id="page-siswa">
      <div class="section-header">
        <div>
          <div class="section-title">Data Siswa</div>
          <div class="section-sub">Kelola daftar siswa aktif</div>
        </div>
        <button class="btn btn-primary" onclick="openModal('add')">
          <i class="fas fa-plus"></i> Tambah Siswa
        </button>
      </div>
      <div class="card">
        <div class="card-header">
          <div class="card-title"><i class="fas fa-list"></i> Daftar Siswa</div>
          <div class="table-toolbar">
            <div class="search-box">
              <i class="fas fa-search"></i>
              <input type="text" id="search-siswa" placeholder="Cari nama..." oninput="renderSiswaTable()">
            </div>
          </div>
        </div>
        <div class="card-body" style="padding:0">
          <div class="table-wrap">
            <table id="siswa-table">
              <thead><tr><th>#</th><th>Nama Lengkap</th><th>Kelas</th><th>Jenis Kelamin</th><th>UID RFID</th></tr></thead>
              <tbody id="siswa-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ── ABSENSI ── -->
    <div class="page" id="page-absensi">
      <div class="section-header">
        <div>
          <div class="section-title">Absensi Harian</div>
          <div class="section-sub" id="abs-date-label">Tanggal: —</div>
        </div>
        <button class="btn btn-primary" onclick="saveAbsensi()">
          <i class="fas fa-save"></i> Simpan Absensi
        </button>
      </div>

      <!-- ══ RFID SCANNER PANEL ══ -->
      <div class="rfid-panel">
        <div class="rfid-left">
          <div class="rfid-label">
            <div class="dot"></div>
            <i class="fas fa-wifi"></i> Simulasi Scan Kartu RFID
          </div>
          <div class="rfid-input-row">
            <div class="rfid-input-wrap">
              <i class="fas fa-id-card"></i>
              <input
                type="text"
                id="rfid-input"
                class="rfid-input"
                placeholder="Ketik / scan UID kartu..."
                maxlength="20"
                onkeydown="if(event.key==='Enter') processRfid()"
                autocomplete="off"
              >
            </div>
            <button class="rfid-scan-btn" onclick="processRfid()">
              <i class="fas fa-bolt"></i> Scan
            </button>
          </div>
        </div>
        <div class="rfid-divider"></div>
        <div class="rfid-right">
          <div class="rfid-right-label"><i class="fas fa-mouse-pointer"></i> &nbsp;Klik cepat — simulasi tap kartu:</div>
          <div class="rfid-quick-btns" id="rfid-quick-btns"></div>
        </div>
      </div>
      <!-- ══ END RFID PANEL ══ -->

      <div class="card">
        <div class="card-body" style="padding:0">
          <div class="table-wrap">
            <table id="absensi-table">
              <thead><tr><th>#</th><th>Nama</th><th>Kelas</th><th>UID</th><th>Status</th><th>Tandai Kehadiran</th></tr></thead>
              <tbody id="absensi-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ── RIWAYAT ── -->
    <div class="page" id="page-riwayat">
      <div class="section-header">
        <div>
          <div class="section-title">Riwayat Absensi</div>
          <div class="section-sub">Rekap kehadiran berdasarkan tanggal</div>
        </div>
      </div>
      <div class="card">
        <div class="card-header">
          <div class="card-title"><i class="fas fa-filter"></i> Filter</div>
          <div class="filter-bar">
            <input type="date" id="filter-date" onchange="renderRiwayat()">
            <button class="btn btn-sm btn-cancel" onclick="clearFilter()"><i class="fas fa-times"></i> Reset</button>
          </div>
        </div>
        <div class="card-body" style="padding:0">
          <div class="table-wrap">
            <table>
              <thead><tr><th>#</th><th>Tanggal</th><th>Nama</th><th>Kelas</th><th>Status</th></tr></thead>
              <tbody id="riwayat-tbody"></tbody>
            </table>
          </div>
          <div id="riwayat-empty" class="empty-state hidden">
            <i class="fas fa-search"></i>
            <p>Tidak ada riwayat untuk tanggal tersebut.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ═══════ MODAL DATA SISWA ═══════ -->
<div class="modal-overlay hidden" id="modal-siswa">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title" id="modal-siswa-title">Tambah Siswa</div>
      <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="edit-idx">
      <div class="mform-group">
        <label>Nama Lengkap</label>
        <input type="text" id="f-nama" placeholder="Nama lengkap siswa">
      </div>
      <div class="mform-group">
        <label>Kelas</label>
        <select id="f-kelas">
          <option value="XI RPL 1">XI RPL 1</option>
        </select>
      </div>
      <div class="mform-group">
        <label>Jenis Kelamin</label>
        <select id="f-jk">
          <option value="">-- Pilih --</option>
          <option>Laki-laki</option>
          <option>Perempuan</option>
        </select>
      </div>
      <div class="mform-group">
        <label><i class="fas fa-id-card" style="color:var(--blue-500)"></i> UID Kartu RFID</label>
        <input type="text" id="f-uid" placeholder="Contoh: A1B2C3D4" maxlength="20" style="font-family:'DM Mono',monospace;letter-spacing:.06em">
        <div style="font-size:.75rem;color:var(--slate-400);margin-top:5px"><i class="fas fa-info-circle"></i> UID unik dari kartu/tag RFID siswa</div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-cancel" onclick="closeModal()">Batal</button>
      <button class="btn btn-primary" onclick="saveSiswa()"><i class="fas fa-save"></i> Simpan</button>
    </div>
  </div>
</div>

<!-- ═══════ MODAL CONFIRM DELETE ═══════ -->
<div class="modal-overlay hidden" id="modal-delete">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title" style="color:var(--red-600)"><i class="fas fa-trash"></i> Hapus Siswa</div>
      <button class="modal-close" onclick="closeDeleteModal()"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body">
      <p style="font-size:.9rem;color:var(--slate-600)">Apakah kamu yakin ingin menghapus siswa <strong id="delete-name"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
    </div>
    <div class="modal-footer">
      <button class="btn btn-cancel" onclick="closeDeleteModal()">Batal</button>
      <button class="btn btn-delete" onclick="confirmDelete()"><i class="fas fa-trash"></i> Hapus</button>
    </div>
  </div>
</div>

<script>
// ═══════════════════════════════════════════════
//  DATA & STATE
//  Setiap siswa sekarang memiliki atribut "uid" (UID RFID)
// ═══════════════════════════════════════════════
let siswaList = [
  {nama:'Abdul Rizky Ramadhan',      kelas:'XI RPL 1', jk:'Laki-laki',  uid:'A1B2C3D4'},
  {nama:'Abdullah Firdaus Charentyo',kelas:'XI RPL 1', jk:'Laki-laki',  uid:'B2C3D4E5'},
  {nama:'Abdurrahman',               kelas:'XI RPL 1', jk:'Laki-laki',  uid:'C3D4E5F6'},
  {nama:'Dewi Anggraini',            kelas:'XI RPL 1', jk:'Laki-laki',  uid:'D4E5F6A7'},
  {nama:'Achmad Dzaky Nur Zaini',    kelas:'XI RPL 1', jk:'Laki-laki',  uid:'E5F6A7B8'},
  {nama:'Nurul Hidayah',             kelas:'XI RPL 1', jk:'Laki-laki',  uid:'F6A7B8C9'},
  {nama:'Andi Pratama',              kelas:'XI RPL 1', jk:'Laki-laki',  uid:'A7B8C9D0'},
  {nama:'Fitri Rahayu',              kelas:'XI RPL 1', jk:'Perempuan',  uid:'B8C9D0E1'},
  {nama:'Dimas Saputra',             kelas:'XI RPL 1', jk:'Laki-laki',  uid:'C9D0E1F2'},
  {nama:'Maya Sari',                 kelas:'XI RPL 1', jk:'Perempuan',  uid:'D0E1F2A3'},
  {nama:'Bagas Prabowo',             kelas:'XI RPL 1', jk:'Laki-laki',  uid:'E1F2A3B4'},
  {nama:'Intan Permata',             kelas:'XI RPL 1', jk:'Perempuan',  uid:'F2A3B4C5'},
  {nama:'Fajar Nugroho',             kelas:'XI RPL 1', jk:'Laki-laki',  uid:'A3B4C5D6'},
  {nama:'Laila Azzahra',             kelas:'XI RPL 1', jk:'Perempuan',  uid:'B4C5D6E7'},
  {nama:'Rendi Kurniawan',           kelas:'XI RPL 1', jk:'Laki-laki',  uid:'C5D6E7F8'},
  {nama:'Putri Handayani',           kelas:'XI RPL 1', jk:'Perempuan',  uid:'D6E7F8A9'},
  {nama:'Galih Setiawan',            kelas:'XI RPL 1', jk:'Laki-laki',  uid:'E7F8A9B0'},
  {nama:'Anisa Rahmawati',           kelas:'XI RPL 1', jk:'Perempuan',  uid:'F8A9B0C1'},
  {nama:'Wahyu Hidayat',             kelas:'XI RPL 1', jk:'Laki-laki',  uid:'A9B0C1D2'},
  {nama:'Riska Amelia',              kelas:'XI RPL 1', jk:'Perempuan',  uid:'B0C1D2E3'},
  {nama:'Hendra Wijaya',             kelas:'XI RPL 1', jk:'Laki-laki',  uid:'C1D2E3F4'},
  {nama:'Nadia Safitri',             kelas:'XI RPL 1', jk:'Perempuan',  uid:'D2E3F4A5'},
  {nama:'Eko Prasetyo',              kelas:'XI RPL 1', jk:'Laki-laki',  uid:'E3F4A5B6'},
  {nama:'Sari Wulandari',            kelas:'XI RPL 1', jk:'Perempuan',  uid:'F4A5B6C7'},
  {nama:'Danang Saputra',            kelas:'XI RPL 1', jk:'Laki-laki',  uid:'A5B6C7D8'},
  {nama:'Mega Oktaviani',            kelas:'XI RPL 1', jk:'Perempuan',  uid:'B6C7D8E9'},
  {nama:'Irfan Maulana',             kelas:'XI RPL 1', jk:'Laki-laki',  uid:'C7D8E9F0'},
  {nama:'Dinda Permatasari',         kelas:'XI RPL 1', jk:'Perempuan',  uid:'D8E9F0A1'},
  {nama:'Yusuf Habibi',              kelas:'XI RPL 1', jk:'Laki-laki',  uid:'E9F0A1B2'},
  {nama:'Rina Fitriani',             kelas:'XI RPL 1', jk:'Perempuan',  uid:'F0A1B2C3'},
  {nama:'Arif Budiman',              kelas:'XI RPL 1', jk:'Laki-laki',  uid:'11223344'},
  {nama:'Cantika Dewi',              kelas:'XI RPL 1', jk:'Perempuan',  uid:'22334455'},
  {nama:'Satria Nugraha',            kelas:'XI RPL 1', jk:'Laki-laki',  uid:'33445566'},
  {nama:'Vira Anggraini',            kelas:'XI RPL 1', jk:'Perempuan',  uid:'44556677'},
  {nama:'Bagus Firmansyah',          kelas:'XI RPL 1', jk:'Laki-laki',  uid:'55667788'},
  {nama:'Hani Lestari',              kelas:'XI RPL 1', jk:'Perempuan',  uid:'66778899'},
];

let absensiData = {};
let todayAbsensi = {};
let deleteIdx = null;
let toastTimer = null;

// ═══════════════════════════════════════════════
//  AUTH
// ═══════════════════════════════════════════════
function togglePw() {
  const inp = document.getElementById('inp-pass');
  const icon = document.getElementById('pw-icon');
  if (inp.type === 'password') { inp.type = 'text'; icon.className = 'fas fa-eye-slash'; }
  else { inp.type = 'password'; icon.className = 'fas fa-eye'; }
}
function doLogin() {
  const u = document.getElementById('inp-user').value.trim();
  const p = document.getElementById('inp-pass').value.trim();
  if (u === 'admin' && p === 'admin123') {
    document.getElementById('login-page').classList.add('hidden');
    document.getElementById('app').classList.remove('hidden');
    initApp();
  } else {
    shake(document.querySelector('.login-card'));
    alert('Username atau password salah!');
  }
}
function shake(el) { el.style.animation = 'none'; el.offsetHeight; el.style.animation = 'shake .4s ease'; }
document.getElementById('inp-pass').addEventListener('keydown', e => { if(e.key==='Enter') doLogin(); });
document.getElementById('inp-user').addEventListener('keydown', e => { if(e.key==='Enter') document.getElementById('inp-pass').focus(); });
function doLogout() {
  if (confirm('Keluar dari sistem?')) {
    document.getElementById('app').classList.add('hidden');
    document.getElementById('login-page').classList.remove('hidden');
    document.getElementById('inp-user').value='';
    document.getElementById('inp-pass').value='';
  }
}

// ═══════════════════════════════════════════════
//  CLOCK + DATE
// ═══════════════════════════════════════════════
function initApp() {
  updateClock();
  setInterval(updateClock, 1000);
  renderSiswaTable();
  renderAbsensiTable();
  buildRfidQuickBtns();
  updateStats();
}
function updateClock() {
  const now = new Date();
  const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  const dateStr = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
  const timeStr = [now.getHours(),now.getMinutes(),now.getSeconds()].map(n=>String(n).padStart(2,'0')).join(':');
  document.getElementById('top-date').textContent = dateStr;
  document.getElementById('top-clock').textContent = timeStr;
  const wbd = document.getElementById('wb-date');
  if(wbd) wbd.textContent = `📅 ${dateStr} · ⏰ ${timeStr}`;
  const abl = document.getElementById('abs-date-label');
  if(abl) abl.textContent = `Tanggal: ${dateStr}`;
}
function todayKey() {
  const now = new Date();
  return `${now.getFullYear()}-${String(now.getMonth()+1).padStart(2,'0')}-${String(now.getDate()).padStart(2,'0')}`;
}

// ═══════════════════════════════════════════════
//  NAVIGATION
// ═══════════════════════════════════════════════
const pageTitles = {dashboard:'Dashboard',siswa:'Data Siswa',absensi:'Absensi',riwayat:'Riwayat Absensi'};
function navigate(el) {
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
  el.classList.add('active');
  const page = el.dataset.page;
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.getElementById('page-'+page).classList.add('active');
  document.getElementById('topbar-title').textContent = pageTitles[page];
  if(page==='riwayat') renderRiwayat();
  if(page==='dashboard') updateStats();
  closeSidebar();
}
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); document.getElementById('sidebar-overlay').classList.toggle('open'); }
function closeSidebar() { document.getElementById('sidebar').classList.remove('open'); document.getElementById('sidebar-overlay').classList.remove('open'); }

// ═══════════════════════════════════════════════
//  DATA SISWA  (UID column ditambahkan)
// ═══════════════════════════════════════════════
function renderSiswaTable() {
  const q = (document.getElementById('search-siswa').value||'').toLowerCase();
  const tbody = document.getElementById('siswa-tbody');
  let rows = '';
  const filtered = siswaList.filter(s=>s.nama.toLowerCase().includes(q));
  filtered.forEach((s,i) => {
    rows += `<tr>
      <td>${i+1}</td>
      <td><strong>${s.nama}</strong></td>
      <td><span class="badge belum">${s.kelas}</span></td>
      <td>${s.jk==='Laki-laki'?'<i class="fas fa-mars" style="color:var(--blue-500)"></i>':'<i class="fas fa-venus" style="color:#ec4899"></i>'} ${s.jk}</td>
      <td><span class="uid-badge">${s.uid || '—'}</span></td>
    </tr>`;
  });
  tbody.innerHTML = rows || `<tr><td colspan="5" class="empty-state" style="padding:32px;text-align:center;color:var(--slate-400)"><i class="fas fa-search"></i> Tidak ditemukan</td></tr>`;
  document.getElementById('stat-total').textContent = siswaList.length;
}

function openModal(mode, idx) {
  document.getElementById('modal-siswa').classList.remove('hidden');
  document.getElementById('edit-idx').value = mode==='edit' ? idx : '';
  document.getElementById('modal-siswa-title').textContent = mode==='edit' ? 'Edit Data Siswa' : 'Tambah Siswa Baru';
  if(mode==='edit' && idx!==undefined) {
    const s = siswaList[idx];
    document.getElementById('f-nama').value = s.nama;
    document.getElementById('f-kelas').value = s.kelas;
    document.getElementById('f-jk').value = s.jk;
    document.getElementById('f-uid').value = s.uid || '';
  } else {
    document.getElementById('f-nama').value='';
    document.getElementById('f-kelas').value='XI RPL 1';
    document.getElementById('f-jk').value='';
    document.getElementById('f-uid').value='';
  }
}
function closeModal() { document.getElementById('modal-siswa').classList.add('hidden'); }

function saveSiswa() {
  const nama = document.getElementById('f-nama').value.trim();
  const kelas = document.getElementById('f-kelas').value;
  const jk = document.getElementById('f-jk').value;
  const uid = document.getElementById('f-uid').value.trim().toUpperCase();
  if(!nama||!kelas||!jk) { alert('Semua field wajib diisi!'); return; }
  // Cek duplikat UID
  const idx = document.getElementById('edit-idx').value;
  if(uid) {
    const dup = siswaList.findIndex((s,i) => s.uid === uid && String(i) !== idx);
    if(dup !== -1) { alert(`UID "${uid}" sudah digunakan oleh ${siswaList[dup].nama}!`); return; }
  }
  if(idx!=='') {
    siswaList[parseInt(idx)] = {nama,kelas,jk,uid};
  } else {
    siswaList.push({nama,kelas,jk,uid});
  }
  closeModal();
  renderSiswaTable();
  renderAbsensiTable();
  buildRfidQuickBtns();
  updateStats();
}

function openDeleteModal(idx) { deleteIdx=idx; document.getElementById('delete-name').textContent=siswaList[idx].nama; document.getElementById('modal-delete').classList.remove('hidden'); }
function closeDeleteModal() { document.getElementById('modal-delete').classList.add('hidden'); deleteIdx=null; }
function confirmDelete() { if(deleteIdx!==null){ siswaList.splice(deleteIdx,1); renderSiswaTable(); renderAbsensiTable(); buildRfidQuickBtns(); updateStats(); } closeDeleteModal(); }

// ═══════════════════════════════════════════════
//  ABSENSI
// ═══════════════════════════════════════════════
const STATUS_MAP  = { hadir:'Hadir', izin:'Izin', sakit:'Sakit', alpha:'Alpha' };
const STATUS_ICON = { hadir:'check-circle', izin:'clock', sakit:'heart-pulse', alpha:'times-circle' };

function renderAbsensiTable() {
  const key = todayKey();
  if(!absensiData[key]) absensiData[key]={};
  todayAbsensi = absensiData[key];
  const tbody = document.getElementById('absensi-tbody');
  let rows='';
  siswaList.forEach((s,i) => {
    const st = todayAbsensi[s.nama] || null;
    const badge = st
      ? `<span class="badge ${st}"><i class="fas fa-${STATUS_ICON[st]}"></i>${STATUS_MAP[st]}</span>`
      : `<span class="badge belum"><i class="fas fa-minus"></i>Belum</span>`;
    const rowClass = st ? `row-${st}` : '';
    const safeId = s.nama.replace(/\s+/g,'-');
    rows += `<tr class="${rowClass}" id="abs-row-${safeId}">
      <td>${i+1}</td>
      <td><strong>${s.nama}</strong></td>
      <td>${s.kelas}</td>
      <td><span class="uid-badge">${s.uid || '—'}</span></td>
      <td id="abs-status-${safeId}">${badge}</td>
      <td>
        <div class="btn-group">
          ${['hadir','izin','sakit','alpha'].map(v=>`<button class="btn btn-sm btn-${v}${st===v?' active-status':''}" onclick="setAbsensi('${s.nama}','${v}')"><i class="fas fa-${STATUS_ICON[v]}"></i>${STATUS_MAP[v]}</button>`).join('')}
        </div>
      </td>
    </tr>`;
  });
  tbody.innerHTML = rows;
}

function setAbsensi(nama, status) {
  const key = todayKey();
  if(!absensiData[key]) absensiData[key]={};
  absensiData[key][nama] = status;
  todayAbsensi = absensiData[key];
  const safeId = nama.replace(/\s+/g,'-');
  const row = document.getElementById('abs-row-'+safeId);
  row.className = 'row-'+status;
  document.getElementById('abs-status-'+safeId).innerHTML =
    `<span class="badge ${status}"><i class="fas fa-${STATUS_ICON[status]}"></i>${STATUS_MAP[status]}</span>`;
  const btns = row.querySelectorAll('.btn-group button');
  const statuses = ['hadir','izin','sakit','alpha'];
  btns.forEach((b,i) => { b.className = `btn btn-sm btn-${statuses[i]}${statuses[i]===status?' active-status':''}`; });
  updateStats();
}

function saveAbsensi() {
  const key = todayKey();
  const filled = Object.keys(absensiData[key]||{}).length;
  if(filled===0){ alert('Belum ada absensi yang diisi!'); return; }
  alert(`✅ Absensi berhasil disimpan!\n${filled} dari ${siswaList.length} siswa tercatat.`);
  updateStats();
}

// ═══════════════════════════════════════════════
//  RFID  — Fitur Baru
// ═══════════════════════════════════════════════

/**
 * Proses UID RFID yang masuk:
 * - Cari siswa berdasarkan uid
 * - Jika ditemukan → setAbsensi sebagai 'hadir'
 * - Jika tidak → tampilkan notifikasi error
 */
function processRfid(uidParam) {
  const inputEl = document.getElementById('rfid-input');
  const rawUid = (uidParam || inputEl.value).trim().toUpperCase();

  if (!rawUid) {
    inputEl.focus();
    return;
  }

  // Cari siswa dengan uid yang cocok
  const siswa = siswaList.find(s => s.uid && s.uid.toUpperCase() === rawUid);

  if (siswa) {
    // Tandai hadir via fungsi yang sudah ada
    setAbsensi(siswa.nama, 'hadir');

    // Flash animasi pada baris tabel
    const safeId = siswa.nama.replace(/\s+/g,'-');
    const row = document.getElementById('abs-row-'+safeId);
    if (row) {
      row.classList.remove('rfid-flash');
      void row.offsetWidth; // reflow
      row.classList.add('rfid-flash');
      setTimeout(() => row.classList.remove('rfid-flash'), 900);

      // Scroll ke baris siswa yang terdeteksi
      row.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    showRfidToast('success', siswa.nama, siswa.kelas, rawUid);
  } else {
    showRfidToast('error', null, null, rawUid);
  }

  // Reset input
  inputEl.value = '';
  inputEl.focus();
}

/**
 * Tampilkan toast notifikasi RFID
 */
function showRfidToast(type, nama, kelas, uid) {
  // Hapus toast lama kalau ada
  const old = document.getElementById('rfid-toast');
  if (old) old.remove();
  if (toastTimer) clearTimeout(toastTimer);

  const toast = document.createElement('div');
  toast.id = 'rfid-toast';
  toast.className = `rfid-result ${type}`;

  if (type === 'success') {
    toast.innerHTML = `
      <div class="toast-icon"><i class="fas fa-circle-check"></i></div>
      <div class="toast-body">
        <div class="toast-title">✅ Kartu Terdeteksi — Hadir!</div>
        <div class="toast-sub">${nama} &nbsp;·&nbsp; ${kelas}</div>
        <div class="toast-uid">UID: ${uid}</div>
      </div>`;
  } else {
    toast.innerHTML = `
      <div class="toast-icon"><i class="fas fa-circle-xmark"></i></div>
      <div class="toast-body">
        <div class="toast-title">⚠️ Kartu Tidak Terdaftar</div>
        <div class="toast-sub">UID ini tidak ditemukan dalam data siswa.</div>
        <div class="toast-uid">UID: ${uid}</div>
      </div>`;
  }

  document.body.appendChild(toast);

  // Auto-dismiss setelah 3.5 detik
  toastTimer = setTimeout(() => {
    toast.style.transition = 'opacity .4s, transform .4s';
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(12px)';
    setTimeout(() => toast.remove(), 400);
  }, 3500);
}

/**
 * Bangun tombol cepat simulasi RFID (hanya 6 siswa pertama + berganti saat di-refresh)
 */
function buildRfidQuickBtns() {
  const wrap = document.getElementById('rfid-quick-btns');
  if (!wrap) return;
  // Tampilkan 6 siswa pertama yang punya UID sebagai tombol cepat
  const sample = siswaList.filter(s => s.uid).slice(0, 6);
  wrap.innerHTML = sample.map(s => `
    <button class="rfid-quick-btn" onclick="processRfid('${s.uid}')" title="${s.nama}">
      ${s.uid}
      <span class="qb-name">${s.nama.split(' ')[0]}</span>
    </button>`).join('');
}

// ═══════════════════════════════════════════════
//  STATS
// ═══════════════════════════════════════════════
function updateStats() {
  const key = todayKey();
  const data = absensiData[key]||{};
  let hadir=0,sakit=0,alpha=0;
  Object.values(data).forEach(s=>{ if(s==='hadir')hadir++; else if(s==='sakit'||s==='izin')sakit++; else if(s==='alpha')alpha++; });
  document.getElementById('stat-total').textContent = siswaList.length;
  document.getElementById('stat-hadir').textContent = hadir;
  document.getElementById('stat-sakit').textContent = sakit;
  document.getElementById('stat-alpha').textContent = alpha;
  const filled = Object.keys(data).length;
  const summaryWrap = document.getElementById('summary-table-wrap');
  const summaryEmpty = document.getElementById('summary-empty');
  if(filled===0){ summaryWrap.classList.add('hidden'); summaryEmpty.classList.remove('hidden'); return; }
  summaryWrap.classList.remove('hidden');
  summaryEmpty.classList.add('hidden');
  const tbody = document.querySelector('#summary-table tbody');
  let rows=''; let i=0;
  siswaList.forEach(s => {
    const st = data[s.nama];
    if(!st) return;
    i++;
    rows+=`<tr><td>${i}</td><td><strong>${s.nama}</strong></td><td>${s.kelas}</td><td><span class="badge ${st}"><i class="fas fa-${STATUS_ICON[st]}"></i>${STATUS_MAP[st]}</span></td></tr>`;
  });
  tbody.innerHTML = rows;
}

// ═══════════════════════════════════════════════
//  RIWAYAT
// ═══════════════════════════════════════════════
function renderRiwayat() {
  const filterDate = document.getElementById('filter-date').value;
  const tbody = document.getElementById('riwayat-tbody');
  const empty = document.getElementById('riwayat-empty');
  let rows=''; let i=0;
  const keys = filterDate ? [filterDate] : Object.keys(absensiData).sort().reverse();
  keys.forEach(dateKey => {
    const data = absensiData[dateKey]||{};
    if(Object.keys(data).length===0) return;
    siswaList.forEach(s=>{
      const st=data[s.nama];
      if(!st) return;
      i++;
      rows+=`<tr class="row-${st}">
        <td>${i}</td>
        <td><span style="font-family:'DM Mono',monospace;font-size:.8rem">${formatDate(dateKey)}</span></td>
        <td><strong>${s.nama}</strong></td>
        <td>${s.kelas}</td>
        <td><span class="badge ${st}"><i class="fas fa-${STATUS_ICON[st]}"></i>${STATUS_MAP[st]}</span></td>
      </tr>`;
    });
  });
  tbody.innerHTML = rows;
  if(i===0){ empty.classList.remove('hidden'); } else { empty.classList.add('hidden'); }
}

function formatDate(key){
  if(!key) return '-';
  const [y,m,d]=key.split('-');
  const months=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
  return `${parseInt(d)} ${months[parseInt(m)-1]} ${y}`;
}
function clearFilter(){ document.getElementById('filter-date').value=''; renderRiwayat(); }

// Pre-populate dummy history
(function seedDummy(){
  const today = new Date();
  for(let d=1;d<=3;d++){
    const dt=new Date(today); dt.setDate(dt.getDate()-d);
    const key=`${dt.getFullYear()}-${String(dt.getMonth()+1).padStart(2,'0')}-${String(dt.getDate()).padStart(2,'0')}`;
    absensiData[key]={};
    const statuses=['hadir','hadir','hadir','hadir','izin','sakit','hadir','hadir','hadir','hadir','alpha','hadir'];
    siswaList.forEach((s,i)=>{ absensiData[key][s.nama]=statuses[i%statuses.length]; });
  }
})();

// Shake animation
const style=document.createElement('style');
style.textContent='@keyframes shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-8px)}40%{transform:translateX(8px)}60%{transform:translateX(-6px)}80%{transform:translateX(6px)}}';
document.head.appendChild(style);
</script>
</body>
</html>