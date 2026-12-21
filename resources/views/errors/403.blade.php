<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>403 Forbidden — {{ config('app.name', 'The Stove Club') }}</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #f6f3ec;
      font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
      color: #1c2b22;
      padding: 20px;
    }
    .card {
      max-width: 480px;
      width: 100%;
      background: #fff;
      border: 1px solid #e7dfd0;
      border-radius: 16px;
      padding: 32px;
      text-align: center;
      box-shadow: 0 12px 30px rgba(28, 43, 34, 0.08);
    }
    .badge {
      display: inline-block;
      padding: 6px 14px;
      border-radius: 999px;
      background: #fdf2f2;
      color: #9b1c1c;
      font-weight: 700;
      font-size: 13px;
      margin-bottom: 14px;
    }
    h1 {
      margin: 0 0 10px;
      font-size: 22px;
      color: #1f4e3d;
    }
    p {
      margin: 0 0 22px;
      font-size: 14.5px;
      line-height: 1.55;
      color: #526058;
    }
    .actions {
      display: flex;
      gap: 10px;
      justify-content: center;
      flex-wrap: wrap;
    }
    .btn {
      display: inline-block;
      padding: 10px 18px;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
    }
    .btn-primary {
      background: #1f4e3d;
      color: #fff;
    }
    .btn-secondary {
      background: #f3efe6;
      color: #1c2b22;
      border: 1px solid #dfd7c5;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="badge">403 · Access Restricted</div>
    <h1>Wrong Account Role</h1>
    @auth
      <p>
        You are currently signed in as <strong>{{ auth()->user()->email }}</strong>
        ({{ auth()->user()->getRoleNames()->implode(', ') ?: 'No Role' }}),
        which does not have permission to open this page.
      </p>
    @else
      <p>{{ $exception->getMessage() ?: 'You do not have permission to access this page.' }}</p>
    @endauth

    <div class="actions">
      @auth
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Go to My Dashboard</a>
        <a href="{{ route('admin.login') }}" class="btn btn-secondary">Switch Account / Super Admin Login</a>
      @else
        <a href="{{ route('login') }}" class="btn btn-primary">Sign In</a>
      @endauth
    </div>
  </div>
</body>
</html>
