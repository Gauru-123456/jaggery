<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mithās — Heritage Jaggery, Slow-Cooked & Pure')</title>
    <meta name="description" content="@yield('meta_description', 'Artisan jaggery handcrafted in copper kettles. Pure, unrefined sweetness from farmer families across the Deccan.')">
    <meta name="author" content="Mithās Jaggery Co.">
    <meta property="og:title" content="@yield('title', 'Mithās — Heritage Jaggery, Slow-Cooked & Pure')">
    <meta property="og:description" content="Artisan jaggery handcrafted in copper kettles. Pure, unrefined sweetness from farmer families across the Deccan.">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Mithās — Heritage Jaggery, Slow-Cooked & Pure')">
    <meta name="twitter:description" content="Artisan jaggery handcrafted in copper kettles. Pure, unrefined sweetness from farmer families across the Deccan.">
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js for interactive components -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>
    <div class="flex min-h-screen flex-col">
        {{-- Site Header --}}
        @include('components.site-header')
        
        {{-- Main Content --}}
        <main class="flex-1">
            @yield('content')
        </main>
        
        {{-- Site Footer --}}
        @include('components.site-footer')
    </div>
</body>
</html>
