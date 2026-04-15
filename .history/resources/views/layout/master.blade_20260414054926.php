<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #eef2f7, #d9e4f5);
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            top: 20px;
            left: 20px;
            bottom: 20px;
            background: #ffffff;
            width: 260px;
            border-radius: 24px;
            padding: 32px 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            font-size: 20px;
            font-weight: 800;
            color: #4b7bec;
            padding: 0 12px;
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            color: #64748b;
            border-radius: 16px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #f3f6fd;
            color: #4b7bec;
        }

        .sidebar-menu a i {
            font-size: 18px;
        }

        .navbar {
            position: fixed;
            top: 20px;
            left: 300px;
            right: 20px;
            height: 70px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.3);
            z-index: 900;
        }

        .no-sidebar .navbar {
            left: 20px;
        }

        .page-title {
            color: #1f2937;
            font-size: 16px;
            font-weight: 700;
        }

        .btn-logout {
            background: #fff1f2;
            color: #e11d48;
            padding: 10px 18px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background: #ffe4e6;
            transform: translateY(-1px);
        }

        .main-content {
            margin-left: 300px;
            padding: 110px 20px 40px;
            min-height: 100vh;
        }

        .no-sidebar .main-content {
            margin-left: 20px;
        }

        @media (max-width: 1024px) {
            .sidebar {
                position: relative;
                top: auto;
                left: auto;
                bottom: auto;
                width: calc(100% - 40px);
                margin: 20px;
                border-radius: 24px;
                padding: 24px 18px;
            }

            .navbar {
                position: relative;
                top: auto;
                left: auto;
                right: auto;
                width: calc(100% - 40px);
                margin: 0 20px 16px;
                border-radius: 24px;
            }

            .main-content {
                margin-left: 0;
                padding: 16px 20px 32px;
            }
        }

        @media (max-width: 640px) {
            .sidebar {
                width: 100%;
                margin: 16px 0;
                padding: 18px 14px;
            }

            .navbar {
                width: 100%;
                margin: 0;
                padding: 16px 14px;
                height: auto;
                border-radius: 22px;
            }

            .sidebar-menu a {
                padding: 12px 14px;
                font-size: 13px;
            }

            .main-content {
                padding: 16px 14px 24px;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
    <body class="{{ auth()->check() && auth()->user()->role === 'admin' ? 'has-sidebar' : 'no-sidebar' }}">

    @if (auth()->check() && auth()->user()->role === 'admin')
        @include('layout.sidebar')
    @endif
    @include('layout.navbar')

    <div class="main-content">
        @yield('content')
    </div>

    @if(session('failed'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: @json(session('failed')),
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        </script>
    @endif
</body>
</html>