<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Blog</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
  @yield('content')
</body>
</html>
