<?php

use Illuminate\Support\Facades\Mail;
use App\Mail\PruebaCorreo;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

it('envía un correo real y verifica asunto y contenido', function () {
    echo "=== INICIO DEL TEST ===\n";

    // Mostrar variables de entorno
    echo "[DEBUG] Leyendo variables de entorno...\n";
    dump(
        env('MAIL_USERNAME'),
        env('MAIL_FROM_ADDRESS'),
        env('MAIL_PASSWORD') ? '*****' : null,
        env('MAIL_HOST'),
        env('MAIL_PORT'),
        env('MAIL_TO_TEST')
    );

    $destinatario = env('MAIL_TO_TEST', 'tatogomez2002.mg@gmail.com');
    $mensaje = 'Mensaje de prueba desde Pest con verificación';

    echo "[DEBUG] Creando el Mailable...\n";
    $mailable = new PruebaCorreo($mensaje);

    echo "[DEBUG] Renderizando y verificando asunto...\n";
    $mailable->build();
    dump($mailable->subject);
    expect($mailable->subject)->toBe('Correo de prueba');

    echo "[DEBUG] Renderizando contenido del correo...\n";
    $renderizado = $mailable->render();
    dump($renderizado);
    expect($renderizado)->toContain($mensaje);

    echo "[DEBUG] Enviando correo real a $destinatario...\n";

    // Envío real y manejo de errores
    try {
        Mail::to($destinatario)->send($mailable);
        echo "[DEBUG] Mail::send() completado\n";
    } catch (TransportExceptionInterface $e) {
        echo "[ERROR] Problema SMTP: " . $e->getMessage() . "\n";
        $this->fail('Error SMTP: ' . $e->getMessage());
    } catch (Throwable $e) {
        echo "[ERROR] Error general: " . $e->getMessage() . "\n";
        $this->fail('Error general: ' . $e->getMessage());
    }

    echo "[DEBUG] Correo enviado (aceptado por Gmail si no hay errores)\n";

    // Confirmación final
    expect(true)->toBeTrue();

    echo "=== FIN DEL TEST ===\n";
});
