<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Anime')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    @include('partials.navbar')

    <main class="container py-4" style="margin-top:80px">
        <aside class="mb-3">@yield('sidebar')</aside>
        <section>@yield('content')</section>
    </main>
</body>

</html>
