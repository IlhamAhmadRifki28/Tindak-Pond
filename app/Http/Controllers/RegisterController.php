<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register.index',[
            'title'=>'Register',
            'active'=>'register'
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama'=>'required|max:70',
            'username'=>'required|max:70',
            'email'=>'required|email:dns|unique:user',
            'password'=>'required|min:5|max:255'
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);

        User::create($validatedData);

        //session()->flash('berhasil', 'Registrasi Berhasil!! Silahkan Login');

        return redirect('/login')->with('berhasil','Registrasi Berhasil!! Silahkan Login');
    }
}
