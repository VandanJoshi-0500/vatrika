<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reset Password</title>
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

    .reset-password__container {
      display: flex;
      width: 1200px;
      height: 600px;
      gap: 10px;
      overflow: hidden;
    }

    .reset-password__image-section,
    .reset-password__form-section {
      width: 50%;
      height: 100%;
    }

    .reset-password__image-section img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 20px;
    }

    .reset-password__form-section {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 30px;
      background: #faece4;
      border-radius: 20px;
    }

    .reset-password__form-wrapper {
      width: 100%;
    }

    .reset-password__label {
      font-weight: 400;
      color: #5b2a20;
    }

    .reset-password__input {
      border-radius: 8px;
      height: 45px;
      border: 1px solid #d4a59a;
    }

    .reset-password__button {
      background-color: #5b2a20;
      color: white;
      border-radius: 8px;
      padding: 10px 0px;
    }

    .reset-password__button:hover {
      background-color: #441d17;
      color: #ffffff;
    }

    .reset-password__title {
      font-size: 44px;
      font-weight: 400;
      color: #5b2a20;
      text-align: center;
    }

    .reset-password__toggle-icon {
      position: absolute;
      right: 15px;
      top: 68%;
      transform: translateY(-50%);
      cursor: pointer;
    }

    .reset-password__link {
      text-decoration: underline;
      color: #5b2a20;
    }

    @media (max-width: 768px) {
      .reset-password__container {
        flex-direction: column;
        width: 90%;
        height: auto;
      }

      .reset-password__image-section {
        display: none;
      }

      .reset-password__form-section {
        width: 100%;
        height: auto;
      }
    }
  </style>
</head>
<body>

  <div class="reset-password__container">
    <div class="reset-password__image-section">
      <img src="{{url('frontend/images/login/loginphoto.png')}}" alt="Reset Password Image">
    </div>

    <div class="reset-password__form-section">
      <div class="reset-password__form-wrapper">
        <h1 class="reset-password__title mb-3">SET NEW PASSWORD</h1>

        <form>
            <div class="mb-3 position-relative">
                <label class="reset-password__label">Password</label>
                <input type="password" class="form-control reset-password__input" id="Password" placeholder="Password">
                <span class="reset-password__toggle-icon" onclick="togglePassword1()">
                  <i class="fa-solid fa-eye" id="eye-icon1"></i>
                </span>
              </div>

          <div class="mb-3 position-relative">
            <label class="reset-password__label">Confirm Password</label>
            <input type="password" class="form-control reset-password__input" id="confirmPassword" placeholder="Confirm Password">
            <span class="reset-password__toggle-icon" onclick="togglePassword()">
              <i class="fa-solid fa-eye" id="eye-icon"></i>
            </span>
          </div>

          <div class="d-grid mb-3">
            <a type="submit" class="btn reset-password__button" href="#" onclick="goToLoginScreen()">Set Password</a>
          </div>

          <!-- <p class="text-center">
            Remember your password? <a href="#" class="reset-password__link">Login Here</a>
          </p> -->
        </form>
      </div>
    </div>
  </div>

  <script>
    function togglePassword() {
      const confirmPassword = document.getElementById("confirmPassword");
      const eyeIcon = document.getElementById("eye-icon");

      if (confirmPassword.type === "password") {
        confirmPassword.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
      } else {
        confirmPassword.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
      }
    }

    function togglePassword1() {
      const Password = document.getElementById("Password");
      const eyeIcon = document.getElementById("eye-icon1");

      if (Password.type === "password") {
        Password.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
      } else {
        Password.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
      }
    }



    // GO TO LOGIN SCREEN
     function goToLoginScreen() {
      window.location.href = "login.html"; // Replace with your home screen URL
    }


  </script>

</body>
</html>
