<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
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
            width: 260px;
            border-radius: 26px;
            padding: 28px 18px;
            background: linear-gradient(180deg, #ffffff, #f9fbff);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.06);
        }

        /* BRAND */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 35px;
            font-size: 18px;
            font-weight: 800;
            color: #4b7bec;
        }

        .sidebar-brand i {
            font-size: 22px;
            background: #eef4ff;
            padding: 10px;
            border-radius: 12px;
        }

        .sidebar-menu {
            list-style: none;
        }

        /* MENU */
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 16px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            transition: all 0.25s ease;
            text-decoration: none;
        }

        .sidebar-menu a:hover {
            background: #eef4ff;
            color: #4b7bec;
            transform: translateX(3px);
        }

        .sidebar-menu a.active {
            background: linear-gradient(135deg, #4b7bec, #6fa3ff);
            color: white;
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
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
        }

        .btn-logout {
            background: #fff;
            border: 1px solid #eee;
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            color: #e11d48;
            transition: 0.2s;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: #e11d48;
            color: white;
        }

        .main-content {
            margin-left: 300px;
            padding: 110px 20px 40px;
            min-height: 100vh;
        }

        .no-sidebar .main-content {
            margin-left: 20px;
        }

        .menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            background: #ffffff;
            color: #4b7bec;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 16px;
        }

        .menu-toggle:hover {
            transform: translateY(-1px);
        }

        .mobile-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
            z-index: 1050;
            transition: opacity 0.25s ease;
            opacity: 0;
        }

        .mobile-sidebar-overlay.active {
            display: block;
            opacity: 1;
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

        @media (max-width: 900px) {
            .menu-toggle {
                display: inline-flex;
            }

            .navbar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                width: 100%;
                margin: 0;
                padding: 0 16px;
                height: 72px;
                border-radius: 0;
                z-index: 1100;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                right: auto;
                bottom: 0;
                width: min(280px, 100%);
                margin: 0;
                height: 100%;
                border-radius: 0;
                padding: 24px 18px;
                box-shadow: 0 24px 60px rgba(0, 0, 0, 0.15);
                background: #ffffff;
                transition: left 0.25s ease;
                z-index: 1100;
            }

            .sidebar.open {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 100px 16px 24px;
            }

            .sidebar-brand {
                margin-top: 12px;
            }

            .sidebar-menu {
                margin-top: 18px;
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
    <!-- Mengecek apakah user login & role admin → jika iya tampilkan sidebar -->

    @if (auth()->check() && auth()->user()->role === 'admin')
        @include('layout.sidebar') 
        <!-- Memanggil sidebar khusus admin -->

        <div class="mobile-sidebar-overlay" id="sidebarOverlay"></div>
        <!-- Overlay untuk mobile saat sidebar dibuka -->
    @endif

    @include('layout.navbar') 
    <!-- Navbar selalu ditampilkan -->

    <div class="main-content">
        @yield('content') 
        <!-- Tempat konten dari halaman lain (Blade) -->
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
        <!-- Menampilkan notifikasi error menggunakan SweetAlert -->
    @endif

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (!menuToggle || !sidebar || !overlay) {
            return;
        }
        // Validasi agar script tidak error jika elemen tidak ada

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        }
        // Fungsi untuk menutup sidebar (mobile)

        menuToggle.addEventListener('click', function () {
            const isOpen = sidebar.classList.toggle('open');
            overlay.classList.toggle('active', isOpen);
        });
        // Toggle buka/tutup sidebar saat tombol diklik

        overlay.addEventListener('click', closeSidebar);
        // Klik area gelap → sidebar tertutup

    });
    </script>
</body>
</html>