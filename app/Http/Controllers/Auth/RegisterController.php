<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Sakila\Customer;
use App\Models\ActivityLog;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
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
        // Usar transacción para garantizar consistencia
        DB::beginTransaction();

        try {
            // Crear usuario en BD local
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'cliente',
                'is_active' => true,
            ]);

            // Crear cliente en BD Sakila
            $customer = $this->createSakilaCustomer($user);

            // Vincular el cliente con el usuario
            $user->update([
                'customer_id' => $customer->customer_id,
                'store_id' => $customer->store_id,
            ]);

            // Registrar en activity logs
            ActivityLog::create([
                'user_id' => $user->id,
                'action_type' => 'register',
                'action_name' => 'Registro de Usuario',
                'description' => "Nuevo usuario registrado: {$user->email}",
                'severity' => 'info',
            ]);

            DB::commit();

            return $user;

        } catch (\Exception $e) {
            DB::rollBack();

            // Registrar error
            ActivityLog::create([
                'user_id' => null,
                'action_type' => 'register',
                'action_name' => 'Error en Registro',
                'description' => "Error al registrar usuario {$data['email']}: {$e->getMessage()}",
                'severity' => 'error',
            ]);

            throw $e;
        }
    }

    /**
     * Crear registro en tabla customer de Sakila
     */
    private function createSakilaCustomer(User $user): Customer
    {
        // Obtener tienda por defecto (store_id = 1)
        $storeId = 1;

        // Dividir el nombre en first_name y last_name
        $nameParts = explode(' ', $user->name, 2);
        $firstName = $nameParts[0] ?? $user->name;
        $lastName = $nameParts[1] ?? '';

        // Si no hay apellido, usar una parte del nombre
        if (empty($lastName)) {
            $lastName = $firstName;
        }

        // Obtener address_id por defecto (buscar el primero disponible)
        // $addressId = DB::connection('sakila')
        //     ->table('address')
        //     ->value('address_id');

        // Si no hay dirección, usar NULL (el cliente puede completarlo después)
        // if (!$addressId) {
        //     $addressId = null;
        // }

        // Crear cliente en BD Sakila
        $customer = Customer::create([
            'store_id' => $storeId,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $user->email,
            // 'address_id' => $addressId,
            'active' => 1,
            'user_id' => $user->id, // Vincular con el usuario creado
        ]);

        return $customer;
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

        if ($this->registered($request, $user)) {
            return $this->registered($request, $user);
        }

        return redirect($this->redirectPath())
            ->with('status', 'Por favor, verifica tu email para completar el registro.');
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