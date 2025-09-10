<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class OtpController extends Controller
{
    /**
     * Show the OTP verification form.
     */
    public function showOtpForm()
    {
        return view('auth.otp');
    }

    /**
     * Verify the OTP and show the password reset form.
     */
    public function verifyOtp(Request $request)
    {
        // Validate the incoming request.
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'otp' => ['required', 'numeric'],
        ]);

        // Find the user by email.
        $user = User::where('email', $validated['email'])->first();

        // Check if the OTP is correct and not expired.
        if ($user->otp === $validated['otp'] && now()->isBefore($user->otp_expires_at)) {
            // Clear the OTP and its expiration time.
            $user->otp = null;
            $user->otp_expires_at = null;
            $user->save();

            // Log the user in and redirect to the password reset form.
            auth()->login($user);
            return redirect()->route('password.reset.form');
        }

        // Redirect back with an error message.
        return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
    }

    /**
     * Show the password reset form.
     */
    public function showPasswordResetForm()
    {
        return view('auth.passwords.reset');
    }

    /**
     * Reset the user's password.
     */
    public function resetPassword(Request $request)
    {
        // Validate the incoming request.
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Get the authenticated user.
        $user = auth()->user();

        // Update the user's password.
        $user->password = Hash::make($validated['password']);
        $user->save();

        // Redirect to the dashboard with a success message.
        return redirect('/dashboard')->with('success', 'Your password has been reset successfully.');
    }
}
