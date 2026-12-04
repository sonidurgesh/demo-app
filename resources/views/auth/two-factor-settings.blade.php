
@extends('layouts.app')

@section('title', 'Two-Factor Authentication')

@section('content')

@php
    $user = auth()->user();

    $enabled = $user->two_factor_secret !== null
        && $user->two_factor_confirmed_at !== null;
@endphp

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h3 class="mb-3">Two-Factor Authentication</h3>

                    <p class="text-muted">
                        Add an extra layer of security to your account.
                    </p>

                    @if (session('status') === 'two-factor-authentication-enabled')
                        <div class="alert alert-success">
                            2FA setup initiated. Scan the QR code and confirm
                            your authenticator code below.
                        </div>
                    @endif

                    @if (session('status') === 'two-factor-authentication-confirmed')
                        <div class="alert alert-success">
                            Two-factor authentication enabled successfully.
                        </div>
                    @endif

                    @if (session('status') === 'two-factor-authentication-disabled')
                        <div class="alert alert-warning">
                            Two-factor authentication has been disabled.
                        </div>
                    @endif

                    @if ($enabled)

                        <div class="alert alert-success">
                            Two-factor authentication is enabled.
                        </div>

                        <h5>Recovery Codes</h5>

                        <p class="text-muted">
                            Keep these codes somewhere safe.
                        </p>

                        <div class="bg-light border rounded p-3 mb-3">
                            @foreach ($user->recoveryCodes() as $code)
                                <div>{{ $code }}</div>
                            @endforeach
                        </div>

                        <form method="POST"
                              action="{{ url('/user/two-factor-recovery-codes') }}">
                            @csrf

                            <button class="btn btn-warning">
                                Regenerate Recovery Codes
                            </button>
                        </form>

                        <hr>

                        <form method="POST"
                              action="{{ url('/user/two-factor-authentication') }}">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger">
                                Disable 2FA
                            </button>
                        </form>

                    @else

                        @if ($user->two_factor_secret)

                            <h5>Scan QR Code</h5>

                            <p>
                                Scan this QR code using Google Authenticator
                                or Microsoft Authenticator.
                            </p>

                            <div class="border rounded p-3 text-center mb-3">
                                {!! $user->twoFactorQrCodeSvg() !!}
                            </div>

                            <h5>Confirm Authentication Code</h5>

                            <form method="POST"
                                  action="{{ url('/user/confirmed-two-factor-authentication') }}">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">
                                        Enter 6-digit OTP
                                    </label>

                                    <input type="text"
                                           name="code"
                                           class="form-control"
                                           inputmode="numeric"
                                           autocomplete="one-time-code"
                                           maxlength="6"
                                           required>
                                </div>

                                @error('code')
                                    <div class="text-danger mb-2">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <button class="btn btn-primary">
                                    Confirm and Enable 2FA
                                </button>
                            </form>

                        @else

                            <form method="POST"
                                  action="{{ url('/user/two-factor-authentication') }}">
                                @csrf

                                <button class="btn btn-primary">
                                    Enable Two-Factor Authentication
                                </button>
                            </form>

                        @endif

                    @endif

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
