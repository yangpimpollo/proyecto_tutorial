<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth; 

class LogController extends Controller
{
    public function index() { return view('login'); }

    public function login(Request $request) {
        $username = $request->input('username');
        $password = $request->input('password'); 
        // $credentials = $request->validate([
        //     'name' => 'required',
        //     'password' => 'required',
        // ]);

        $user = User::where('name', $username)->first();

        if ($user && password_verify($password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();
            return back()->with('status', '¡Bienvenido!');
        }

        // if (Auth::attempt($credentials)) {
        //     $request->session()->regenerate();
        //     // dd("El login falló. Usuario: " . $request->name . " Password: " . $request->password);
        //     return redirect()->intended('/');
        //     //return back()->with('status', '¡Bienvenido!');
        // }

        // dd("El login falló. Usuario: " . $request->name . " Password: " . $request->password);
        return back()->with(['status' => 'Credenciales incorrectas']);


        
    }
}
