<?php
namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

/**
 * After registration, do not keep the user logged in.
 * Fortify logs the new user in automatically, so log them out
 * and send them to the login page with a success message.
 */
class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        Auth::guard(config('fortify.guard'))->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($request->wantsJson()) {
            return new JsonResponse(['message' => 'Account created successfully. Please log in.'], 201);
        }

        return redirect()
            ->route('login')
            ->with('status', 'Account created successfully. Please log in.');
    }
}
