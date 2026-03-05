<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('user.profile', [
            'user' => $request->user(),
        ]);
    }

    public function edit(Request $request)
    {
        return view('user.profile-edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $credential = $request->validate([
            'nama' => 'required', 'max:100',
            'username' => 'required', 'alpha_dash', Rule::unique('users')->ignore($request->user()->id),
            'password_baru' => 'nullable', 'min:8', 'confirmed',
        ]);

        if ($request->password_baru) {
            $credential['password'] = bcrypt($request->password_baru);
        }

        $request->user()->update($credential);

        if ($request->password_baru) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')->with('update', 'success');
        } else {
            return redirect(route('profile.show'))->with('update', 'success');
        }
    }
}
