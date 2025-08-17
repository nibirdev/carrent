@extends('agent.layout.master')

@section('content')
    <!-- Main -->
    <main class="main-container">
        <div class="main-title">
            <h2>DASHBOARD</h2>
        </div>

        <div class="main-cards">

            <div class="card">
                <div class="card-inner">
                    <h3 style="font-size:30px;">TOTAL CARS</h3>
                    <span class="material-icons-outlined">directions_car</span>
                </div>
                <h1>{{ $totalCars }}</h1>
            </div>

            <div class="card">
                <div class="card-inner">
                    <h3 style="font-size:30px;">UNIQUE BRANDS</h3>
                    <span class="material-icons-outlined">category</span>
                </div>
                <h1>{{ $uniqueBrands }}</h1>
            </div>

            <div class="card">
                <div class="card-inner">
                    <h3 style="font-size:30px;">TOTAL RENTED</h3>
                    <span class="material-icons-outlined">
                        shopping_cart</span>
                </div>
                <h1>{{ $totalRented }}</h1>
            </div>

            <div class="card">
                <div class="card-inner">
                    <h3 style="font-size:30px;">TOTAL EARNING</h3>
                    <span class="material-icons-outlined">attach_money</span>
                </div>
                <h1 style="font-size:30px;">(৳){{ number_format($totalEarnings, 2) }}</h1>
            </div>

        </div>

        <div class="charts">

            <div class="charts-card">
                <h2 class="chart-title">Top 5 Products</h2>
                <div id="bar-chart"></div>
            </div>

            <div class="charts-card">
                <h2 class="chart-title">Purchase and Sales Orders</h2>
                <div id="area-chart"></div>
            </div>

        </div>

        <script>
            // Pass PHP data to JS global variables
            window.brandLabels = {!! json_encode($brands) !!};
            window.brandCounts = {!! json_encode($counts) !!};

            // For monthly rentals chart
            window.monthLabels = {!! json_encode($months) !!};
            window.monthRentCounts = {!! json_encode($rentCounts) !!};
        </script>
        <script src="{{ asset('Assets/JS/agent_dashboard.js') }}"></script>
    </main>
    <!-- End Main -->
@endsection
