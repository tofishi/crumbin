<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        return view('frontend.user.dashboard', compact('user'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('frontend.user.dashboard', compact('user'));
    }
}
