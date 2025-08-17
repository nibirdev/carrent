@extends('layout.master')
@section('content')
    <div class="carDerails-container">
        <div class="details-page">
            <!-- Left Section -->
            <div class="left">
                <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->car_name }}" class="car-img">

                <h2 style="margin-bottom: 20px;">{{ $car->car_name }}</h2>

                <div class="agent-info">
                    {{-- <img src="{{ asset('storage/' . $car->agent->profile_picture) }}" alt="{{ $car->agent->name }}"> --}}
                    <img src="{{ asset('storage/' . $car->agent->photo) }}" alt="{{ $car->agent->name }}">
                    <div>
                        <strong>{{ $car->agent->name }}</strong><br>
                        <small>Verified Agent</small>
                    </div>
                </div>

                <p>{{ $car->description ?? 'No description available for this car.' }}</p>

                <div class="info-grid">
                    <div class="info-item">Color: {{ $car->color }}</div>
                    <div class="info-item">Model: {{ $car->model }}</div>
                    <div class="info-item">Type: {{ $car->type }}</div>
                    <div class="info-item">Year: {{ $car->year }}</div>
                    <div class="info-item">Speed: {{ $car->speed }} km/h</div>
                    <div class="info-item">Seats: {{ $car->people }}</div>
                </div>

                <div class="date-fields">
                    <form action="{{ route('rent.car', $car->id) }}" method="POST" class="d-inline">
                        @csrf
                        <label>From: <input type="date" id="fromDate" name="fromDate"
                                onchange="calculateRent()"></label>
                        <label>To: <input type="date" id="toDate" name="toDate" onchange="calculateRent()"></label>
                        <div class="rent-output">Total Rent: ৳<span id="totalRent">0</span></div>
                        <input type="hidden" name="total_price" id="total_price_input">
                        <button type="submit" class="rent-btn">Rent Now</button>
                    </form>

                </div>

                @if ($car->video_url)
                    <iframe src="{{ $car->video_url }}" frameborder="0" allowfullscreen></iframe>
                @endif
            </div>

            <!-- Right Sidebar Section -->
            <div class="right">
                <h4 style="margin-bottom: 20px;">Best Car Rentals</h4>
                @foreach ($bestCars as $best)
                    <div class="sidebar-card">
                        <img src="{{ asset('storage/' . $best->image) }}" alt="{{ $best->car_name }}">
                        <div class="sidebar-card-details">
                            <strong style="margin-right: 20px">{{ $best->car_name }}</strong>
                            {{ $best->model }}<br>
                            {{ $best->type }}<br>
                            ৳{{ number_format($best->daily_rent_price) }}/day
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @php
            $dailyRent = $car->daily_rent_price;
        @endphp

        <script>
            function calculateRent() {
                const fromDate = new Date(document.getElementById('fromDate').value);
                const toDate = new Date(document.getElementById('toDate').value);
                const dailyPrice = {{ $dailyRent }};

                if (fromDate && toDate && toDate >= fromDate) {
                    const diffTime = Math.abs(toDate - fromDate);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                    const total = diffDays * dailyPrice;
                    document.getElementById('totalRent').innerText = total;

                    // ✅ send to hidden input
                    document.getElementById('total_price_input').value = total;
                } else {
                    document.getElementById('totalRent').innerText = 0;
                    document.getElementById('total_price_input').value = 0;
                }
            }
        </script>

    </div>
@endsection
