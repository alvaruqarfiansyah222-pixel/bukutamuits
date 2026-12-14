<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('staff_id')) return redirect()->route('admin.dashboard');
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $staff = Staff::where('username', $data['username'])->first();

        if (!$staff || !Hash::check($data['password'], $staff->password)) {
            return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
        }

        $request->session()->regenerate();
        $request->session()->put([
            'staff_id' => $staff->id,
            'staff_name' => $staff->name,
            'staff_role' => $staff->role,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Berhasil masuk ke dashboard.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['staff_id', 'staff_name', 'staff_role']);
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Anda berhasil keluar dari sistem.');
    }
}
