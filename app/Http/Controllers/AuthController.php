<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = trim($credentials['login']);
        $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL) !== false;

        // If user typed an '@' but email format is invalid
        if (str_contains($loginInput, '@') && !$isEmail) {
            return back()->withErrors([
                'login' => 'Please enter a valid email address (e.g., name@gmail.com).',
            ])->onlyInput('login');
        }

        $field = $isEmail ? 'email' : 'phone';
        $loginValue = $isEmail ? strtolower($loginInput) : $loginInput;

        // Check if account exists
        $user = User::where($field, $loginValue)->first();

        if (!$user) {
            return back()->withErrors([
                'login' => 'No account found with this ' . ($isEmail ? 'email address' : 'phone number') . '. Please check for typos or register a new account.',
            ])->onlyInput('login');
        }

        // Check if account is suspended
        if ($user->status === UserStatus::SUSPENDED) {
            return back()->withErrors([
                'login' => 'Your account has been suspended by administration. Please contact support.',
            ])->onlyInput('login');
        }

        // Verify password
        if (!Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'password' => 'The password you entered is incorrect.',
            ])->onlyInput('login');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended('/admin');
        }

        if ($user->isOwner()) {
            return redirect()->intended(route('owner.dashboard'));
        }

        return redirect()->intended(route('search'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email:rfc,filter', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'role' => 'required|string|in:driver,owner',
            'plate_no' => 'nullable|string|max:30',
            'vehicle_type' => 'nullable|string',
            'nid_front' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:4096',
            'nid_back' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:4096',
        ], [
            'email.email' => 'Please enter a valid email address (e.g., yourname@gmail.com).',
            'email.unique' => 'This email address is already registered. Please log in instead.',
            'phone.unique' => 'This phone number is already registered.',
            'password.min' => 'Password must be at least 8 characters long.',
        ]);

        $roleEnum = $data['role'] === 'owner' ? UserRole::OWNER : UserRole::DRIVER;

        $nidFrontPath = null;
        $nidBackPath = null;
        if ($request->hasFile('nid_front')) {
            $nidFrontPath = $request->file('nid_front')->store('nid', 'local');
        }
        if ($request->hasFile('nid_back')) {
            $nidBackPath = $request->file('nid_back')->store('nid', 'local');
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => $roleEnum,
            'status' => $roleEnum === UserRole::OWNER ? UserStatus::PENDING : UserStatus::ACTIVE,
            'nid_front' => $nidFrontPath,
            'nid_back' => $nidBackPath,
        ]);

        \Spatie\Permission\Models\Role::findOrCreate($data['role'], 'web');
        $user->assignRole($data['role']);

        if ($roleEnum === UserRole::DRIVER && !empty($data['plate_no'])) {
            Vehicle::create([
                'user_id' => $user->id,
                'plate_no' => $data['plate_no'],
                'type' => $data['vehicle_type'] ?? 'sedan',
            ]);
        }

        Auth::login($user);

        if ($user->isOwner()) {
            return redirect()->route('owner.dashboard')
                ->with('warning', 'Your owner account has been registered and is pending NID verification by Nikote Admin.');
        }

        return redirect()->route('search')->with('success', 'Welcome to Nikote! Your driver account is active.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
