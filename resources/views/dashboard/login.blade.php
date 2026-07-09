<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="robots" content="noindex, nofollow" />
<title>Sign in · Frank Ibrahim Insurance</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;
    font-family:-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;
    background:radial-gradient(1000px 600px at 80% -10%,rgba(227,24,55,.18),transparent 60%),linear-gradient(140deg,#072a63,#041a3d);color:#0f1b33}
  .card{width:100%;max-width:400px;background:#fff;border-radius:18px;padding:38px 34px;box-shadow:0 24px 60px rgba(0,0,0,.35)}
  .brand{font-size:19px;font-weight:800;color:#041a3d;letter-spacing:-.02em}
  .brand span{color:#e31837}
  .sub{color:#6b7896;font-size:13.5px;margin:6px 0 26px}
  label{display:block;font-size:12px;font-weight:700;color:#5b6884;text-transform:uppercase;letter-spacing:.05em;margin:0 0 7px}
  input{width:100%;padding:13px 14px;border:1.5px solid #dce4f1;border-radius:11px;font-size:15px;color:#0f1b33;margin-bottom:18px;transition:border-color .2s}
  input:focus{outline:none;border-color:#072a63}
  .btn{width:100%;border:0;cursor:pointer;padding:14px;border-radius:11px;background:#e31837;color:#fff;font-size:15px;font-weight:700;letter-spacing:.02em}
  .btn:hover{background:#c8102e}
  .err{background:#fdecef;border:1px solid #f7c3cd;color:#b31331;font-size:13.5px;padding:11px 14px;border-radius:10px;margin-bottom:20px}
  .foot{margin-top:22px;text-align:center;font-size:12px;color:#94a0b8}
  .foot a{color:#072a63;text-decoration:none;font-weight:600}
</style>
</head>
<body>
  <form class="card" method="POST" action="{{ route('admin.login.submit') }}">
    @csrf
    <div class="brand">Frank Ibrahim <span>·</span> Lead Dashboard</div>
    <div class="sub">Private access. Please sign in to continue.</div>

    @if($errors->any())
      <div class="err">{{ $errors->first() }}</div>
    @endif

    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@farmersagency.com" autofocus required />

    <label for="password">Password</label>
    <input id="password" type="password" name="password" placeholder="••••••••••" required />

    <button class="btn" type="submit">Sign in</button>

    <div class="foot"><a href="{{ url('/') }}">← Back to website</a></div>
  </form>
</body>
</html>
