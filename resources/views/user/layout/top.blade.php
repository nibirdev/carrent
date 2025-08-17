<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Profile Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Assets/CSS/userProfile.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">


</head>

<body>
    <header>
        <h1>User Profile</h1>
        <p>Home > User Profile</p>
    </header>

    <div class="container">
        <div class="sidebar">
            <div class="profile-card">
                <img src="{{ asset(Auth::user()->photo) }}" alt="Profile" class="profile-img" />
                <h3>{{ Auth::user()->name }}</h3>

            </div>

            <div class="category-card">
                <ul class="list-unstyled">
                    <li><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li><a href="{{ route('user.rentals') }}" class="text-decoration-none">Booking</a></li>
                    <li><a href="{{ route('settings.edit') }}" class="text-decoration-none">Setting</a></li>
                    <li><a href="{{ route('user.logout') }}" class="text-decoration-none">Logout</a></li>
                </ul>

            </div>
        </div>
