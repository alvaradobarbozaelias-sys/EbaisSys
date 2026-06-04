<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validar los datos de entrada
        $credentiales = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        // Si no existe el usuario o la contraseña es incorrecta, se regresa un error
        if (!Auth::validate($credentiales)) {
            return back()->with('error2', 'El usuario no existe o la contraseña es incorrecta');
        }

        // Si usuario marca "Recordarme", se le asigna un tiempo de sesión más largo
        if ($request->has('rememberLogin')) {
            $remember = true;
        } else {
            $remember = false;
        }

        if (Auth::attempt($credentiales)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->rol->nombreRol == 'Administrador') {
                return redirect()->route('dashboard.admin');
            } elseif ($user->rol->nombreRol == 'Doctor') {
                return redirect()->route('doctor.index');
            } elseif ($user->rol->nombreRol == 'Paciente') {
                return redirect()->route('paciente.index');
            }

            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Credenciales incorrectas');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}