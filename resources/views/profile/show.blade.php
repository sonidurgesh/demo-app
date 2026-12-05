@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h2>My Profile</h2>
        <p class="text-muted">View your account details and manage your profile picture.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        {{-- Profile Picture --}}
        <div class="col-md-4 mb-4">

            <div class="card shadow-sm">
                <div class="card-body text-center p-4">

                    <h5 class="mb-4">Profile Picture</h5>

                    @if($user->profile_photo_path)
                        <img
                            src="{{ route('profile.photo') }}"
                            alt="Profile Picture"
                            class="rounded-circle mb-3 border"
                            width="150"
                            height="150"
                            style="object-fit: cover;"
                        >
                    @else
                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width:150px;height:150px;font-size:50px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif

                    <h5>{{ $user->name }}</h5>

                    <p class="text-muted small">
                        {{ $user->email }}
                    </p>

                    <hr>

                    <form method="POST"
                          action="{{ route('profile.photo.update') }}"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3 text-start">
                            <label class="form-label">Choose Profile Picture</label>

                            <input type="file"
                                   name="profile_photo"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp"
                                   required>

                            <small class="text-muted">
                                JPG, JPEG, PNG or WEBP. Maximum 2 MB.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-upload"></i> Upload Picture
                        </button>

                    </form>

                    @if($user->profile_photo_path)

                        <form method="POST"
                              action="{{ route('profile.photo.remove') }}"
                              class="mt-2"
                              onsubmit="return confirm('Remove your profile picture?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-trash"></i> Remove Picture
                            </button>

                        </form>

                    @endif

                </div>
            </div>

        </div>

        {{-- User Information --}}
        <div class="col-md-8 mb-4">

            <div class="card shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Account Information</h5>
                </div>

                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>
                            <th width="30%">Full Name</th>
                            <td>{{ $user->name }}</td>
                        </tr>

                        <tr>
                            <th>Email Address</th>
                            <td>{{ $user->email }}</td>
                        </tr>

                        <tr>
                            <th>User ID</th>
                            <td>{{ $user->id }}</td>
                        </tr>

                        <tr>
                            <th>Email Verified</th>
                            <td>
                                @if($user->hasVerifiedEmail())
                                    <span class="badge bg-success">Verified</span>
                                @else
                                    <span class="badge bg-warning text-dark">Not Verified</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Account Created</th>
                            <td>{{ $user->created_at?->format('d M Y, h:i A') }}</td>
                        </tr>

                        <tr>
                            <th>Last Updated</th>
                            <td>{{ $user->updated_at?->format('d M Y, h:i A') }}</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
