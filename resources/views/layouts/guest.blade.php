<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('app.name') }}</title>
<link rel="stylesheet" href="{{ asset('admin-assets/css/style.css') }}">
</head>
<body>
<main style="max-width:420px;margin:8vh auto;padding:0 16px">
  <div class="login-card">{{ $slot }}</div>
</main>
</body>
</html>
