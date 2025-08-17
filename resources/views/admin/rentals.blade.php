@extends('admin.layout.master')

@section('content')
    <main>
        <h1>All Rentals</h1>

        <table class="full-table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Car</th>
                    <th>User Name</th>
                    <th>Agent Name</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($rentals as $rental)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $rental->car->brand }} {{ $rental->car->model }}</td>
                        <td>{{ $rental->user->name }}</td>
                        <td>{{ $rental->agent->name ?? 'N/A' }}</td>
                        <td>{{ $rental->start_date }}</td>
                        <td>{{ $rental->end_date }}</td>
                        <td>৳{{ $rental->price }}</td>
                        <td>
                            <span class="{{ $rental->status == 'Pending' ? 'badge-warning' : 'badge-success' }}">
                                {{ ucfirst($rental->status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </main>
@endsection
