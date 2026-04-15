<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}"> 
</head>
<body>
    <div class="card">

        <div class="navbar">
            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Buka menu">
                <i class="fas fa-bars"></i>
            </button>
            <h3 class="page-title">@yield('page-title', 'Dashboard')</h3>

            <a href="/logout" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
        
        <h3>Sign In Your Session</h3>   

        @if (session('failed'))
            <div class="alert alert-danger">
                {{ session('failed') }}
            </div>
        @endif
        <form action="/login" method="POST">
            @csrf
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            
            <div class="input-group">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" class="form-control" name="email" placeholder="Email" required>
            </div>

            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input id="password" type="password" class="form-control" name="password" placeholder="Password" required>
                <span class="toggle-password" data-target="#password"><i class="fas fa-eye"></i></span>
            </div>
            <button class="btn-primary" type="submit">Login</button>
        </form>
        <a href="/register" class="helper-link">Register a new membership</a>
    </div>

    <script>
        document.querySelectorAll('.toggle-password').forEach(toggle => {
            const target = document.querySelector(toggle.dataset.target);
            if (!target) return;

            toggle.addEventListener('click', () => {
                const isPassword = target.type === 'password';
                target.type = isPassword ? 'text' : 'password';
                const icon = toggle.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        });
    </script>
</body>
</html>