<!doctype html>
<html lang="id" data-bs-theme="@yield('color-theme', 'light')">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · BookSwapping</title>
    @vite('resources/js/app.js')
</head>
<body class="@yield('body-class')">
    <a class="visually-hidden-focusable position-absolute top-0 start-0 z-3 bg-body p-2" href="#main-content">Lewati ke konten</a>
    @yield('body')
</body>
</html>
