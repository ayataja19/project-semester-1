<head>
    <!-- ... meta tags ... -->
    <title>@yield('title') - Admin Dashboard</title>

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/iconly.css') }}">

    @livewireStyles
</head>

<body>
    <!-- Ada Sidebar -->
    @include('partials.sidebar')

    <div id="main">
        <!-- Ada Header -->


        <!-- INI LUBANG UNTUK KONTEN ADMIN -->
       {{ $slot }}

        <!-- Ada Footer -->
        @include('partials.footer')
    </div>

    <!-- JS UTAMA -->
    <script src="{{ asset('mazer/assets/static/js/initTheme.js') }}"></script>
    <script src="{{ asset('mazer/assets/compiled/js/app.js') }}"></script>

    @livewireScripts
</body>
