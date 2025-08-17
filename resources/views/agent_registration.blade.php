@extends('layout.master')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white text-center rounded-top-4">
                        <h4 class="mb-0">Agent Application Form</h4>
                    </div>
                    <div class="card-body p-4">

                        <!-- Success Message -->
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('agent.apply.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Personal Info -->
                            <h5 class="mb-3">Personal Information</h5>
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control"
                                    placeholder="Enter your full name" value="{{ old('full_name') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email"
                                    value="{{ old('email') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control"
                                    placeholder="Enter your phone number" value="{{ old('phone') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2" placeholder="Enter your address">{{ old('address') }}</textarea>
                            </div>

                            <!-- Identity Verification -->
                            <h5 class="mt-4 mb-3">Identity Verification</h5>
                            <div class="mb-3">
                                <label class="form-label">National ID / Passport No.</label>
                                <input type="text" name="nid_passport" class="form-control"
                                    placeholder="Enter ID or Passport Number" value="{{ old('nid_passport') }}">
                            </div>

                            <!-- Business Info -->
                            <h5 class="mt-4 mb-3">Business Information</h5>
                            <div class="mb-3">
                                <label class="form-label">Company / Business Name (optional)</label>
                                <input type="text" name="business_name" class="form-control" placeholder="If applicable"
                                    value="{{ old('business_name') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Trade License (Upload, if any)</label>
                                <input type="file" name="trade_license" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Experience in Car Rental</label>
                                <textarea name="experience" class="form-control" rows="2" placeholder="Describe briefly (optional)">{{ old('experience') }}</textarea>
                            </div>

                            <!-- Submit -->
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Apply as Agent</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
