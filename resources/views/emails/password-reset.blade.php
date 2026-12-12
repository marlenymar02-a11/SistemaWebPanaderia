
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña | Panadería Marisol</title>
</head>

<body style="margin:0; padding:35px 15px; background-color:#f3eee7; font-family:Arial, Helvetica, sans-serif; color:#493326;">

    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:16px; overflow:hidden; box-shadow:0 8px 28px rgba(65,43,27,0.12);">

        <!-- Encabezado -->
        <div style="background:linear-gradient(135deg,#3e281e,#80502f); padding:38px 25px; text-align:center; border-bottom:5px solid #e5ae51;">

            <div style="display:inline-block; padding:11px 22px; border:1px solid #e7c17d; border-radius:30px; color:#ffe0a0; font-size:13px; letter-spacing:2px; font-weight:bold;">
                PANADERÍA MARISOL
            </div>

            <h1 style="color:#ffffff; font-size:28px; margin:22px 0 8px;">
                ¡Hola, {{ $usuario->name }}!
            </h1>

            <p style="color:#f5dcb8; font-size:15px; margin:0;">
                Estamos aquí para ayudarte.
            </p>
        </div>

        <!-- Contenido -->
        <div style="padding:38px 32px;">

            <div style="text-align:center; margin-bottom:25px;">
                <div style="display:inline-block; background:#fff3d9; color:#a66b20; padding:15px; border-radius:50%; font-size:28px;">
                    🔐
                </div>

                <h2 style="font-size:25px; color:#593a29; margin:20px 0 10px;">
                    Recupera tu contraseña
                </h2>

                <p style="font-size:15px; line-height:1.8; color:#75665a; margin:0;">
                    Recibimos una solicitud para restablecer la contraseña
                    de tu cuenta. No te preocupes, puedes crear una nueva
                    de manera rápida y segura.
                </p>
            </div>

            <!-- Botón -->
            <div style="text-align:center; margin:32px 0;">
                <a href="{{ $url }}"
                   style="display:inline-block; background:#d99a35; color:#ffffff; text-decoration:none; padding:17px 34px; border-radius:9px; font-size:16px; font-weight:bold; box-shadow:0 5px 12px rgba(217,154,53,0.28);">
                    RESTABLECER CONTRASEÑA
                </a>
            </div>

            <!-- Aviso -->
            <div style="background:#fff8eb; border-left:4px solid #d99a35; padding:17px 20px; border-radius:7px; margin-top:30px;">
                <p style="font-size:14px; line-height:1.7; color:#735536; margin:0;">
                    <strong>Importante:</strong> este enlace tiene un tiempo
                    limitado de validez. Si no solicitaste recuperar tu
                    contraseña, puedes ignorar este mensaje.
                </p>
            </div>

            <!-- Enlace alternativo -->
            <div style="margin-top:30px;">
                <p style="font-size:13px; color:#8a7d72; line-height:1.6;">
                    ¿No funciona el botón? Copia y pega este enlace en tu navegador:
                </p>

                <a href="{{ $url }}"
                   style="font-size:12px; color:#a66b20; word-break:break-all;">
                    {{ $url }}
                </a>
            </div>

        </div>

        <!-- Pie -->
        <div style="background:#493326; padding:25px 20px; text-align:center; border-top:4px solid #e5ae51;">
            <h3 style="color:#f4d69a; font-size:18px; margin:0 0 8px;">
                Panadería Marisol
            </h3>

            <p style="color:#e5d5c5; font-size:12px; margin:0; line-height:1.7;">
                Gracias por confiar en nosotros.<br>
                © {{ date('Y') }} Panadería. Todos los derechos reservados.
            </p>
        </div>

    </div>

</body>
</html>
