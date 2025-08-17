@extends('layout.master')
@section('content')

    <!-- ===== Banner Section ===== -->
    <section class="banner">
        <div class="banner-overlay">
            <h1>Rent Your Car</h1>
        </div>
    </section>

    <!-- ===== Filter Section ===== -->
    <section class="filter-section">
        <form method="GET" action="{{ route('carList') }}">
            <select name="brand">
                <option value="">Select Brand</option>
                @foreach ($brands as $b)
                    <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>
                        {{ $b }}
                    </option>
                @endforeach
            </select>

            <select name="color">
                <option value="">Select Color</option>
                @foreach ($colors as $c)
                    <option value="{{ $c }}" {{ request('color') == $c ? 'selected' : '' }}>
                        {{ $c }}
                    </option>
                @endforeach
            </select>

            <button type="submit"><i class="fa-solid fa-filter"></i> Apply</button>
        </form>
    </section>

    <!-- ===== Car Listing Section ===== -->
    <section class="car-listing">
        @if ($cars->count() > 0)
            @foreach ($cars as $car)
                <div class="car-card">
                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->model }}" class="car-img">

                    <div class="car-details">
                        <h2 class="car-title">{{ $car->car_name }} </h2>
                        <p class="car-meta">
                            Brand: <span class="highlight">{{ $car->brand }}</span> |
                            Color: <span class="highlight">{{ $car->color }}</span>
                        </p>

                        <div class="car-rating">
                            <span class="stars">★★★★☆</span>
                            <span class="reviews">5 Reviews</span>
                            <span class="price">৳{{ $car->daily_rent_price }} <small>/Day</small></span>
                        </div>

                        <div class="car-features">
                            <span><i class="fa-solid fa-gear"></i> {{ $car->type }}</span>
                            <span><i class="fa-solid fa-road"></i> {{ $car->people }} KM</span>
                            <span><i class="fa-solid fa-gas-pump"></i> {{ $car->speed }}</span>

                            <span><i class="fa-solid fa-calendar"></i> {{ $car->year }}</span>
                        </div>

                        <div class="car-footer">
                            <div class="location">
                                <!-- ✅ Agent Image and Name -->
                                <img src="{{ asset('storage/' . $car->agent->photo) }}" alt="Agent" class="owner">
                                <span>{{ $car->agent->name }}</span>
                            </div>
                            <a href="{{ route('carDetails', ['slug' => $car->slug]) }}" class="rent-btn">
                                <i class="fa-solid fa-calendar-check"></i> Rent Now
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <h3 style="text-align:center;">No cars found for given filter.</h3>
        @endif
    </section>

@endsection
