<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ url('frontend/images/smalllogowhite.png') }}" type="image/x-icon">
    <title>Bonica Jewels</title>
    <link rel="stylesheet" href="{{ url('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/css/responsive.css') }}">
    <link href="{{ asset('assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Outfit:wght@100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <!-- Slick Slider CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />


    <!-- Slick Slider CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">

    <!-- Lightbox CSS (optional for zoom) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />



    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
     integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- <link rel="stylesheet" href="css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="{{ url('frontend/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- AOS FOR ANIMATIONS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- SLICK SLIDER CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css"
    integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css"
    integrity="sha512-yHknP1/AwR+yx26cB1y0cjvQUMvEa2PFzt1c9LlS4pRQ5NOTZFWbhBig+X9G9eYW/8m0/4OXNx8pxJ6z57x0dw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />



    {{-- creative section --}}

    <link rel="stylesheet" href="{{ url('frontend/creativefiles/css2') }}">
    <link rel="stylesheet" href="{{ url('frontend/creativefiles/all.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/creativefiles/select2.min.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/creativefiles/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/creativefiles/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/css/style.css') }}">

    <link media="all" type="text/css" rel="stylesheet" href="{{ 'frontend/creativefiles/bootstrap.min.css' }}">
    <link media="all" type="text/css" rel="stylesheet" href="{{ 'frontend/creativefiles/jquery.fancybox.min.css' }}">
    <link media="all" type="text/css" rel="stylesheet" href="{{ 'frontend/creativefiles/custom.css' }}">
    <link media="all" type="text/css" rel="stylesheet" href="{{ 'frontend/creativefiles/responsive.css' }}">
    <link media="all" type="text/css" rel="stylesheet" href="{{ 'frontend/creativefiles/dev.css' }}">
    {{-- creative section --}}

    @yield('style')

</head>

<body>
    <!-- HEADER STARTS -->
    <header>
        <!-- Navbar Top Row -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-2">
            <div class="container d-flex justify-content-between align-items-center">

                <!-- Right: Icons + Mobile Toggle -->
                <div class="d-flex align-items-center gap-3">

                    {{-- home --}}
                    <a href="{{ route('packages') }}" class="position-relative topbar-icons d-none d-lg-block">
                        <i class="fa-solid fa-home"></i>
                    </a>

                    <!-- Wishlist -->
                    <a href="{{ route('cart.index') }}" class="position-relative topbar-icons d-none d-lg-block">
                        <i class="fa-solid fa-cart-flatbed"></i>
                    </a>

                    <!-- Account -->
                    <a href="@if (auth()->user()) {{ route('user.logout') }} @else {{ route('user.login') }} @endif"
                        class="position-relative topbar-icons d-none d-lg-block">
                        @if (auth()->user())
                            <i class="fa-solid fa-right-from-bracket"></i>
                        @else
                            <i class="fa-regular fa-user fs-5"></i>
                        @endif
                    </a>
                </div>
            </div>
        </nav>
    </header>
