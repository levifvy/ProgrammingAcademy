<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Nuevo mensaje — Tensor Academy') }}</title>
</head>
<body style="font-family: sans-serif; color: #0f172a; line-height: 1.6;">
    <h2>{{ __('Nuevo mensaje desde Tensor Academy') }}</h2>
    <p><strong>{{ __('Nombre:') }}</strong> {{ $contacto['name'] ?? '' }}</p>
    <p><strong>{{ __('Email:') }}</strong> {{ $contacto['email'] ?? '' }}</p>
    <p><strong>{{ __('Asunto:') }}</strong> {{ $contacto['subject'] ?? '' }}</p>
    <p><strong>{{ __('Mensaje:') }}</strong></p>
    <p>{{ $contacto['message'] ?? '' }}</p>
</body>
</html>
