<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'displayname' => 'required|string|max:50',
            'username' => 'required|string|min:3|max:30|alpha_dash|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
            'bio' => 'nullable|string|max:300',
        ]);

        $user = User::create([
            'displayname' => $validated['displayname'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'bio' => $validated['bio'] ?? null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('tasks.index')->with('success','Account successfully registered!');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('tasks.index'))->with('success','Successfully logged in!');
        }

        return back()->withErrors([
            'username' => 'Invalid username or password.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function profile()
    {
        return view('profile.profile');
    }

    public function publicProfile(String $username)
    {
        $user = User::where('username', $username)->first();

        if (!$user) {
            return response()->view('errors.profile-not-found', [], 404);
        }

        return view('profile.public', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $rules = [
            'displayname' => 'required|string|max:50',
            'username' => 'required|string|min:3|max:30|alpha_dash|unique:users,username,' . $user->id,
            'bio' => 'nullable|string|max:300',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:8|confirmed';
            $rules['current_password'] = 'required|current_password';
        }

        $validated = $request->validate($rules);

        $user->displayname = $validated['displayname'];
        $user->username = $validated['username'];
        $user->bio = $validated['bio'] ?? null;

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }

    public function updateProfilePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = $request->user();
        $oldPicture = $user->profile_picture;

        $path = $request->file('profile_picture')->store('profile-pictures', 'public');

        if (!$path) {
            return back()->withErrors([
                'profile_picture' => 'Failed to upload profile picture. Please try again.',
            ]);
        }

        $user->profile_picture = $path;
        $user->save();

        if ($oldPicture) {
            Storage::disk('public')->delete($oldPicture);
        }

        return redirect()->route('profile')->with('success', 'Profile picture updated successfully!');
    }

}
