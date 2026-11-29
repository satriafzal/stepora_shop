<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#f5f4f0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stepora — Wildly Comfortable Sneakers</title>
    <script>
        if (window.location.hostname === 'localhost') {
            window.location.replace(window.location.href.replace('//localhost', '//127.0.0.1'));
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#f5f4f0] text-[#212121] antialiased selection:bg-[#212121] selection:text-white">
    <div id="app"></div>
</body>
</html>
