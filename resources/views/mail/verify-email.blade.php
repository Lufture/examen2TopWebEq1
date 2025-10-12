<!-- resources/views/mail/verify-email.blade.php -->

<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f5f5f5;">
    <div style="background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">

        <!-- Header -->
        <div style="text-align: center; margin-bottom: 30px; border-bottom: 2px solid #007bff; padding-bottom: 20px;">
            <h1 style="color: #007bff; margin: 0; font-size: 28px;">Sakila Rentals</h1>
            <p style="color: #666; margin: 10px 0 0 0; font-size: 14px;">Gestión de Alquileres</p>
        </div>

        <!-- Contenido -->
        <div style="color: #333; line-height: 1.6;">
            <h2 style="color: #333; font-size: 20px;">¡Hola {{ auth()->user()->name }}!</h2>

            <p style="margin: 15px 0;">Gracias por registrarte en <strong>Sakila Rentals</strong>.</p>

            <p style="margin: 15px 0;">Por favor, verifica tu dirección de email haciendo clic en el botón de abajo:</p>

            <!-- Botón de Verificación -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $verificationUrl }}" style="background-color: #28a745; color: white; padding: 14px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold; font-size: 16px;">
                    ✓ Verificar Email
                </a>
            </div>

            <!-- Enlace alternativo -->
            <p style="margin: 20px 0; text-align: center;">
                <span style="color: #666; font-size: 12px;">O copia y pega este enlace en tu navegador:</span><br>
                <span style="color: #007bff; font-size: 11px; word-break: break-all;">{{ $verificationUrl }}</span>
            </p>

            <!-- Información adicional -->
            <div style="background-color: #f0f8ff; padding: 15px; border-left: 4px solid #007bff; margin: 25px 0; border-radius: 4px;">
                <p style="margin: 0; color: #333; font-size: 14px;">
                    <strong>⏰ Información Importante:</strong><br>
                    Este enlace expira en 24 horas. Si no creaste esta cuenta, puedes ignorar este correo.
                </p>
            </div>

            <p style="margin: 20px 0; color: #666; font-size: 13px;">
                Saludos,<br>
                <strong>Administración Sakila</strong>
            </p>
        </div>

        <!-- Footer -->
        <div style="border-top: 1px solid #eee; margin-top: 30px; padding-top: 20px; text-align: center; color: #999; font-size: 12px;">
            <p style="margin: 5px 0;">© {{ date('Y') }} Sakila Rentals. Todos los derechos reservados.</p>
            <p style="margin: 5px 0;">Este es un correo automático, por favor no responda a este mensaje.</p>
        </div>
    </div>
</div>

<!-- ========================================= -->
<!-- resources/views/mail/reset-password.blade.php -->

<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f5f5f5;">
    <div style="background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">

        <!-- Header -->
        <div style="text-align: center; margin-bottom: 30px; border-bottom: 2px solid #ffc107; padding-bottom: 20px;">
            <h1 style="color: #ffc107; margin: 0; font-size: 28px;">Sakila Rentals</h1>
            <p style="color: #666; margin: 10px 0 0 0; font-size: 14px;">Gestión de Alquileres</p>
        </div>

        <!-- Contenido -->
        <div style="color: #333; line-height: 1.6;">
            <h2 style="color: #333; font-size: 20px;">¡Hola {{ auth()->user()->name }}!</h2>

            <p style="margin: 15px 0;">Recibimos una solicitud para restablecer tu contraseña.</p>

            <p style="margin: 15px 0;">Por favor, haz clic en el botón de abajo para restablecer tu contraseña:</p>

            <!-- Botón de Reset -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $resetUrl }}" style="background-color: #ffc107; color: #333; padding: 14px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold; font-size: 16px;">
                    🔐 Restablecer Contraseña
                </a>
            </div>

            <!-- Enlace alternativo -->
            <p style="margin: 20px 0; text-align: center;">
                <span style="color: #666; font-size: 12px;">O copia y pega este enlace en tu navegador:</span><br>
                <span style="color: #ffc107; font-size: 11px; word-break: break-all;">{{ $resetUrl }}</span>
            </p>

            <!-- Advertencia de seguridad -->
            <div style="background-color: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 25px 0; border-radius: 4px;">
                <p style="margin: 0; color: #333; font-size: 14px;">
                    <strong>⚠️ Aviso de Seguridad:</strong><br>
                    - Este enlace expira en {{ $expirationMinutes }} minutos<br>
                    - Nunca compartas este enlace con nadie<br>
                    - Si no solicitaste esto, ignora este correo
                </p>
            </div>

            <!-- Consejos -->
            <div style="background-color: #e8f5e9; padding: 15px; border-left: 4px solid #28a745; margin: 20px 0; border-radius: 4px;">
                <p style="margin: 0; color: #333; font-size: 13px;">
                    <strong>💡 Consejos para tu nueva contraseña:</strong><br>
                    ✓ Usa al menos 8 caracteres<br>
                    ✓ Incluye mayúsculas y minúsculas<br>
                    ✓ Agrega números<br>
                    ✓ Crea una contraseña única
                </p>
            </div>

            <p style="margin: 20px 0; color: #666; font-size: 13px;">
                Saludos,<br>
                <strong>Administración Sakila</strong>
            </p>
        </div>

        <!-- Footer -->
        <div style="border-top: 1px solid #eee; margin-top: 30px; padding-top: 20px; text-align: center; color: #999; font-size: 12px;">
            <p style="margin: 5px 0;">© {{ date('Y') }} Sakila Rentals. Todos los derechos reservados.</p>
            <p style="margin: 5px 0;">Este es un correo automático, por favor no responda a este mensaje.</p>
        </div>
    </div>
</div>