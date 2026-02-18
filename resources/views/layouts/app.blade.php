<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'AHM')</title>
  <style>
    :root {
      --bg: #0b1118;
      --bg2: #111a25;
      --panel: #161f2b;
      --panel2: #101722;
      --text: #e8eef7;
      --muted: #9fb0c4;
      --accent: #22c55e;
      --accent-soft: rgba(34, 197, 94, 0.18);
      --danger: #ef4444;
      --danger-soft: rgba(239, 68, 68, 0.16);
      --border: #2b3a4d;
      --focus: #5eead4;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: "Noto Sans JP", "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif;
      background:
        radial-gradient(1000px 620px at 15% -20%, #173246 0%, transparent 70%),
        radial-gradient(1200px 700px at 120% 0%, #1b2a40 0%, transparent 65%),
        linear-gradient(160deg, var(--bg), var(--bg2));
      color: var(--text);
      min-height: 100vh;
      line-height: 1.55;
    }
    .container { max-width: 1280px; margin: 0 auto; padding: 22px 18px 36px; }
    .card {
      background: linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.01));
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 18px;
      box-shadow: 0 10px 35px rgba(0,0,0,0.30);
    }
    .row { display: grid; gap: 12px; }
    .row-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .metric-grid { display: grid; gap: 12px; grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .metric {
      padding: 14px;
      border: 1px solid var(--border);
      border-radius: 10px;
      background: linear-gradient(170deg, rgba(32,52,78,0.25), rgba(15,23,34,0.50));
    }
    .metric .k { font-size: 24px; font-weight: 800; color: var(--accent); letter-spacing: .3px; }
    .metric .v { font-size: 12px; color: var(--muted); margin-top: 4px; }
    .metric .s { font-size: 12px; color: #c6d4e3; margin-top: 8px; }
    .feature-grid { display:grid; gap:12px; grid-template-columns: repeat(3, minmax(0,1fr)); margin-top: 12px; }
    .feature {
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 14px;
      background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
    }
    .feature h3 { margin: 0 0 6px; font-size: 18px; }
    .feature p { margin: 0 0 10px; color: var(--muted); font-size: 13px; }
    .feature .actions { margin-top: 8px; }
    .page-head { display:flex; justify-content:space-between; align-items:flex-end; gap: 12px; margin-bottom: 14px; }
    .page-head h1 { margin: 0; font-size: 42px; letter-spacing: .2px; line-height: 1.12; }
    .page-head p { margin: 6px 0 0; color: var(--muted); font-size: 14px; }
    label { font-size: 13px; color: var(--muted); display: block; margin-bottom: 6px; font-weight: 600; }
    input {
      width: 100%;
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 10px 12px;
      background: #0b1320;
      color: var(--text);
    }
    select, textarea {
      width: 100%;
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 10px 12px;
      background: #0b1320;
      color: var(--text);
    }
    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: var(--focus);
      box-shadow: 0 0 0 3px rgba(94, 234, 212, 0.15);
    }
    textarea { min-height: 90px; resize: vertical; }
    .btn {
      border: 0;
      border-radius: 8px;
      padding: 10px 16px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      white-space: nowrap;
      writing-mode: horizontal-tb;
      text-orientation: mixed;
      line-height: 1.25;
      text-decoration: none;
    }
    .btn-primary { background: var(--accent); color: #0b1310; }
    .btn-secondary { background: #2a3446; color: var(--text); border: 1px solid #34455b; }
    .btn-danger { background: #7f1d1d; color: #fee2e2; border: 1px solid #991b1b; }
    .btn-sm { padding: 8px 11px; font-size: 13px; border-radius: 7px; }
    .actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
    .actions-nowrap { display: flex; gap: 8px; align-items: center; flex-wrap: nowrap; }
    .actions form, .actions-nowrap form { margin: 0; }
    .chip {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 999px;
      border: 1px solid var(--border);
      padding: 3px 9px;
      font-size: 12px;
      font-weight: 800;
      white-space: nowrap;
      letter-spacing: .15px;
    }
    .chip-default { background: rgba(43,58,77,.38); color: #dce8f5; }
    .chip-success { background: rgba(16,185,129,.18); color: #b7f7dc; border-color: rgba(16,185,129,.35); }
    .chip-info { background: rgba(56,189,248,.18); color: #d2f1ff; border-color: rgba(56,189,248,.35); }
    .chip-danger { background: rgba(239,68,68,.18); color: #ffd5d5; border-color: rgba(239,68,68,.35); }
    .chip-warning { background: rgba(234,179,8,.20); color: #ffefb4; border-color: rgba(234,179,8,.35); }
    .error { color: #fecaca; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.45); border-radius: 8px; padding: 10px; }
    .notice { color: #d1fae5; background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.45); border-radius: 8px; padding: 10px; }
    .muted { color: var(--muted); font-size: 13px; }
    .badge { display: inline-block; padding: 4px 8px; border-radius: 999px; font-size: 12px; background: #1f3143; color: #d0e3f8; font-weight: 700; }
    .table-wrap { overflow: auto; border: 1px solid var(--border); border-radius: 10px; background: rgba(8,13,20,0.28); }
    .table { width: 100%; min-width: 980px; border-collapse: collapse; }
    .table th, .table td {
      text-align: left;
      padding: 10px 11px;
      border-bottom: 1px solid var(--border);
      vertical-align: top;
      white-space: nowrap;
      writing-mode: horizontal-tb;
      text-orientation: mixed;
      word-break: keep-all;
      overflow-wrap: normal;
    }
    .table th { color: var(--muted); font-size: 12px; font-weight: 700; letter-spacing: .2px; }
    .table td.cell-wrap { white-space: normal; word-break: break-word; min-width: 180px; }
    .table td:last-child, .table th:last-child { border-right: 0; }
    .toolbar { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 10px; margin-bottom: 12px; }
    .toolbar .full { grid-column: 1 / -1; }
    .pager { display: flex; gap: 8px; align-items: center; margin-top: 12px; }
    .pager a, .pager span { padding: 6px 11px; border: 1px solid var(--border); border-radius: 8px; color: var(--text); text-decoration: none; white-space: nowrap; }
    .pager .disabled { opacity: .5; pointer-events: none; }
    .topnav { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 12px; }
    .topnav a {
      text-decoration: none;
      border: 1px solid #324455;
      border-radius: 10px;
      padding: 8px 13px;
      color: #d9e5f2;
      background: rgba(11, 19, 31, 0.55);
      white-space: nowrap;
      font-weight: 700;
    }
    .topnav a.active {
      border-color: #1bbf63;
      color: #e8fff2;
      background: linear-gradient(180deg, rgba(34,197,94,0.24), rgba(34,197,94,0.12));
      box-shadow: inset 0 0 0 1px rgba(34,197,94,0.15);
    }
    .legend { display:flex; flex-wrap:wrap; gap:8px; margin: 10px 0 0; }
    .legend span { font-size: 12px; padding: 4px 8px; border-radius: 999px; border: 1px solid var(--border); background: rgba(255,255,255,0.03); color: #c5d3e3; }
    .text-right { text-align: right; }
    .w-120 { min-width: 120px; }
    .w-140 { min-width: 140px; }
    .w-180 { min-width: 180px; }
    .w-220 { min-width: 220px; }
    a { color: #7dd3fc; }
    @media (max-width: 980px) {
      .row-4, .metric-grid { grid-template-columns: 1fr 1fr; }
      .toolbar { grid-template-columns: 1fr 1fr; }
      .feature-grid { grid-template-columns: 1fr; }
      .page-head h1 { font-size: 34px; }
    }
    @media (max-width: 620px) {
      .row-4, .metric-grid, .toolbar { grid-template-columns: 1fr; }
      .container { padding: 16px 12px 28px; }
      .page-head { align-items: flex-start; flex-direction: column; }
      .page-head h1 { font-size: 30px; }
    }
  </style>
</head>
<body>
  <div class="container">
    @if (session('success'))
      <div class="notice" style="margin-bottom: 12px;">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
      <div class="error" style="margin-bottom: 12px;">
        <ul style="margin:0; padding-left:18px;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    @yield('content')
  </div>
</body>
</html>
