@extends('agent.layout.master')

@section('content')

    <main class="p-4 main-container" style="background-color: #000; min-height: 100vh;">
        <div class="container bg-dark p-4 rounded">
            <h2 class="text-white mb-4">Edit Car</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> Please fix the errors below.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-bl">Car Name</label>
                        <input type="text" name="car_name" value="{{ $car->car_name }}"
                            class="form-control text-black">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white">Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $car->slug) }}" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label text-white">Daily Rent Price</label>
                        <input type="number" step="0.01" name="daily_rent_price"
                            value="{{ old('daily_rent_price', $car->daily_rent_price) }}" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label text-white">Year</label>
                        <input type="number" name="year" value="{{ old('year', $car->year) }}" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label text-white">Color</label>
                        <input type="text" name="color" value="{{ old('color', $car->color) }}" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label text-white">Type</label>
                        <input type="text" name="type" value="{{ old('type', $car->type) }}" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label text-white">Model</label>
                        <input type="text" name="model" value="{{ old('model', $car->model) }}" class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label text-white">Brand</label>
                        <input type="text" name="brand" value="{{ old('brand', $car->brand) }}" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label text-white">Seating Capacity</label>
                        <input type="number" name="people" value="{{ old('people', $car->people) }}"
                            class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label text-white">Speed (km/h)</label>
                        <input type="number" name="speed" value="{{ old('speed', $car->speed) }}" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label text-white">Status</label>
                        <select name="status" class="form-select">
                            <option value="available" {{ $car->status == 'available' ? 'selected' : '' }}>Available
                            </option>
                            <option value="rented" {{ $car->status == 'rented' ? 'selected' : '' }}>Rented</option>
                            <option value="maintenance" {{ $car->status == 'maintenance' ? 'selected' : '' }}>Maintenance
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label text-white">Verification</label>
                        <select name="is_verified" class="form-select">
                            <option value="0" {{ !$car->is_verified ? 'selected' : '' }}>Not Verified</option>
                            <option value="1" {{ $car->is_verified ? 'selected' : '' }}>Verified</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white">Image</label>
                        <input type="file" name="image" class="form-control">
                        @if ($car->image)
                            <img src="{{ asset('storage/' . $car->image) }}" class="img-thumbnail mt-2" width="150">
                        @endif
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update Car</button>
                <a href="#" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </main>
@endsection
