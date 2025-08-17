@extends('admin.layout.master')

@section('content')
    <main>
        <h1>Dashboard</h1>

        <div class="date">
            <input type="date">
        </div>

        <div class="insights">

            <!-- Total Rentals -->
            <div class="sales">
                <span class="material-symbols-sharp">trending_up</span>
                <div class="middle">

                    <div class="left">
                        <h3>Total Rentals</h3>
                        <h1>{{ $totalRentals }}</h1>
                    </div>

                </div>
                <small>All Time</small>
            </div>

            <!-- Total Users -->
            <div class="expenses">
                <span class="material-symbols-sharp">person</span>
                <div class="middle">

                    <div class="left">
                        <h3>Total Users</h3>
                        <h1>{{ $totalUsers }}</h1>
                    </div>


                </div>
                <small>Registered Users</small>
            </div>

            <!-- Total Cars -->
            <div class="income">
                <span class="material-symbols-sharp">directions_car</span>
                <div class="middle">

                    <div class="left">
                        <h3>Total Cars</h3>
                        <h1>{{ $totalCars }}</h1>
                    </div>


                </div>
                <small>Available Cars</small>
            </div>

        </div>
        <!-- end insights -->

        <div class="recent_order">
            <h2>Recent Rentals</h2>
            <table>
                <thead>
                    <tr>
                        <th>Car</th>
                        <th>Rental ID</th>
                        <th>Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($last5Rentals as $rental)
                        <tr>
                            <td>{{ $rental->car->brand }} {{ $rental->car->model }}</td>
                            <td>{{ $rental->id }}</td>
                            <td>৳{{ $rental->price }}</td>
                            <td class="{{ $rental->status == 'Pending' ? 'warning' : 'success' }}">
                                {{ $rental->status }}
                            </td>
                            <td class="primary">Details</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <a href="#">Show All</a>
        </div>

    </main>

    <div class="right">
        <div class="top">
            <button id="menu_bar">
                <span class="material-symbols-sharp">menu</span>
            </button>

            <div class="theme-toggler">
                <span class="material-symbols-sharp active">light_mode</span>
                <span class="material-symbols-sharp">dark_mode</span>
            </div>
            <div class="profile">
                <div class="info">
                    <p><b>{{ Auth::user()->name }}</b></p>
                    <p>{{ Auth::user()->role ?? 'Admin' }}</p>
                </div>
                <div class="profile-photo">
                    <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Profile Photo" />
                </div>
            </div>
        </div>

        <div class="recent_updates" style="margin-left:20px;">
            <h2 style="margin-top:80px;">Total Earnings</h2>
            <div>
                <h3 style="margin-top:10px; font-size:20px;">৳{{ $totalEarnings }}</h3>
                <small class="text-muted">Income from all rentals</small>
            </div>
        </div>

        <div class="sales-analytics">
            <h2>Quick Stats</h2>

            <div class="item onlion">
                <div class="icon">
                    <span class="material-symbols-sharp">shopping_cart</span>
                </div>
                <div class="right_text">
                    <div class="info">
                        <h3>Avg. Rental Price</h3>
                        <small class="text-muted">based on all</small>
                    </div>
                    @php
                        $avgRental = $totalRentals > 0 ? round($totalEarnings / $totalRentals) : 0;
                    @endphp
                    <h3>৳{{ $avgRental }}</h3>
                </div>
            </div>

        </div>

        <div class="item add_product">
            <div>
                <span class="material-symbols-sharp">add</span>
            </div>
        </div>

    </div>
@endsection
