<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register Page</title>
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

    .register-box {
      display: flex;
      width: 1200px;
      height: 600px;
      overflow: hidden;
      gap: 10px;
    }

    .image-section, .form-section {
      width: 100%;
      height: 100%;
    }

    .image-section img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 20px;

    }

    .form-section {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 30px;
      border-radius: 20px;
      background: #f9e6dd;
    }

    .register-form {
      width: 100%;
      /* max-width: 400px; */
      border-radius: 20px;
    }

    .form-label {
      font-weight: 400;
      color: #5b2a20;
    }

    .form-control {
      border-radius: 8px;
      height: 45px;
      border: 1px solid #d4a59a;
    }

    .btn-register {
      background-color: #5b2a20;
      color: white;
      border-radius: 8px;
      padding: 10px 0px;
    }

    .btn-register:hover {
      background-color: #441d17;
      color: white;
    }

    .welcome-text {
      font-size: 44px;
      font-weight: 400;
      color: #5b2a20;
      text-align: center;
      /* text-decoration: underline; */
      text-decoration-thickness: 1px;
    }

    .password-toggle {
      position: absolute;
      right: 15px;
      top: 71%;
      transform: translateY(-50%);
      cursor: pointer;
    }

    .row .col-md-6 {
      padding-right: 10px;
    }
    a.signup-account-text{
      text-decoration: underline;
      color: #5b2a20;
    }
    @media (max-width: 768px) {
      .register-box {
        flex-direction: column;
        width: 90%;
        height: auto;
      }

      .image-section {
        display: none;
      }

      .form-section {
        width: 100%;
        height: auto;
      }
    }
  </style>
  
</head>
<body>

  <div class="register-box">
    <div class="image-section">
      <img src="{{url('frontend/images/login/loginphoto.png')}}" alt="Register Image">
    </div>

    <div class="form-section">
      <div class="register-form">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <h2 class="welcome-text mb-3">CREATE ACCOUNT</h2>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text" name="first_name" class="form-control" placeholder="First Name" value="{{ old('first_name') }}" aria-label="First name">
                    @error('first_name') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text" name="last_name" class="form-control" placeholder="Last Name" value="{{ old('last_name') }}" aria-label="Last name">
                    @error('last_name') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}">
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control" placeholder="Mobile Number" value="{{ old('phone') }}">
                    @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3 position-relative">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" id="passwordInput" placeholder="Password">
                    <span class="password-toggle" onclick="togglePassword()">
                        <i class="fa-solid fa-eye" id="eye-icon"></i>
                    </span>
                    @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="col-md-6 mb-3 position-relative">
                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" name="confirm_password" class="form-control" id="confirmPasswordInput" placeholder="Confirm Password">
                    <span class="password-toggle" onclick="toggleConfirmPassword()">
                        <i class="fa-solid fa-eye" id="confirmeye-icon"></i>
                    </span>
                    @error('confirm_password') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                {{-- <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password">
                    <span class="password-toggle" onclick="togglePassword()">
                        <i class="fa-solid fa-eye" id="eye-icon"></i>
                    </span>
                    @error('confirm_password') <span class="text-danger">{{ $message }}</span> @enderror
                </div> --}}
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-register">Register</button>
            </div>

            <p class="text-center">
                Already Have An Account? <a href="{{ route('user.login') }}" class="signup-account-text">Sign In</a>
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

    function toggleConfirmPassword() {
      const passwordInput = document.getElementById("confirmPasswordInput");
      const eyeIcon = document.getElementById("confirmeye-icon");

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


      // GO TO HOME SCREEN
      function goToHomeScreen() {
      window.location.href = "index.html"; // Replace with your home screen URL
    }
  </script>

</body>
</html>
