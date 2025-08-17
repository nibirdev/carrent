@extends('user.layout.master')

@section('content')
    <div class="main">
        <div class="card">
            <h2>Welcome to Your Rental Dashboard</h2>
            <small>{{ Auth::user()->name }} &nbsp; | &nbsp; {{ now()->format('F d, Y') }}</small>
            <div class="stats">
                <div class="stat green">{{ $running }}<br>Running Rentals</div>
                <div class="stat yellow">{{ $totalRent }}<br>Total Cars Rented</div>
                <div class="stat blue">{{ $totalSpend }}<br>Total Spend</div>
            </div>
        </div>


    </div>
@endsection
