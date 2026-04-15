<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- agar responsive di semua device -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>

    <!-- icon font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- css custom -->
    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}"> 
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

        <p class="subtitle">Welcome back! Please login to your account</p>

        <!-- tampilkan error login -->
        @if (session('failed'))
            <div class="alert alert-danger">
                {{ session('failed') }}
            </div>
        @endif

        <!-- form login -->
        <form action="/login" method="POST">
            @csrf <!-- proteksi csrf -->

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

                <!-- tombol show/hide password -->
                <span class="toggle-password" data-target="#password">
                    <i class="fas fa-eye"></i>
                </span>
            </div>

            <!-- tombol submit -->
            <button class="btn-primary" type="submit">Login</button>
        </form>

        <!-- link ke register -->
        <p class="footer-text">Don't have an account?</p>
        <a href="/register" class="helper-link">Register Here!</a>
    </div>

    <script>
        // fitur show / hide password
        document.querySelectorAll('.toggle-password').forEach(toggle => {
            const target = document.querySelector(toggle.dataset.target);
            if (!target) return;

            toggle.addEventListener('click', () => {
                const isPassword = target.type === 'password';

                // ubah tipe input
                target.type = isPassword ? 'text' : 'password';

                // ganti icon
                const icon = toggle.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        });
    </script>
</body>
</html>