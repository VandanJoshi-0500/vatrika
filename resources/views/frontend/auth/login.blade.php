<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ url('frontend/images/smalllogowhite.png') }}" type="image/x-icon">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/3f158b2d89.js" crossorigin="anonymous"></script>
    <style>
        body {
            background-color: #fdf6f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-right-side input:focus {
            outline: none !important;
        }

        .login-box {
            display: flex;
            width: 1200px;
            height: 600px;
            gap: 10px;
            overflow: hidden;
        }

        .image-side,
        .form-side {
            width: 50%;
            height: 100%;
        }

        .image-side img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
        }

        .form-side {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
            background: #faece4;
            border-radius: 20px;
        }

        .login-right-side {
            width: 100%;
        }

        .form-label {
            font-weight: 400;
            color: #5b2a20;
        }

        .text-end {
            text-align: right !important;
        }

        .form-control {
            border-radius: 8px;
            height: 45px;
            border: 1px solid #d4a59a;
        }

        .btn-login {
            background-color: #5b2a20;
            color: white;
            border-radius: 8px;
            padding: 10px 0px;
        }

        .btn-login:hover {
            background-color: #441d17;
            color: #ffffff;
        }

        .welcome-text {
            font-size: 44px;
            font-weight: 400;
            color: #5b2a20;
            text-align: center;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 71%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        a.create-account-text {
            text-decoration: underline;
            color: #5b2a20;
        }

        .login-right-side .alert.alert-danger.mt-3 ul {
            margin: 0px !important;
        }

        @media (max-width: 768px) {
            .login-box {
                flex-direction: column;
                width: 90%;
                height: auto;
            }

            .image-side {
                display: none;
            }

            .form-side {
                width: 100%;
                height: auto;
            }
        }
    </style>
</head>

<body>

    <div class="login-box">
        <div class="image-side">
            <img src="{{ url('frontend/images/login/loginphoto.png') }}" alt="Login Image">
        </div>

        <div class="form-side">
            <div class="login-right-side">
                {{-- Success message --}}
                @if (session('register'))
                    <div id="success-message" class="alert alert-success mt-3">
                        {{ session('register') }}
                    </div>
                @endif

                {{-- Error message --}}
                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <h1 class="welcome-text mb-3">Login</h1>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email Id</label>
                        <input type="email" class="form-control" name="email" placeholder="Email Id" required>
                    </div>

                    <div class="mb-3 position-relative">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" id="passwordInput"
                            placeholder="Password" required>
                        <span class="password-toggle" onclick="togglePassword()">
                            <i class="fa-solid fa-eye" id="eye-icon"></i>
                        </span>
                    </div>

                    <div class="mb-3 text-end">
                        <a href="{{ route('forget.password') }}" class="text-muted" style="font-size: 0.9rem;"
                            onclick="goToForgotPasswordScreen()">Forgot Password</a>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-login">Sign In</button>
                    </div>

                    <p class="text-center">
                        Don't Have An Account? <a href="{{ route('register') }}" class="create-account-text">Create An
                            Account</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("passwordInput");
            const eyeIcon = document.getElementById("eye-icon");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }

        // Auto-hide success message after 5 seconds
        const successMessage = document.getElementById('success-message');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 5000); // 5000ms = 5 seconds
        }
    </script>

</body>

</html>
