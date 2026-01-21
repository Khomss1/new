<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'e-Monev KI Sumbar 2026')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons (Phosphor) -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <!-- Vite Load CSS -->
   <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Monev 2026</title>
    
    
    <!-- 2. TAMBAHKAN INI (Inject Tailwind langsung dari Internet) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Load Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Load Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

    
    <!-- Chart.js (Load only if needed via stack, but global is easier for prototype) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="text-gray-800 antialiased h-screen flex overflow-hidden bg-gray-50">

    <!-- Sidebar (Partials) -->
    @include('partials.sidebar')

    <!-- Main Content Wrapper -->
    <main class="flex-1 flex flex-col relative overflow-hidden">
        
        <!-- Header (Partials) -->
        @include('partials.header')

        <!-- Content Area (Ini yang berubah-ubah) -->
        <div class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
            @yield('content')
        </div>

    </main>

    <!-- Toast Notification -->
    @include('partials.toast')

    <!-- Scripts Khusus Halaman -->
    @stack('scripts')
</body>
</html>