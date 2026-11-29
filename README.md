# Tensor Academy — Machine Learning & AI Education Platform

Plataforma web de formación en Machine Learning, Deep Learning, NLP/LLMs, Computer Vision y MLOps construida con **Laravel 13**, **PHP 8.6**, **Tailwind CSS v4**, **Vite 7**, **Alpine.js**, **MySQL 8.4** y autenticación **OAuth2 (Google y GitHub)** mediante Laravel Socialite.

## Desarrollo Local

```bash
composer install
npm install && npm run build
php artisan migrate --seed
php artisan serve
```

## Despliegue con Docker Compose (VPS / Servidor Propio)

1. Copia la plantilla de variables de entorno de producción y configura tus secretos (`APP_KEY`, contraseñas de MySQL y credenciales OAuth2):
   ```bash
   cp .env.docker.example .env
   php artisan key:generate
   ```
2. Construye y levanta los contenedores (`app` con PHP 8.6-FPM + Nginx + Supervisor y `db` con MySQL 8.4):
   ```bash
   docker compose up -d --build
   ```
3. Verifica el estado del servicio y logs:
   ```bash
   docker compose ps
   curl http://127.0.0.1:8080/health
   docker compose logs -f app
   ```

## Despliegue en PaaS (Contenedor Único: Render, Railway, Fly.io, Cloud Run, Coolify)

El `Dockerfile` multi-stage soporta cualquier plataforma que inyecte la variable `PORT` (por defecto `8080`) y una base de datos MySQL externa:

1. Configura las variables de entorno en tu plataforma (`APP_ENV=production`, `APP_KEY`, `APP_URL`, `DB_*`, `RUN_MIGRATIONS=true`, `RUN_SEEDERS=true`, `SESSION_SECURE_COOKIE=true`).
2. Healthcheck configurado en `/health` (`200 OK` cuando la app y MySQL responden).

## OAuth2 en Producción (Google & GitHub)

Actualiza las Redirect URIs autorizadas en Google Cloud Console y GitHub Developer Settings para que coincidan con tu dominio de producción (`APP_URL`):

- `https://tu-dominio.com/auth/google/callback`
- `https://tu-dominio.com/auth/github/callback`
