<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kampus App')</title>
</head>
<body>
    <main style="max-width: 900px; margin: 2rem auto; font-family: sans-serif">
        @if (session('success'))
        <p style="color: green">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>