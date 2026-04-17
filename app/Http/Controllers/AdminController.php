<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    private $adminPassword = 'admin123';

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ]);

        if ($request->password === $this->adminPassword) {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['password' => 'Invalid password']);
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        $biodata = Biodata::first();
        return view('admin.dashboard', compact('biodata'));
    }

    public function update(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
            'institution' => 'required',
            'course' => 'required',
            'address' => 'required',
            'experience' => 'required',
            'hobby' => 'required',
            'skills' => 'required',
            'profile_image' => 'nullable|image|max:2048',
        ]);

        $biodata = Biodata::first() ?? new Biodata();
        
        $biodata->name = $request->name;
        $biodata->age = $request->age;
        $biodata->institution = $request->institution;
        $biodata->course = $request->course;
        $biodata->address = $request->address;
        $biodata->experience = $request->experience;
        $biodata->hobby = $request->hobby;
        $biodata->skills = $request->skills;

        if ($request->hasFile('profile_image')) {
            if ($biodata->profile_image) {
                Storage::disk('public')->delete($biodata->profile_image);
            }
            $path = $request->file('profile_image')->store('profile', 'public');
            $biodata->profile_image = $path;
        }

        $biodata->save();

        return back()->with('success', 'Biodata updated successfully!');
    }
}
