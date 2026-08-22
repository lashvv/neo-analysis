<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>NASA NEO Analysis</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.scss', 'resources/css/home/home.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="home-page">

        <header class="home-header">
            <div class="home-header__title">NASA NEO Analysis</div>
        </header>

        <main class="home-intro">
            <h1 class="home-intro__heading">What is this?</h1>

            <p class="home-intro__text">
                This project explores over 51,000 recorded close approaches of near-Earth
                objects (asteroids and comets) to Earth, using data pulled directly from
                NASA/JPL's public Small-Body Database. The goal isn't just to make charts —
                it's to ask real questions about distance, speed, size, and detection
                patterns, and to actually test the answers rather than assume them.
            </p>

            <p class="home-intro__text">
                Along the way, several patterns that look astronomical at first glance
                turned out to be artifacts of telescope detection limits and observation
                bias instead. The full research walks through each finding, how it was
                tested, and what it actually means.
            </p>

            <a href="#" class="home-intro__cta">
                Explore the Research
            </a>
        </main>

    </div>
</body>
</html>