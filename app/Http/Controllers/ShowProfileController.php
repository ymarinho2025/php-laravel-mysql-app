<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShowProfileController extends Controller
{
    public function showProfile()
    {
        if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    return view('User.profile', compact('user'));
    }
}
