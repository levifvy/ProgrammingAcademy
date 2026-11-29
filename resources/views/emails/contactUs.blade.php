<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo mensaje — Tensor Academy</title>
</head>
<body style="font-family: sans-serif; color: #0f172a; line-height: 1.6;">
    <h2>Nuevo mensaje desde Tensor Academy</h2>
    <p><strong>Nombre:</strong> {{ $contacto['name'] ?? '' }}</p>
    <p><strong>Email:</strong> {{ $contacto['email'] ?? '' }}</p>
    <p><strong>Asunto:</strong> {{ $contacto['subject'] ?? '' }}</p>
    <p><strong>Mensaje:</strong></p>
    <p>{{ $contacto['message'] ?? '' }}</p>
</body>
</html>
