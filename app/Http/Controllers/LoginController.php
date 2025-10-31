<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Mostrar el formulario de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Procesar el login
    public function login(Request $request)
    {
        // Validar los datos
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Credenciales para probar (en un caso real esto vendría de la base de datos)
        $users = [
            'admin@bioparque.com' => [
                'password' => '12345678',
                'tipo' => 'admin',
                'nombre' => 'Administrador'
            ],
            'cuidador@bioparque.com' => [
                'password' => '12345678',
                'tipo' => 'cuidador',
                'nombre' => 'Cuidador'
            ],
            'visitante@bioparque.com' => [
                'password' => '12345678',
                'tipo' => 'visitante',
                'nombre' => 'Visitante'
            ]
        ];

        // Verificar credenciales
        if (isset($users[$request->email]) && $users[$request->email]['password'] === $request->password) {
            $user = $users[$request->email];
            
            // Guardar en sesión
            session([
                'user' => [
                    'email' => $request->email,
                    'nombre' => $user['nombre'],
                    'tipo' => $user['tipo']
                ],
                'logged_in' => true
            ]);

            // Redirigir según el tipo de usuario
            switch ($user['tipo']) {
                case 'admin':
                    return redirect()->route('admin.dashboard')
                         ->with('success', '¡Bienvenido Administrador!');
                
                case 'cuidador':
                    return redirect()->route('cuidador.dashboard')
                         ->with('success', '¡Bienvenido Cuidador!');
                
                case 'visitante':
                    return redirect()->route('visitante.dashboard')
                         ->with('success', '¡Bienvenido Visitante!');
                
                default:
                    return back()->withErrors(['email' => 'Tipo de usuario no válido.']);
            }
        }

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ]);
    }

    // Cerrar sesión
    public function logout()
    {
        session()->flush();
        return redirect('/login')->with('success', 'Sesión cerrada correctamente.');
    }
}