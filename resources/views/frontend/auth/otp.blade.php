<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>OTP Verification</title>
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

        .otp-container input:focus {
            outline: none !important;
        }

        .otp-wrapper {
            display: flex;
            width: 1200px;
            height: 600px;
            gap: 10px;
            overflow: hidden;
        }

        .otp-image-section,
        .otp-form-section {
            width: 50%;
            height: 100%;
        }

        .otp-image-section img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
        }

        .otp-form-section {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
            background: #faece4;
            border-radius: 20px;
        }

        .otp-container {
            width: 100%;
        }

        .otp-label {
            font-weight: 400;
            color: #5b2a20;
        }

        .otp-input {
            width: 50px;
            height: 50px;
            margin: 5px;
            text-align: center;
            font-size: 20px;
            border-radius: 8px;
            border: 1px solid #d4a59a;
        }

        .otp-button {
            background-color: #5b2a20;
            color: white;
            border-radius: 8px;
            padding: 10px 0px;
            width: 90%;
        }

        .otp-button:hover {
            background-color: #441d17;
            color: #ffffff;
        }

        .otp-heading {
            font-size: 44px;
            font-weight: 400;
            color: #5b2a20;
            text-align: center;
        }

        .otp-resend {
            text-decoration: underline;
            color: #5b2a20;
            cursor: pointer;
        }

        .otp-btn-container {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        @media (max-width: 768px) {
            .otp-wrapper {
                flex-direction: column;
                width: 90%;
                height: auto;
            }

            .otp-image-section {
                display: none;
            }

            .otp-form-section {
                width: 100%;
                height: auto;
            }
        }
    </style>
</head>

<body>

    <div class="otp-wrapper">
        <div class="otp-image-section">
            <img src="{{url('frontend/images/login/loginphoto.png')}}" alt="OTP Image">
        </div>

        <div class="otp-form-section">
            <div class="otp-container">
                <h1 class="otp-heading mb-3">Enter OTP</h1>
                <p class="text-center">Please enter the 6-digit OTP sent to your email or mobile number.</p>
                <form>
                    <div class="d-flex justify-content-evenly mb-3">
                        <input type="text" class="otp-input" maxlength="1">
                        <input type="text" class="otp-input" maxlength="1">
                        <input type="text" class="otp-input" maxlength="1">
                        <input type="text" class="otp-input" maxlength="1">
                        <input type="text" class="otp-input" maxlength="1">
                        <input type="text" class="otp-input" maxlength="1">
                    </div>

                    <div class="otp-btn-container mb-3">
                        <a type="button" class="btn otp-button" href="#" onclick="goToSetPasswordScreen()">Verify
                            OTP</a>

                    </div>

                    <p class="text-center otp-resend">Resend OTP</p>
                </form>
            </div>
        </div>
    </div>

</body>
<script>
    // GO TO FORGOT PASSWORD SCREEN
    function goToSetPasswordScreen(event) {
        window.location.href = "set-password.html";
    }

</script>

</html>
