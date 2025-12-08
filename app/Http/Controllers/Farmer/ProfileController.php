<?php
// app/Http/Controllers/Farmer/ProfileController.php
namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $farmer = Auth::user();
        
        return view('farmer.profile.edit', compact('farmer'));
    }
    
    public function update(Request $request)
    {
        $farmer = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $farmer->id,
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:500',
            'farm_name' => 'required|string|max:255',
            'farm_location' => 'required|string|max:255',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        
        $data = $request->only('name', 'email', 'phone', 'address', 'farm_name', 'farm_location');
        
        // Update password if provided
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $farmer->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
            }
            $data['password'] = Hash::make($request->password);
        }
        
        $farmer->update($data);
        
        return redirect()->route('farmer.profile.edit')
                       ->with('success', 'Profile updated successfully.');
    }
}