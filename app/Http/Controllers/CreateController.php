<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class CreateController extends Controller
{
    public function index() { return view('create'); }

    public function store(Request $request) {
                
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'surname' => ['nullable', 'string', 'max:200'],
            'nick' => ['required', 'string', 'max:100', 'unique:users,nick'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:3', 'confirmed'], // Exige password_confirmation
        ]);

        // 2. Insertar el usuario en la tabla de PostgreSQL
        DB::table('users')->insert([
            'role' => 'user',
            'name' => $request->name,
            'surname' => $request->surname,
            'nick' => $request->nick,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'image' => null, 
            'created_at' => now(),
            'updated_at' => now(),
        ]);



        // 3. Opcional: Iniciar sesión automáticamente después de registrarse
        // if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        //     $request->session()->regenerate();
        //     return redirect()->intended('/muro');
        // }

        return redirect('login')->with('success', '¡Registro completado! Ahora puedes iniciar sesión.');
    }
}
