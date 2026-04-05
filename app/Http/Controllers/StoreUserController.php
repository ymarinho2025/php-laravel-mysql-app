<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;

class StoreUserController extends Controller
{
    public function storeUserLogin(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();
        return back();
    }
}
