@extends('agent.layout.master')

@section('content')
    <main class="main-container">
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-8">

                    {{-- Profile Update Card --}}
                    <div class="card shadow-lg border-0 mb-4">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Update Profile</h4>
                        </div>
                        <div class="card-body bg-dark text-light">
                            <form action="{{ route('agent.settings.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control bg-dark text-white"
                                        value="{{ old('name', $agent->name) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control bg-dark text-white"
                                        value="{{ old('username', $agent->username) }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control bg-dark text-white"
                                        value="{{ old('phone', $agent->phone) }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control bg-dark text-white"
                                        value="{{ old('address', $agent->address) }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Profile Photo</label>
                                    <input type="file" name="photo" class="form-control">
                                    @if ($agent->photo)
                                        <img src="{{ asset('storage/' . $agent->photo) }}" class="img-thumbnail mt-2"
                                            width="100">
                                    @endif
                                </div>

                                <button type="submit" class="btn btn-success">Save Changes</button>
                            </form>
                        </div>
                    </div>

                    {{-- Password Update Card --}}
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-warning text-dark">
                            <h4 class="mb-0">Change Password</h4>
                        </div>
                        <div class="card-body bg-dark text-light">
                            <form action="{{ route('agent.settings.password') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" name="current_password" class="form-control bg-dark text-white"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="new_password" class="form-control bg-dark text-white"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" name="new_password_confirmation"
                                        class="form-control bg-dark text-white" required>
                                </div>

                                <button type="submit" class="btn btn-danger">Update Password</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
@endsection
