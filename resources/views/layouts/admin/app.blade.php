<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FRAMEO')</title>
    @include('layouts.admin.css')
    <style>
        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
        }

        header,
        .admin-header,
        .navbar {
            background-color: #2b1d0e !important;
            border-bottom: 2px solid rgba(255, 146, 51, 0.35) !important;
            position: relative !important;
            z-index: 10 !important;
        }

        .admin-sidebar {
            background-color: #3f2c19 !important;
            position: relative !important;
            top: 0 !important;
            bottom: auto !important;
            left: 0 !important;
            margin: 0 !important;
            border-radius: 0 !important;
            border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
            height: auto !important;
            min-height: 100vh !important;
            align-self: stretch !important;
            display: flex !important;
            flex-direction: column !important;
            flex-shrink: 0 !important;
        }

        .admin-sidebar .sidebar-title {
            font-weight: 800 !important;
            letter-spacing: 0.8px !important;
            opacity: 0.75 !important;
        }

        .admin-sidebar a,
        .admin-sidebar .sidebar-logout button {
            font-weight: 700 !important;
        }

        .admin-sidebar .sidebar-logout {
            margin-top: auto !important;
        }

        main.container,
        .container {
            max-width: 100% !important;
            width: auto !important;
            flex: 1 1 0% !important;
            margin: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding: 28px 32px !important;
            box-sizing: border-box !important;
        }
    </style>

</head>

<body>

    @include('layouts.admin.header')

    <div style="display: flex; align-items: stretch; min-height: 100vh; width: 100%;">
        @include('layouts.admin.sidebar')

        <!-- Konten Utama -->
        <main class="container">
            @yield('content')
        </main>
    </div>

    @include('layouts.admin.footer')
    @include('layouts.admin.js')

</body>

</html>
