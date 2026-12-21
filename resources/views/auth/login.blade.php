<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light">
<link rel="icon" href="data:,">
<title>Sign In — The Stove Club Admin</title>
<link rel="stylesheet" href="{{ asset('admin-assets/css/style.css') }}">
</head>
<body>
<div id="view-login" class="on">
  <div class="login-left">
    <div class="mark">
      <span class="flame"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c1 3-1.5 4.6-2.6 6C8.6 9.2 8 10.4 8 12a4.5 4.5 0 0 0 9 0c0-1.2-.4-2.2-1-3.1-.4 1-1 1.7-1.9 2.1.3-2.3-.6-5.4-2.1-7.5C11.6 3 12 2 12 2Z"/><path d="M12 22a7 7 0 0 1-7-7c0-2 1-3.7 2-5.2C6.6 11 6.5 12 6.7 13A5.3 5.3 0 0 0 12 17.5 5.3 5.3 0 0 0 17.3 13c.1-.8 0-1.7-.3-2.5 1.2 1.6 2 3.4 2 5.5a7 7 0 0 1-7 7Z" opacity=".45"/></svg></span>
      <div><h2 style="margin:0;font-size:23px;color:#fff">The Stove Club</h2><small style="font-size:10.5px;letter-spacing:.22em;color:#C9B96A;font-weight:700">ADMIN CONSOLE · KARACHI</small></div>
    </div>
    <h1>Run the kitchen.<br><em>We&rsquo;ll handle</em> the numbers.</h1>
    <p>Orders, menu, branches and reports for The Stove Club — one calm dashboard for the whole evening service, 7 PM to 2 AM.</p>
    <div class="login-feats"><span>Live order board</span><span>POS counter</span><span>Revenue reports</span><span>Delivery areas</span></div>
    <div class="login-meta">Shop No-16, Block 6, near Ibn-e-Sina Hospital, Gulshan-e-Iqbal, Karachi · 0311 8135074</div>
  </div>
  <div class="login-right">
    <form class="login-card" method="POST" action="{{ route('login') }}">
      @csrf
      <h2>Welcome back</h2>
      <p>Sign in to the admin console to manage tonight&rsquo;s service.</p>

      @if(session('status'))
        <div class="demo-note" style="background:var(--green-soft);color:var(--green-d);border-color:var(--green)">{{ session('status') }}</div>
      @endif

      <div class="field">
        <label for="li-email">Email</label>
        <input class="inp" id="li-email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="admin@thestoveclub.com.pk" autocomplete="username">
        @error('email')<div style="color:var(--red);font-size:12.5px;margin-top:4px">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="li-pass">Password</label>
        <input class="inp" id="li-pass" name="password" type="password" required placeholder="••••••••" autocomplete="current-password">
        @error('password')<div style="color:var(--red);font-size:12.5px;margin-top:4px">{{ $message }}</div>@enderror
      </div>
      <div class="login-links">
        <label class="check"><input type="checkbox" name="remember"> Remember me</label>
        @if (Route::has('password.request'))
          <a href="{{ route('password.request') }}">Forgot password?</a>
        @endif
      </div>
      <button class="btn btn-gold btn-block" type="submit" style="min-height:48px;font-size:15px">Sign In</button>
    </form>
  </div>
</div>
</body>
</html>
