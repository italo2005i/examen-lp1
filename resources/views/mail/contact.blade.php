<!doctype html>
<html lang="es">
<body>
    <p>Llegó un mensaje desde Contáctenos.</p>
    <p><strong>Correo:</strong> {{ $email }}</p>
    <p><strong>Motivo:</strong> {{ $asunto }}</p>
    <p style="white-space: pre-wrap;">{{ $mensaje }}</p>
</body>
</html>
