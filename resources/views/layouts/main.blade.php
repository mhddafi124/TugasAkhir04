<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title')</title>

  {{-- Kalau nanti punya CSS --}}
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <header>
    <h1>Aplikasi Logistik</h1>
  </header>

  <main>
    @yield('content')
  </main>

  {{-- Kalau nanti punya JS --}}
  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
