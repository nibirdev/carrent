@extends('user.layout.master')

@section('content')
    <div class="main">
        <div class="container mt-4">
            <div class="col-md-12">
                <h3>My Rentals</h3>
            </div>

            <!-- Current Rentals -->
            <div class="col-md-12">
                <div class="mb-4">
                    <h5>Current Rentals</h5>
                    @if ($current->count())
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Car</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($current as $rental)
                                    <tr>
                                        <td>{{ $rental->car->brand }} - {{ $rental->car->model }}</td>
                                        <td>{{ $rental->start_date }}</td>
                                        <td>{{ $rental->end_date }}</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">No active rentals.</p>
                    @endif
                </div>
            </div>

            <!-- Future Rentals -->
            <div class="col-md-12">
                <div class="mb-4">
                    <h5>Upcoming Rentals</h5>
                    @if ($future->count())
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Car</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($future as $rental)
                                    <tr>
                                        <td>{{ $rental->car->brand }} - {{ $rental->car->model }}</td>
                                        <td>{{ $rental->start_date }}</td>
                                        <td>{{ $rental->end_date }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">No future bookings.</p>
                    @endif
                </div>
            </div>

            <!-- Previous Rentals -->
            <div class="col-md-12">
                <div class="mb-4">
                    <h5>Previous Rentals</h5>
                    @if ($previous->count())
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Car</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($previous as $rental)
                                    <tr>
                                        <td>{{ $rental->car->brand }} - {{ $rental->car->model }}</td>
                                        <td>{{ $rental->start_date }}</td>
                                        <td>{{ $rental->end_date }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">No previous rentals.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
