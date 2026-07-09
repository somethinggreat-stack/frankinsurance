<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="robots" content="noindex, nofollow" />
<title>@yield('title', 'Lead Dashboard') · Frank Ibrahim Insurance</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;background:#eef2f8;color:#0f1b33;font-family:-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;font-size:14px}
  a{color:#072a63}
  .topbar{background:linear-gradient(135deg,#072a63,#041a3d);color:#fff;padding:16px 0}
  .wrap{max-width:1080px;margin:0 auto;padding:0 20px}
  .topbar .wrap{display:flex;align-items:center;justify-content:space-between;gap:16px}
  .tb-brand{font-size:16px;font-weight:800;letter-spacing:-.01em}
  .tb-brand span{color:#ff5a72}
  .tb-right{display:flex;align-items:center;gap:14px;font-size:13px;color:#c9d6ee}
  .tb-right form{margin:0}
  .logout{background:rgba(255,255,255,.12);border:0;color:#fff;cursor:pointer;padding:8px 14px;border-radius:9px;font-weight:600;font-size:13px}
  .logout:hover{background:rgba(255,255,255,.2)}
  main{padding:28px 0 60px}
  h1{font-size:22px;margin:0 0 4px}
  .muted{color:#6b7896}
  .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin:22px 0}
  .stat{background:#fff;border:1px solid #e4ecf7;border-radius:14px;padding:18px 20px}
  .stat b{display:block;font-size:26px;color:#041a3d}
  .stat span{font-size:12px;color:#8592ab;text-transform:uppercase;letter-spacing:.05em;font-weight:700}
  .toolbar{display:flex;gap:10px;margin:20px 0 14px;flex-wrap:wrap}
  .toolbar input{flex:1;min-width:200px;padding:11px 14px;border:1.5px solid #dce4f1;border-radius:10px;font-size:14px}
  .toolbar input:focus{outline:none;border-color:#072a63}
  .toolbar .btn{background:#072a63;color:#fff;border:0;padding:11px 20px;border-radius:10px;font-weight:700;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center}
  .panel{background:#fff;border:1px solid #e4ecf7;border-radius:14px;overflow:hidden}
  table{width:100%;border-collapse:collapse}
  th{text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:#8592ab;padding:13px 16px;border-bottom:1px solid #eef2f8;background:#f8fafd}
  td{padding:14px 16px;border-bottom:1px solid #f0f4fa;vertical-align:top}
  tr:last-child td{border-bottom:0}
  tr.row:hover{background:#f8fbff;cursor:pointer}
  .pill{display:inline-block;background:#eef4ff;color:#2657b8;font-size:11px;font-weight:700;padding:3px 9px;border-radius:999px;margin:0 4px 4px 0}
  .tag-file{background:#e8f5ee;color:#1a7f46}
  .name{font-weight:700;color:#041a3d}
  .empty{padding:60px 20px;text-align:center;color:#8592ab}
  .pager{display:flex;justify-content:center;margin-top:22px}
  .pager a,.pager span{margin:0 3px}
  .back{display:inline-block;margin-bottom:14px;color:#072a63;text-decoration:none;font-weight:600}
  .card{background:#fff;border:1px solid #e4ecf7;border-radius:14px;padding:26px 28px;margin-bottom:16px}
  .kv{display:grid;grid-template-columns:200px 1fr;gap:2px 18px}
  .kv dt{font-size:12px;color:#8592ab;text-transform:uppercase;letter-spacing:.04em;font-weight:700;padding:10px 0;border-bottom:1px solid #f2f5fb}
  .kv dd{margin:0;padding:10px 0;border-bottom:1px solid #f2f5fb;white-space:pre-line;color:#1f2a44}
  .btn-red{background:#e31837;color:#fff;text-decoration:none;padding:11px 20px;border-radius:10px;font-weight:700;display:inline-flex;align-items:center;gap:8px}
  .btn-red:hover{background:#c8102e}
  @media(max-width:780px){.stats{grid-template-columns:repeat(2,1fr)}.kv{grid-template-columns:1fr}.kv dt{border-bottom:0;padding-bottom:0}.hide-sm{display:none}}
</style>
</head>
<body>
  <div class="topbar">
    <div class="wrap">
      <div class="tb-brand">Frank Ibrahim <span>·</span> Lead Dashboard</div>
      <div class="tb-right">
        <span class="hide-sm">{{ session('admin_email') }}</span>
        <a href="{{ url('/') }}" style="color:#c9d6ee;text-decoration:none">View site</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="logout" type="submit">Sign out</button></form>
      </div>
    </div>
  </div>
  <main><div class="wrap">
    @yield('body')
  </div></main>
</body>
</html>
