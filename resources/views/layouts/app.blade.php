<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JRP Premi Calculator and Management System')</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            background: #f5f7fb;
            font-family: 'Inter', sans-serif;
        }
        .page-wrapper {
            min-height: 100vh;
        }
        .content-area {
            padding: 5px 24px 24px;
        }
        .card-box {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
        }

        .custom-navbar {
            background: linear-gradient(135deg, #0B3C91, #1E5EFF);
            padding: 12px 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);

            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* BRAND */
        .navbar-brand {
            color: white !important;
            font-weight: 600;
            font-size: 20px;
        }

        /* MENU */
        .nav-link {
            color: white !important;
            margin-left: 15px;
            position: relative;
            transition: 0.3s;
        }

        /* HOVER */
        .nav-link:hover {
            color: #cfe2ff !important;
        }

        /* ANIMASI GARIS */
        .nav-link::after {
            content: "";
            position: absolute;
            width: 0%;
            height: 2px;
            background: white;
            left: 0;
            bottom: 0;
            transition: 0.3s;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link.dropdown-toggle::after {
            /* Menghilangkan tanda panah dropdown default jika mengganggu */
            display: none; 
        }

        .user-info {
            color: #ffffff;
            font-weight: 500;
            background: rgba(255,255,255,0.15);
            padding: 6px 12px;
            border-radius: 20px;
        }

        .animasi-logo {
            display: block;
            margin: 0px auto 10px auto;
            max-width: 100px;
            height: auto;
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="page-wrapper">
        <main class="content-area">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

