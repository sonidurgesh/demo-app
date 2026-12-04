
@extends('layouts.app')

@section('title', 'Two-Factor Verification')

@section('content')

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h4 class="mb-3">Two-Factor Verification</h4>

                    <p class="text-muted">
                        Enter the six-digit code from your authenticator app.
                    </p>

                    <form method="POST" action="{{ url('/two-factor-challenge') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Authentication Code</label>

                            <input type="text"
                                   name="code"
                                   class="form-control"
                                   inputmode="numeric"
                                   autocomplete="one-time-code"
                                   maxlength="6"
                                   autofocus>
                        </div>

                        @error('code')
                            <div class="text-danger mb-3">
                                {{ $message }}
                            </div>
                        @enderror

                        <button class="btn btn-primary w-100">
                            Verify Code
                        </button>
                    </form>

                    <hr>

                    <p class="text-muted small">
                        Lost your authenticator device? Use a recovery code.
                    </p>

                    <form method="POST" action="{{ url('/two-factor-challenge') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Recovery Code</label>

                            <input type="text"
                                   name="recovery_code"
                                   class="form-control">
                        </div>

                        @error('recovery_code')
                            <div class="text-danger mb-3">
                                {{ $message }}
                            </div>
                        @enderror

                        <button class="btn btn-outline-secondary w-100">
                            Verify Recovery Code
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
