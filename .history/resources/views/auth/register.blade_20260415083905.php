<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- agar responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register</title>

    <!-- icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- css custom -->
    <link rel="stylesheet" href="{{ asset('css/auth/register.css') }}"> 
</head>
<body>
    <div class="card">

        <!-- logo aplikasi -->
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-book-reader"></i>
            </div>
            <h2>ARvl Studio</h2>
        </div>

        <p class="subtitle">Create your account to get started</p>

        <!-- form register -->
        <form action="/register" method="POST">
            @csrf <!-- keamanan -->

            <!-- error name -->
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            <!-- input name -->
            <div class="input-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" class="form-control" name="name" placeholder="Name" required>
            </div>

            <!-- error email -->
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            <!-- input email -->
            <div class="input-group">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" class="form-control" name="email" placeholder="Email" required>
            </div>

            <!-- error password -->
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            <!-- input password -->
            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input id="password" type="password" class="form-control" name="password" placeholder="Password" required>

                <!-- tombol show/hide -->
                <span class="toggle-password" data-target="#password">
                    <i class="fas fa-eye"></i>
                </span>
            </div>

            <!-- error konfirmasi password -->
            @error('password_confirmation')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            <!-- input konfirmasi password -->
            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" required>

                <!-- tombol show/hide -->
                <span class="toggle-password" data-target="#password_confirmation">
                    <i class="fas fa-eye"></i>
                </span>
            </div>

            <!-- tombol submit -->
            <button type="submit" class="btn-primary">Register</button>
        </form>

        <p class="footer-text">Already have an account?</p>
        <a href="/login" class="helper-link">Login Here!</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const appSwal = (options = {}) => Swal.fire({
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

        const appToast = (title, icon = 'success', options = {}) => appSwal({
            icon,
            title,
            confirmButtonText: 'OK',
            timer: 2200,
            timerProgressBar: true,
            ...options,
        });

        @if (session('failed'))
            appSwal({
                icon: 'error',
                title: 'Register Gagal',
                text: @json(session('failed')),
                confirmButtonText: 'OK'
            });
        @endif

        @if (session('success'))
            appToast(@json(session('success')), 'success');
        @endif

        @if ($errors->any())
            appSwal({
                icon: 'error',
                title: 'Validasi Gagal',
                html: @json(implode('<br>', $errors->all())),
                confirmButtonText: 'Perbaiki'
            });
        @endif

        // fungsi show / hide password
        document.querySelectorAll('.toggle-password').forEach(toggle => {
            const target = document.querySelector(toggle.dataset.target);
            if (!target) return;

            toggle.addEventListener('click', () => {
                const isPassword = target.type === 'password';

                // ubah tipe input
                target.type = isPassword ? 'text' : 'password';

                // ubah icon
                const icon = toggle.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        });
    </script>
    <style>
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
</body>
</html>