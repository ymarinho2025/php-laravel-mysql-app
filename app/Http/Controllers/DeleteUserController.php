<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DeleteUserController extends Controller
{
    public function deleteUser(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return back()->route('login');
    }
}