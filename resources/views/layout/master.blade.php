<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>ARvl Studio</title>

    <link rel="icon" type="image/png" href="{{ asset('arvlstudio.png') }}">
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
            color: #1f2937;
        }

        .sidebar {
            position: fixed;
            top: 20px;
            left: 20px;
            bottom: 20px;
            width: 260px;
            border-radius: 24px;
            padding: 28px 18px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 35px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #4b7bec, #6fa3ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            box-shadow: 0 8px 20px rgba(75, 123, 236, 0.3);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-text span {
            font-size: 18px;
            font-weight: 800;
            color: #1f2937;
        }

        .brand-text small {
            font-size: 12px;
            color: #6b7280;
        }

        .sidebar-menu {
            list-style: none;
        }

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

        .menu-icon {
            width: 30px;
            height: 30px;
            border-radius: 10px;
            background: #eef4ff;
            color: #4b7bec;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .sidebar-menu a:hover {
            background: #eef4ff;
            color: #4b7bec;
            transform: translateX(3px);
        }

        .sidebar-menu a.active {
            background: linear-gradient(135deg, #4b7bec, #6fa3ff);
            color: white;
            box-shadow: 0 10px 20px rgba(75, 123, 236, 0.25);
        }

        .sidebar-menu a.active .menu-icon {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .navbar {
            position: fixed;
            top: 20px;
            left: 300px;
            right: 20px;
            min-height: 78px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-radius: 22px;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.6);
            z-index: 900;
        }

        .navbar-left,
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .page-heading {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .no-sidebar .navbar {
            left: 20px;
        }

        .no-sidebar .navbar-left {
            gap: 10px;
        }

        .page-title {
            font-size: 17px;
            font-weight: 800;
            color: #1f2937;
        }

        .page-subtitle {
            font-size: 12px;
            color: #6b7280;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f5f7ff;
            border-radius: 14px;
            padding: 8px 12px;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            background: linear-gradient(135deg, #4b7bec, #6fa3ff);
            color: #fff;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(75, 123, 236, 0.28);
        }

        .user-meta {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .user-meta strong {
            font-size: 13px;
            color: #1f2937;
        }

        .user-meta small {
            font-size: 11px;
            color: #6b7280;
        }

        .btn-logout {
            background: #fff;
            border: 1px solid #ffd5de;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
            color: #e11d48;
            transition: 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background: #e11d48;
            color: white;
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

        .menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border: 1px solid #dce6ff;
            background: #eef4ff;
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
                padding: 10px 16px;
                min-height: 76px;
                border-radius: 0 0 18px 18px;
                z-index: 1100;
            }

            .no-sidebar .navbar {
                left: 14px;
                right: 14px;
                width: calc(100% - 28px);
                margin: 0;
                border-radius: 0 0 18px 18px;
                padding: 12px 14px;
            }

           .sidebar {
                position: fixed;
                top: 76px;
                left: -100%;
                right: auto;
                bottom: 0;
                width: min(280px, 100%);
                margin: 0;
                height: calc(100% - 76px);
                border-radius: 0;
                padding: 24px 18px;
                box-shadow: 0 24px 60px rgba(0, 0, 0, 0.15);
                background: #ffffff;
                transition: left 0.25s ease;
                z-index: 1090;
                overflow-y: auto;
            }

            .sidebar.open {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 100px 16px 24px;
            }

            .user-pill {
                display: none;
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
                top: 74px;
                left: -100%;
                width: 100%;
                height: calc(100% - 74px);
                margin: 0;
                padding: 18px 14px;
                border-radius: 0;
            }

            .navbar {
                width: 100%;
                margin: 0;
                padding: 12px 14px;
                min-height: 74px;
            }

            .no-sidebar .navbar {
                left: 10px;
                right: 10px;
                width: calc(100% - 20px);
                margin: 0;
                border-radius: 0 0 16px 16px;
                padding: 10px 12px;
            }

            .sidebar-menu a {
                padding: 12px 14px;
                font-size: 13px;
            }

            .page-subtitle {
                display: none;
            }

            .btn-logout {
                padding: 9px 12px;
                font-size: 12px;
            }

            .main-content {
                padding: 96px 14px 24px;
            }
        }

        .swal2-popup.app-swal-popup {
            border-radius: 16px;
            padding: 1.5rem;
        }

        .swal2-confirm.app-swal-confirm,
        .swal2-cancel.app-swal-cancel {
            border-radius: 8px !important;
            font-weight: 600 !important;
            padding: 8px 16px !important;
        }

        .swal2-confirm.app-swal-confirm {
            background: linear-gradient(135deg, #4b7bec, #6fa3ff) !important;
        }

        .swal2-cancel.app-swal-cancel {
            background: #64748b !important;
        }

        .app-swal-show {
            animation: appSwalZoomIn .2s ease-out;
        }

        .app-swal-hide {
            animation: appSwalZoomOut .15s ease-in;
        }

        .app-swal-backdrop-show {
            animation: appSwalFadeIn .2s ease-out;
        }

        .app-swal-backdrop-hide {
            animation: appSwalFadeOut .15s ease-in;
        }

        @keyframes appSwalZoomIn {
            from { transform: scale(.92); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        @keyframes appSwalZoomOut {
            from { transform: scale(1); opacity: 1; }
            to { transform: scale(.95); opacity: 0; }
        }

        @keyframes appSwalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes appSwalFadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.appSwal = (options = {}) => Swal.fire({
            backdrop: 'rgba(15, 23, 42, 0.62)',
            customClass: {
                popup: 'app-swal-popup',
                confirmButton: 'app-swal-confirm',
                cancelButton: 'app-swal-cancel',
            },
            buttonsStyling: true,
            showClass: {
                popup: 'app-swal-show',
                backdrop: 'app-swal-backdrop-show',
            },
            hideClass: {
                popup: 'app-swal-hide',
                backdrop: 'app-swal-backdrop-hide',
            },
            ...options,
        });

        window.appToast = (title, icon = 'success', options = {}) => window.appSwal({
            icon,
            title,
            confirmButtonText: 'OK',
            timer: 2200,
            timerProgressBar: true,
            ...options,
        });
    </script>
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
            window.appToast(@json(session('failed')), 'error', { timer: 3000 });
        </script>
        <!-- Menampilkan notifikasi error menggunakan SweetAlert -->
    @endif

    @if(session('login_success'))
        <script>
            window.appToast(@json(session('login_success')), 'success');
        </script>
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