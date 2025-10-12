<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers(), 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio',
            'email.required' => 'El email es obligatorio',
            'email.unique' => 'Este email ya está registrado',
            'password.required' => 'La contraseña es obligatoria',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres',
            'password.mixed_case' => 'La contraseña debe contener mayúsculas y minúsculas',
            'password.numbers' => 'La contraseña debe contener números',
            'password.confirmed' => 'Las contraseñas no coinciden',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     */
    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'cliente', // Por defecto, nuevo usuario es cliente
            'is_active' => true,
            // email_verified_at NO se asigna (quedará null hasta que verifique)
        ]);

        return $user;
    }

    /**
     * Handle a registration request for the application.
     */
    public function register(\Illuminate\Http\Request $request)
    {
        $this->validator($request->all())->validate();

        event(new Registered(
            $user = $this->create($request->all())
        ));

        // Automáticamente se envía el email de verificación gracias al listener
        // LogEmailVerificationSent se ejecuta cuando ocurre el evento Registered

        if ($this->registered($request, $user)) {
            return $this->registered($request, $user);
        }

        return redirect($this->redirectPath())->with('status', 'Por favor, verifica tu email para completar el registro.');
    }

    /**
     * The user has been registered.
     */
    protected function registered(\Illuminate\Http\Request $request, $user)
    {
        return redirect()->route('verification.notice')
                    ->with('status', 'Registro exitoso. Por favor, verifica tu email.');
    }
}