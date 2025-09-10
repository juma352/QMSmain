<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\Staff;

use Illuminate\Support\Str;

class UserManagementController extends Controller
{
    /**
     * Display a listing of all users.
     */
    public function index()
    {
        // Fetch all users from the database, newest first, and paginate them.
        $users = User::latest()->paginate(15);
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        // Get all staff
        $staff = \App\Models\Staff::orderBy('first_name')->get();
        return view('users.create', compact('staff'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        try {
            \Log::info('Request data:', $request->all());

            // Add validation rules
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'staff_id' => [
                    'required',
                    'exists:staff,id',
                    function ($attribute, $value, $fail) {
                        $staff = Staff::find($value);
                        if ($staff && User::where('email', $staff->email)->exists()) {
                            $fail('This staff member already has a user account.');
                        }
                    },
                ],
                'role' => ['required', 'string', Rule::in(['admin', 'user','HOD','Staff'])],
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $validated = $validator->validated();

            // Find the staff member.
            $staff = \App\Models\Staff::findOrFail($validated['staff_id']);

            // Create the user with a temporary null hash password
            $user = User::create([
                'name' => $staff->first_name . ' ' . $staff->last_name,
                'email' => $staff->email,
                'role' => $validated['role'],
                'password' => Hash::make(null), // Temporary password hash
                'password_reset_required' => true // Flag to force password change
            ]);

            // Generate OTP
            $otp = rand(100000, 999999);
            
            // Update user with OTP
            $user->otp = $otp;
            $user->otp_expires_at = now()->addMinutes(15);
            $user->save();

            try {
                // Log before sending
                \Log::info('Attempting to send OTP email to: ' . $user->email);

                // Send the OTP email
                Mail::to($user->email)->send(new \App\Mail\SendOtpMail($user, $otp));

                // Log success
                \Log::info('Successfully sent OTP email to: ' . $user->email);

                return redirect()->route('users.index')
                    ->with('success', 'User created and OTP sent to ' . $user->email);
            } catch (\Exception $e) {
                // Log the email error
                \Log::error('Failed to send OTP email: ' . $e->getMessage());
                \Log::error('Email was meant for: ' . $user->email);

                // Delete the user since email failed
                $user->delete();

                throw new \Exception('Failed to send OTP email. Please try again. Error: ' . $e->getMessage());
            }

        } catch (\Exception $e) {
            // Log the error
            \Log::error('Error creating user: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create user. Please try again. Error: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing a specific user's role.
     */
    public function edit(User $user)
    {
        // Define the available roles for the dropdown in the view.
        $roles = ['admin', 'user'];
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user's role in the database.
     */
    public function update(Request $request, User $user)
    {
        // Validate the incoming request.
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['admin', 'user','HOD','Staff'])],
        ]);

        // Update the user's role with the validated data.
        $user->update($validated);

        // Redirect back to the user list with a success message.
        return redirect()->route('users.index')->with('success', 'User role updated successfully.');
    }

    /**
     * Reset the password for a given user.
     */
    public function resetPassword(User $user)
    {
        // Generate a new random password
        $newPassword = Str::random(10); // Generates a 10-character random string

        // Update the user's password
        $user->password = Hash::make($newPassword);
        $user->save();

        // Send email to the user with the new password
        // Assuming you have a Mailable class for this, e.g., new UserPasswordResetMail($newPassword)
        // For now, we'll use a simple Mail::raw for demonstration or if a dedicated Mailable isn't set up yet.
        Mail::raw("Your password has been reset. Your new password is: {$newPassword}", function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Your Password Has Been Reset');
        });

        return redirect()->route('users.index')
            ->with('success', 'Password for ' . $user->name . ' has been reset and sent to their email.');
    }
    public function deactivate($id)
{
    $user = User::findOrFail($id);
    $user->is_active = false;
    $user->save();

    return redirect()->back()->with('success', 'User deactivated successfully.');
}

public function activate($id)
{
    $user = User::findOrFail($id);
    $user->is_active = true;
    $user->save();

    return redirect()->back()->with('success', 'User activated successfully.');
}

/**
 * Send OTP to the user.
 */
public function sendOTP(User $user)
{
    // Generate a unique 6-digit OTP
    $otp = rand(100000, 999999);

    // Set the OTP and its expiration time (e.g., 15 minutes from now)
    $user->otp = $otp;
    $user->otp_expires_at = now()->addMinutes(15);
    $user->save();

        try {
            // Send the OTP using the new mail class
            Mail::to($user->email)->send(new \App\Mail\SendOtpMail($user, $otp));        // Redirect with a success message
        return redirect()->route('users.index')->with('success', 'OTP has been sent to ' . $user->name);
    } catch (\Exception $e) {
        // Log the error or handle it as needed
        return redirect()->route('users.index')->with('error', 'Failed to send OTP. Please try again later.');
    }
}

}
