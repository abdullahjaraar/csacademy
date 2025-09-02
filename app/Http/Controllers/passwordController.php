<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class passwordController extends Controller
{
    //

    public function create() {
        return view('frontEnd.change-password-page');
    }

    public function changePassword(Request $request) {

        $request->validate([
            'password' => 'required',
            'new_password' => 'required|same:confirm-password',
            'confirm-password' => 'required',
        ]);

        if(!Hash::check($request->password, auth()->user()->password)) {
            return back()->with('Success','Password does not match');
        } else {
            User::whereId(auth()->user()->id)->update([
                'password'=>Hash::make($request->new_password)
            ]);
            return redirect(route('dashboard'))->with('Success', 'Password changed Successfuly!');
        }

    }
}
