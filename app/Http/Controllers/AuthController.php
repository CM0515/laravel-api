<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Mostrar formulario de login
     */
    public function showLoginForm()
    {
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Use POST /api/login to authenticate'], 200);
        }

        if (Auth::check()) {
            return redirect()->route('users.index');
        }

        return view('auth.login');
    }

    /**
     * Procesar login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ], [
            'email.required' => 'El email es obligatorio',
            'email.email' => 'Ingresa un email válido',
            'password.required' => 'La contraseña es obligatoria',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // If this is an API login request, issue a Sanctum token
            if ($request->is('api/*')) {
                $user = Auth::user();
                $token = $user->createToken('api-token')->plainTextToken;
                return response()->json(['message' => 'Autenticado', 'user' => $user, 'token' => $token], 200);
            }

            if ($request->wantsJson()) {
                return response()->json(['message' => 'Autenticado', 'user' => Auth::user()], 200);
            }

            return redirect()->route('users.index')->with('success', 'Bienvenido!');
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Las credenciales no coinciden con nuestros registros.'], 401);
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        // If API token auth, revoke current token
        if ($request->is('api/*') && $request->user()) {
            $request->user()->currentAccessToken()->delete();
            return response()->json(['message' => 'Token revocado, sesión cerrada'], 200);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if ($request->wantsJson()) {
            return response()->json(['message' => 'Sesión cerrada exitosamente'], 200);
        }

        return redirect('/login')->with('success', 'Sesión cerrada exitosamente');
    }

    /**
     * Mostrar formulario de registro
     */
    public function showRegisterForm()
    {
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Use POST /api/register to create a user'], 200);
        }

        return view('auth.register');
    }

    /**
     * Procesar registro
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio',
            'email.required' => 'El email es obligatorio',
            'email.email' => 'Ingresa un email válido',
            'email.unique' => 'Este email ya está registrado',
            'password.required' => 'La contraseña es obligatoria',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres',
            'password.confirmed' => 'Las contraseñas no coinciden',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        if ($request->is('api/*')) {
            $token = $user->createToken('api-token')->plainTextToken;
            return response()->json(['message' => 'Cuenta creada exitosamente', 'user' => $user, 'token' => $token], 201);
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Cuenta creada exitosamente', 'user' => $user], 201);
        }

        return redirect()->route('users.index')->with('success', 'Cuenta creada exitosamente!');
    }
}
