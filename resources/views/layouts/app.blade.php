<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard</title>
    
    <!-- Script Tema Bawaan Template -->
    <script>
        !function(){try{var t=localStorage.getItem("dash26-theme"),e=window.matchMedia("(prefers-color-scheme: dark)").matches;document.documentElement.setAttribute("data-theme",t||(e?"dark":"light"))}catch(t){document.documentElement.setAttribute("data-theme","light")}}()
    </script>
    
    <!-- 1. BUNGKUS SCRIPT DENGAN asset() -->
    <script defer="defer" src="{{ asset('runtime.js') }}"></script>
    <script defer="defer" src="{{ asset('vendor-fullcalendar.js') }}"></script>
    <script defer="defer" src="{{ asset('vendor-chartjs.js') }}"></script>
    <script defer="defer" src="{{ asset('vendors.js') }}"></script>
    <script defer="defer" src="{{ asset('2026.js') }}"></script>
    
    <!-- 2. BUNGKUS CSS DENGAN asset() -->
    <link href="{{ asset('style.css') }}" rel="stylesheet">
</head>
<body data-active="dashboard" data-crumbs="Workspace | Dashboard">
    <div class="shell">
        
        <!-- Panggil Sidebar -->
        @include('layouts.components.sidebar')

        <div class="main">
            <!-- Panggil Navbar -->
            @include('layouts.components.navbar')

            <!-- Area Konten Dinamis -->
            <main class="content">
                @yield('content')
            </main>

            <!-- Panggil Footer -->
            @include('layouts.components.footer')
        </div>
    </div>
</body>
</html>