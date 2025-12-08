<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:15'],
            'address' => ['required', 'string', 'max:500'],
            'user_type' => ['required', 'in:customer,farmer'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'farm_name' => ['nullable', 'required_if:user_type,farmer', 'string', 'max:255'],
            'farm_location' => ['nullable', 'required_if:user_type,farmer', 'string', 'max:255'],
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'user_type' => $request->user_type,
            'password' => Hash::make($request->password),
        ];

        // Add farmer-specific fields
        if ($request->user_type === 'farmer') {
            $userData['farm_name'] = $request->farm_name;
            $userData['farm_location'] = $request->farm_location;
        }

        $user = User::create($userData);

        event(new Registered($user));

        Auth::login($user);

        // Redirect based on user type
        if ($user->isFarmer()) {
            return redirect()->route('farmer.dashboard');
        }

        return redirect()->route('customer.dashboard');
    }
}