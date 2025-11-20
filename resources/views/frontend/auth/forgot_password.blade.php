<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Forget Password</title>
    <link rel="icon" href="{{ url('frontend/images/smalllogowhite.png') }}" type="image/x-icon">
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

        .fp-form-container input:focus {
            outline: none !important;
        }

        .fp-wrapper {
            display: flex;
            width: 1200px;
            height: 600px;
            gap: 10px;
            overflow: hidden;
        }

        .fp-img-side,
        .fp-form-side {
            width: 50%;
            height: 100%;
        }

        .fp-img-side img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
        }

        .fp-form-side {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
            background: #faece4;
            border-radius: 20px;
        }

        .fp-form-container {
            width: 100%;
        }

        .fp-label {
            font-weight: 400;
            color: #5b2a20;
        }

        .fp-input {
            border-radius: 8px;
            height: 45px;
            border: 1px solid #d4a59a;
        }

        .fp-btn {
            background-color: #5b2a20;
            color: white;
            border-radius: 8px;
            padding: 10px 0px;
        }

        .fp-btn:hover {
            background-color: #441d17;
            color: #ffffff;
        }

        .fp-heading {
            font-size: 44px;
            font-weight: 400;
            color: #5b2a20;
            text-align: center;
        }

        .fp-password-toggle {
            position: absolute;
            right: 15px;
            top: 71%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .fp-create-account {
            text-decoration: underline;
            color: #5b2a20;
        }

        @media (max-width: 768px) {
            .fp-wrapper {
                flex-direction: column;
                width: 90%;
                height: auto;
            }

            .fp-img-side {
                display: none;
            }

            .fp-form-side {
                width: 100%;
                height: auto;
            }
        }
    </style>
</head>

<body>

    <div class="fp-wrapper">
        <div class="fp-img-side">
            <img src="{{ url('frontend/images/login/loginphoto.png') }}" alt="Login Image">
        </div>

        <div class="fp-form-side">
            <div class="fp-form-container">
                {{-- Error and success notification --}}
                <div class="mt-2">
                    @if ($errors->any())
                        <div class="col-12">
                            @foreach ($errors->all() as $error)
                                <div class="alert alert-danger">{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif
                    @if (session()->has('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if (session()->has('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                </div>


                <h1 class="fp-heading mb-3">Forgot Password</h1>
                <p class="text-center">Please enter your email address associate with us</p>
                <form method="POST" action="{{ route('forget.password.post') }}">
                    @csrf
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control fp-input" placeholder="Enter Email Adress" required>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn fp-btn">Send Reset Link</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</body>

</html>
