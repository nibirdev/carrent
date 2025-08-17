@extends('agent.layout.master')

@section('content')
    <main class="p-4 main-container" style="background-color: #000; min-height: 100vh;">
        <div class="container bg-dark p-4 rounded">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-white">All Cars</h2>
                <a href="{{ route('agent.addCar') }}" class="btn btn-success">+ Add New Car</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-dark table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Car Name</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Type</th>
                        <th>Price/Day</th>
                        <th>Seats</th>
                        <th>Speed</th>
                        <th>Year</th>
                        <th>Color</th>
                        <th>Status</th>
                        <th>Photo</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cars as $index => $car)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $car->car_name }}</td>
                            <td>{{ $car->brand }}</td>
                            <td>{{ $car->model }}</td>
                            <td>{{ $car->type }}</td>
                            <td>(৳){{ number_format($car->daily_rent_price, 2) }}</td>
                            <td>{{ $car->people }}</td>
                            <td>{{ $car->speed }} km/h</td>
                            <td>{{ $car->year }}</td>
                            <td>{{ $car->color }}</td>
                            <td>
                                <span
                                    class="badge 
                                {{ $car->status == 'available' ? 'bg-success' : ($car->status == 'rented' ? 'bg-warning' : 'bg-danger') }}">
                                    {{ ucfirst($car->status) }}
                                </span>
                            </td>
                            <td>
                                @if ($car->image)
                                    <img src="{{ asset('storage/' . $car->image) }}" class="img-thumbnail" width="80">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('editCar', $car->id) }}" class="btn btn-warning btn-sm mb-1">Edit</a>
                                {{-- <a href="#" class="btn btn-warning btn-sm mb-1">Edit</a> --}}


                                <form action="{{ route('cars.destroy', $car->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Delete this car?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="text-center text-muted">No cars found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
@endsection
