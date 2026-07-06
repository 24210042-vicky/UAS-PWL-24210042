<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Siakad</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0b497f 0%, #062a4d 100%);
            position: relative;
            overflow: hidden;
        }

        /* Ambient Blobs for background texture */
        .blob-1 {
            position: absolute;
            top: -10%; left: -10%;
            width: 50vw; height: 50vw;
            background: radial-gradient(circle, #1a73e8 0%, rgba(26, 115, 232, 0) 70%);
            border-radius: 50%; filter: blur(60px); z-index: 0; opacity: 0.6;
        }
        .blob-2 {
            position: absolute;
            bottom: -20%; right: -10%;
            width: 60vw; height: 60vw;
            background: radial-gradient(circle, #0e5bba 0%, rgba(14, 91, 186, 0) 70%);
            border-radius: 50%; filter: blur(80px); z-index: 0; opacity: 0.5;
        }

        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }

        /* Glassmorphism Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            color: #ffffff;
        }

        .login-title { font-size: 32px; font-weight: 700; margin-bottom: 30px; letter-spacing: -0.5px; text-align: center; }

        .form-group { margin-bottom: 20px; position: relative; }
        .form-label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 8px; }
        .form-control {
            width: 100%; padding: 12px 16px; border-radius: 12px;
            border: none; background: #ffffff; color: #333; font-size: 14px;
            box-sizing: border-box; outline: none; transition: box-shadow 0.2s;
        }
        .form-control:focus { box-shadow: 0 0 0 3px rgba(255,255,255,0.3); }
        .form-control::placeholder { color: #a0a0a0; font-weight: 400; }

        .password-toggle {
            position: absolute; right: 16px; top: 38px; color: #a0a0a0;
            cursor: pointer; transition: color 0.2s;
        }
        .password-toggle:hover { color: #555; }

        .btn-submit {
            width: 100%; padding: 14px; border-radius: 12px;
            background: #0b1a30; color: #ffffff; border: none;
            font-size: 15px; font-weight: 600; cursor: pointer;
            transition: background 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            margin-top: 10px;
        }
        .btn-submit:hover { background: #071222; }

        .register-text { text-align: center; font-size: 12px; margin-top: 30px; color: #e0e0e0; }
        .register-text a { color: #ffffff; font-weight: 600; text-decoration: none; }
        .register-text a:hover { text-decoration: underline; }
        
        .alert { background: rgba(255, 100, 100, 0.2); border: 1px solid rgba(255, 100, 100, 0.5); padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="blob-1"></div>
    <div class="blob-2"></div>

    <div class="login-container">
        <div class="glass-card">
            <div class="login-title">Register</div>

            @if ($errors->any())
                <div class="alert">
                    @foreach ($errors->all() as $error)
                        <div><i class="fa-solid fa-circle-exclamation"></i> {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="post" action="{{ route('register') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="username@gmail.com" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                    <i class="fa-regular fa-eye password-toggle" id="togglePassword"></i>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                    <i class="fa-regular fa-eye password-toggle" id="togglePasswordConfirm"></i>
                </div>

                <button type="submit" class="btn-submit">Create Account</button>
            </form>

            <div class="register-text">
                Already have an account? <a href="{{ url('/login') }}">Login</a>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        const togglePasswordConfirm = document.querySelector('#togglePasswordConfirm');
        const passwordConfirm = document.querySelector('#password_confirmation');
        togglePasswordConfirm.addEventListener('click', function (e) {
            const type = passwordConfirm.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirm.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>