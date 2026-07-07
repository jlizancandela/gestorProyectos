<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class Auth extends Controller
{
    /**
     * Autentica a un usuario y devuelve un token de acceso.
     *
     * @return JsonResponse
     *
     * @throws ValidationException
     */
    public function login(Request $request)
    {
        // Valida los datos de entrada del formulario de inicio de sesión.
        // Es fundamental para asegurar que el email y la contraseña se envían correctamente.
        $request->validate([
            'email' => 'required|email', // El campo 'email' es obligatorio y debe tener formato de email.
            'password' => 'required',      // El campo 'password' es obligatorio.
        ]);

        // Busca al primer usuario que coincida con el email proporcionado.
        // Es el primer paso para verificar la identidad del usuario.
        $user = User::where('email', $request->email)->first();

        // Verifica si el usuario no fue encontrado o si la contraseña no es válida.
        // `Hash::check` compara de forma segura la contraseña enviada con la almacenada (hasheada).
        if (! $user || ! Hash::check($request->password, $user->password)) {
            // Si la autenticación falla, se lanza una excepción con un mensaje de error.
            // Esto previene ataques de enumeración de usuarios al no especificar si falló el email o la contraseña.
            throw ValidationException::withMessages([
                'email' => ['Estas credenciales no coinciden con nuestros registros.'],
            ]);
        }

        // Si las credenciales son correctas, se genera un nuevo token de API para el usuario.
        // Este token se usará para autenticar las solicitudes posteriores a la API.
        $token = $user->createToken('api-token')->plainTextToken;

        // Devuelve una respuesta JSON con los datos del usuario autenticado y el token de acceso.
        // El cliente puede almacenar este token para futuras peticiones.
        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Cierra la sesión del usuario y revoca el token actual.
     *
     * @return JsonResponse
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }
}
