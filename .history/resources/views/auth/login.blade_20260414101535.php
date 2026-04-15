<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - ARvl Studio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-container {
            display: flex;
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        }

        .auth-brand {
            flex: 1;
            background: linear-gradient(135deg, #4b7bec, #6a8dff);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .auth-brand i {
            font-size: 64px;
            margin-bottom: 24px;
        }

        .auth-brand h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .auth-brand p {
            font-size: 15px;
            opacity: 0.9;
            line-height: 1.6;
        }

        .auth-form {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
        }

        .auth-form h2 {
            font-size: 26px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .auth-form p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .alert {
            background: #fff1f2;
            color: #e11d48;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .input-group {
            position: relative;
            margin-bottom: 24px;
        }

        .input-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 16px;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 1px solid rgba(148, 163, 184, 0.22);
            border-radius: 14px;
            font-size: 15px;
            color: #1f2937;
            background: #f3f6fd;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #4b7bec;
            background: white;
            box-shadow: 0 0 0 3px rgba(75, 123, 236, 0.1);
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-primary {
            background: #4b7bec;
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 8px;
        }

        .btn-primary:hover {
            background: #3b6ad1;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(75, 123, 236, 0.3);
        }

        .auth-footer {
            margin-top: auto;
            text-align: center;
            padding-top: 24px;
            border-top: 1px solid rgba(148, 163, 184, 0.1);
        }

        .helper-link {
            color: #4b7bec;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .helper-link:hover {
            color: #3b6ad1;
            transform: translateX(4px);
        }

        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
                max-width: 500px;
            }
            
            .auth-brand {
                padding: 40px;
            }
            
            .auth-form {
                padding: 40px;
            }
        }

        @media (max-width: 480px) {
            .auth-brand,
            .auth-form {
                padding: 30px 20px;
            }
            
            .auth-brand h1 {
                font-size: 24px;
            }
            
            .auth-form h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-brand">
            <i class="fas fa-book-reader"></i>
            <h1>ARvl Studio</h1>
            <p>Platform manajemen tugas terintegrasi untuk produktivitas maksimal</p>
        </div>
        
        <div class="auth-form">
            <h2>Sign In Your Session</h2>
            <p>Masuk ke akun Anda untuk melanjutkan</p>

            @if (session('failed'))
                <div class="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('failed') }}
                </div>
            @endif
            
            <form action="/login" method="POST">
                @csrf
                
                @error('email')
                    <div class="alert">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
                
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" class="form-control" name="email" placeholder="Email Address" required>
                </div>

                @error('password')
                    <div class="alert">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                @enderror

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input id="password" type="password" class="form-control" name="password" placeholder="Password" required>
                    <span class="toggle-password" data-target="#password"><i class="fas fa-eye"></i></span>
                </div>
                
                <button class="btn-primary" type="submit">Login to Account</button>