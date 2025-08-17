@extends('agent.layout.master')

@section('content')
    <main class="main-container">
        <div class="container mt-5 bg-dark text-light p-4 rounded ">
            <h2 class="mb-4 text-center">🚗 Upload Car Details</h2>

            <form action="{{ route('agent.cars.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3 ">
                        <label class="form-label">Car Name</label>
                        <input type="text" name="car_name" class="form-control bg-secondary text-light" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Daily Rent Price (৳)</label>
                        <input type="number" name="daily_rent_price" class="form-control bg-secondary text-light" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Color</label>
                        <input type="text" name="color" class="form-control bg-secondary text-light" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Model</label>
                        <input type="text" name="model" class="form-control bg-secondary text-light" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Brand</label>
                        <input type="text" name="brand" class="form-control bg-secondary text-light" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select bg-secondary text-light" required>
                            <option value="Sedan">Sedan</option>
                            <option value="SUV">SUV</option>
                            <option value="Hatchback">Hatchback</option>
                            <option value="Convertible">Convertible</option>
                            <option value="Truck">Truck</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Year</label>
                        <input type="number" name="year" class="form-control bg-secondary text-light" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">People Capacity</label>
                        <input type="number" name="people" class="form-control bg-secondary text-light" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Top Speed (km/h)</label>
                        <input type="number" name="speed" class="form-control bg-secondary text-light" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Latitude</label>
                        <input type="text" name="latitude" class="form-control bg-secondary text-light"
                            placeholder="Optional">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Longitude</label>
                        <input type="text" name="longitude" class="form-control bg-secondary text-light"
                            placeholder="Optional">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Car Image</label>
                        <input type="file" name="image" id="imageInput" class="form-control bg-secondary text-light"
                            accept="image/*" required>

                        <!-- Live Preview -->
                        <div class="mt-3 text-center">
                            <img id="imagePreview" src="#" alt="Image Preview" class="img-fluid rounded d-none"
                                style="max-height: 200px;" />
                        </div>
                    </div>

                    <div class="col-md-12 text-center">
                        <button type="submit" class="btn btn-outline-light mt-3 px-5">Upload Car</button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <!-- JS for Image Preview -->
    <script>
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            const file = e.target.files[0];

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');
            } else {
                preview.src = "#";
                preview.classList.add('d-none');
            }
        });
    </script>
@endsection
