@extends('admin.layout.master')


@section('content')
    <main>
        <div class="setting_container">
            <div class="profile-card">
                <div class="card-header primary-bg">
                    <h4>Update Profile</h4>
                </div>
                <div class="card-body dark-bg light-text">
                    <form action="{{ route('Admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" value="{{ old('name', $agent->name) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" value="{{ old('username', $agent->username) }}">
                        </div>

                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $agent->phone) }}">
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" name="address" value="{{ old('address', $agent->address) }}">
                        </div>

                        <div class="form-group">
                            <label>Profile Photo</label>
                            <input type="file" name="photo">
                            @if ($agent->photo)
                                <img src="{{ asset('storage/' . $agent->photo) }}" class="profile-photo">
                            @endif
                        </div>

                        <button type="submit" class="btn-success">Save Changes</button>
                    </form>
                </div>
            </div>

            <div class="profile-card">
                <div class="card-header warning-bg">
                    <h4>Change Password</h4>
                </div>
                <div class="card-body dark-bg light-text">
                    <form action="{{ route('Admin.settings.password') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" required>
                        </div>

                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" required>
                        </div>

                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" name="new_password_confirmation" required>
                        </div>

                        <button type="submit" class="btn-danger">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
