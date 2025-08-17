@extends('user.layout.master')

@section('content')
    <div class="main">
        <div class="container mt-5">
            @if (session('success'))
                <div class="alert alert-success w-100" style="max-width:350px;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="row">
                <!-- Settings Update -->
                <div class="col-md-6">
                    <h4>Update Profile Info</h4>
                    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" value="{{ $user->username }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" value="{{ $user->phone }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Address</label>
                            <input type="text" name="address" value="{{ $user->address }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Photo</label><br>
                            <input type="file" name="photo" class="form-control">
                            @if ($user->photo)
                                <img src="{{ asset($user->photo) }}" width="80" class="mt-2">
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>

                <!-- Password Change -->
                <div class="col-md-6">
                    <h4>Change Password</h4>
                    <form action="{{ route('settings.changePassword') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Current Password</label>
                            <input type="password" name="current_password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>New Password</label>
                            <input type="password" name="new_password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Confirm New Password</label>
                            <input type="password" name="new_password_confirmation" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-warning">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
