<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('Assets/CSS/userHome.css') }}" />
    <link rel="stylesheet" href="{{ asset('Assets/CSS/carDetails.css') }}">
    <link rel="stylesheet" href="{{ asset('Assets/CSS/frontend_about.css') }}">
    <link rel="stylesheet" href="{{ asset('Assets/CSS/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('Assets/CSS/carList.css') }}">
    <title>Web Design Mastery | Car Rental</title>
    <style>
        .nav__btns {
            display: flex;
            align-items: center;
            gap: 10px;
        }



        .profile-photo-nav img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>

<body>

    <header>
        <nav>
            <div class="nav__header">
                <div class="nav__logo">
                    <a href="#" class="logo">
                        <img src="{{ asset('Assets/Images/assets/logo-white.png') }}" alt="logo"
                            class="logo-white" />
                        <img src="{{ asset('Assets/Images/assets/logo-dark.png') }}" alt="logo" class="logo-dark" />
                        <span>Car Rental</span>
                    </a>
                </div>
                <div class="nav__menu__btn" id="menu-btn">
                    <i class="ri-menu-line"></i>
                </div>
            </div>
            <ul class="nav__links" id="nav-links">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                <li><a href="{{ route('carList') }}">Rental Deals</a></li>
                <li><a href="{{ route('agent_registration') }}">Agent Registration</a></li>
                <li><a href="#">Register</a></li>
            </ul>
            @php
                use Illuminate\Support\Facades\Auth;
            @endphp
            <div class="nav__btns">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn" style="color: white;">Dashboard</a>

                        <span class="user-name"
                            style="color: rgb(0, 0, 0); margin-left: 10px;">{{ Auth::user()->name }}</span>
                        @if (Auth::user()->role === 'user')
                            <div class="profile-photo-nav">
                                <img src="{{ asset(Auth::user()->photo) }}" alt="Profile" />
                            </div>
                        @else
                            <div class="profile-photo-nav">
                                <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Profile" />
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn" style="color: white;">Log in</a>
                    @endauth
                @endif
            </div>


        </nav>
