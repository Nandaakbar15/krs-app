<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>KRS App - Aplikasi Mengelola Akademik</title>
        <script src="https://cdn.tailwindcss.com"></script>
        {{-- Alpine.js for reactive components --}}
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        {{-- Flowbite CSS --}}
        <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/style2.css') }}">

        {{-- Icon --}}
        <link rel="icon" type="image/png" href="{{ asset('images/academic-logo.png') }}">
    </head>

    <body>
        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        @include('dashboard.partials.sidebar')

        <!-- Main Content -->
        <main class="main-content" id="mainContent">
            <!-- Top Bar -->
            @include('dashboard.partials.header')

            <!-- Page Content -->
            <div class="px-6 py-6 max-w-[1600px] mx-auto">
                <!-- Flash message -->
                @include('flash-message')

                <!-- Page Header -->
                @yield('content')

                <!-- Footer -->
                @include('dashboard.partials.footer')
            </div>
        </main>

        {{-- Flowbite JS --}}
        <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>

        {{-- Custom Scripts --}}
        <script src="{{ asset('js/script.js') }}"></script>
    </body>

</html>
