
@extends('layouts.app')

@section('title', 'Confirm Password')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h4>Confirm Your Password</h4>

                    <p class="text-muted">
                        Please confirm your password to continue.
                    </p>

                    <form method="POST" action="{{ url('/user/confirm-password') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Password</label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required
                                   autofocus>

                            @error('password')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button class="btn btn-primary w-100">
                            Confirm Password
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
