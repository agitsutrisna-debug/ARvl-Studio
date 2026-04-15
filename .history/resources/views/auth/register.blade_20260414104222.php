<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth/register.css') }}"> 
</head>
<body>
    <div class="card">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-book-reader"></i>
            </div>
            <h2>ARvl Studio</h2>
        </div>

        <p class="subtitle">Welcome back! Please login to your account</p>

        @if (session('failed'))
            <div class="alert">
                {{ session('failed') }}
            </div>
        @endif
        <form action="/register" method="POST">
            @csrf

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="input-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" class="form-control" name="name" placeholder="Name" required>
            </div>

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

            @error('password_confirmation')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" required>
                <span class="toggle-password" data-target="#password_confirmation"><i class="fas fa-eye"></i></span>
            </div>

            <button type="submit" class="btn-primary">Register</button>
        </form>

        <p class="footer-text">Already have an account?</p>
        <a href="/login" class="helper-link">Login Here!</a>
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
