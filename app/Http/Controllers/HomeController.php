<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->intended('/login');
        }
        
        $allUsers = User::all();
        $user = Auth::user();
        return view('home', compact('allUsers', 'user'));
    }
}
