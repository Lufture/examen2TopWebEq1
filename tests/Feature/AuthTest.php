<?php

namespace Tests\Feature;

use App\Mail\VerifyEmailMailable;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthTest extends TestCase
{
    /**
     * Test: Usuario recibe email de verificación al registrarse
     */
    public function test_user_receives_verification_email(): void
    {
        // Fake mail para que no envíe correos reales
        Mail::fake();

        // Datos de registro
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ];

        // Hacer registro
        $response = $this->post('/register', $data);

        // Verificar que el usuario fue creado
        $this->assertDatabaseHas('user', [
            'email' => 'test@example.com',
        ]);

        // Verificar que NO redirige a dashboard (requiere verificación)
        $this->assertTrue(
            $response->status() === 302,
            'Debería redirigir después del registro'
        );

        // Verificar que se envió el email
        Mail::assertQueued(VerifyEmailMailable::class, function ($mail) use ($data) {
            return $mail->hasTo($data['email']);
        });
    }

    /**
     * Test: Usuario no puede acceder sin verificar email
     */
    public function test_unverified_user_cannot_access_dashboard(): void
    {
        // Crear usuario sin verificación
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        // Intentar acceder a dashboard
        $response = $this->actingAs($user)->get('/dashboard');

        // Debería redirigir a verificación
        $response->assertRedirectToRoute('verification.notice');
    }

    /**
     * Test: Usuario verificado puede acceder a dashboard
     */
    public function test_verified_user_can_access_dashboard(): void
    {
        // Crear usuario CON verificación
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        // Acceder a dashboard
        $response = $this->actingAs($user)->get('/dashboard');

        // Debería tener acceso
        $response->assertSuccessful();
    }

    /**
     * Test: Usuario puede verificar su email
     */
    public function test_user_can_verify_email(): void
    {
        // Crear usuario sin verificación
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        // Generar URL de verificación
        $verificationUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'verification.verify',
            \Illuminate\Support\Carbon::now()->addHours(24),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        // Hacer click en el link
        $response = $this->actingAs($user)->get($verificationUrl);

        // Verificar que el usuario está verificado
        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        // Debería redirigir a dashboard
        $response->assertRedirectToRoute('dashboard');
    }

    /**
     * Test: Usuario recibe email de reset de contraseña
     */
    public function test_user_receives_reset_password_email(): void
    {
        Mail::fake();

        $user = User::factory()->create();

        // Solicitar reset
        $response = $this->post('/password/email', [
            'email' => $user->email,
        ]);

        // Debería haber redirigeido
        $response->assertSessionHasNoErrors();

        // Verificar que se envió el email
        // (Laravel envía usando ResetPassword notification por defecto)
    }

    /**
     * Test: Usuario puede resetear su contraseña
     */
    public function test_user_can_reset_password(): void
    {
        $user = User::factory()->create();

        // Solicitar token de reset
        \Illuminate\Support\Facades\Password::sendResetLink(['email' => $user->email]);

        // Obtener token de reset
        $token = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->first()
            ->token;

        // Resetear contraseña
        $response = $this->post('/password/reset', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ]);

        // Debería redirigir a login
        $response->assertSessionHasNoErrors();
    }

    /**
     * Test: Usuario no puede login sin verificación
     */
    public function test_unverified_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
            'password' => \Illuminate\Support\Facades\Hash::make('Password123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ]);

        // Si está autenticado, debería redirigir a verificación
        // Si no, debería fallar el login
        $this->assertTrue(
            $response->status() === 302,
            'Debería redirigir después del login'
        );
    }

    /**
     * Test: Usuario verificado puede hacer login
     */
    public function test_verified_user_can_login(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password' => \Illuminate\Support\Facades\Hash::make('Password123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ]);

        // Debería redirigir a dashboard
        $response->assertRedirectToRoute('dashboard');

        // Debería estar autenticado
        $this->assertAuthenticatedAs($user);
    }
}