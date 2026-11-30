# Tensor Academy

Plataforma web de formación en **Machine Learning e Inteligencia Artificial**, con catálogo de cursos, competiciones técnicas por equipos, directorio de estudiantes, panel de administración y pasarela de pagos simulada con Stripe.

[![Demo en Render](https://img.shields.io/badge/Demo%20en%20vivo-Render-46E3B7?style=flat-square&logo=render&logoColor=111827)](https://programmingacademy.onrender.com/)
![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP 8.6](https://img.shields.io/badge/PHP-8.6%20(%5E8.3)-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS v4](https://img.shields.io/badge/Tailwind%20CSS-v4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Multi--Stage-2496ED?style=flat-square&logo=docker&logoColor=white)
![License MIT](https://img.shields.io/badge/License-MIT-10B981?style=flat-square)

> [!TIP]
> **Aplicación desplegada en vivo:** [https://programmingacademy.onrender.com/](https://programmingacademy.onrender.com/)
>
> Al estar alojada en el plan gratuito de Render, si la web lleva unos minutos sin actividad puede tardar **30–60 segundos** en despertar en la primera visita.

---

## Qué incluye

- **Catálogo de cursos y aulas:** 6 rutas de especialización (*Machine Learning*, *Deep Learning*, *NLP & LLMs*, *Computer Vision*, *MLOps* y *Ciencia de Datos*) con **18 cursos** (`Beginner`, `Intermediate` y `Advanced`). Quienes visitan sin plan ven la vista previa; estudiantes con suscripción o compra y administradores acceden a las lecciones completas, vídeo y notebooks.
- **Competiciones y comunidad:** 12 benchmarks técnicos, 12 equipos, ranking global de métricas, directorio de estudiantes con miniaturas y panel personal (`/dashboard`) con subida de avatar y galería de imágenes.
- **Multiidioma y tema visual:** interfaz disponible en **5 idiomas** (`ES`, `EN`, `FR`, `CA`, `DE`) y selector de modo claro/oscuro.
- **Autenticación híbrida:** registro e inicio de sesión con correo y contraseña, además de acceso y vinculación con **Google** y **GitHub** (OAuth2).
- **Panel de administración (`/admin`):** dashboard con métricas clave, gestión de usuarios y roles, CRUD de contenidos y control dinámico de qué secciones son visibles para invitados o usuarios registrados.
- **Pasarela de pagos simulada (Stripe):** checkout para cursos individuales o Plan Pro (mensual `35 €` / anual `350 €`), validación de tarjetas, desafío **3D Secure 2.0**, recibos, reembolsos y webhooks firmados HMAC sin cargos reales.

---

## Probar la demo ahora

La instancia desplegada incluye **3 cuentas de prueba** listas para usar (contraseña `tensor2026` en todas):

| Perfil | Email | Contraseña | Qué puedes probar |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@tensoracademy.ai` | `tensor2026` | Panel `/admin`, gestión de vistas/usuarios, CRUD completo y acceso total a cursos |
| **Estudiante Pro** | `pro@tensoracademy.ai` | `tensor2026` | Plan Pro anual activo, contenido completo de todos los cursos, perfil y pagos |
| **Estudiante sin plan** | `estudiante@tensoracademy.ai` | `tensor2026` | Vista previa de cursos; ideal para probar el checkout y ver el desbloqueo inmediato |

En `/plans` o en cualquier curso puedes simular un pago al instante con la tarjeta de prueba **`4242 4242 4242 4242`** (cualquier fecha futura y CVC `424`).

<details>
<summary>Ver todas las tarjetas de prueba (3DS, rechazada, sin fondos…)</summary>

| Escenario | Número de tarjeta | Fecha / CVC sugeridos | Resultado simulado |
| :--- | :--- | :--- | :--- |
| **Visa Aprobada** | `4242 4242 4242 4242` | `12/2029` · `424` | Pago aprobado al instante (`succeeded`) |
| **Mastercard OK** | `5555 5555 5555 4444` | `08/2029` · `888` | Pago aprobado al instante (`succeeded`) |
| **Visa 3D Secure 2.0** | `4000 0000 0000 3220` | `11/2029` · `322` | Desafío 3DS (`requires_action`) para aprobar o cancelar |
| **Rechazada** | `4000 0000 0000 0002` | `10/2029` · `002` | Rechazo del emisor (`card_declined`) |
| **Sin fondos** | `4000 0000 0000 9995` | `09/2029` · `995` | Fondos insuficientes (`insufficient_funds`) |
| **Caducada** | `4000 0000 0000 0069` | `07/2029` · `069` | Tarjeta caducada (`expired_card`) |

Los planes son pagos únicos, sin renovación automática: el mensual da acceso durante un mes y el anual durante un año.

Para conectar Stripe real en lugar del simulador:

1. Cambia `STRIPE_MODE` a `test` o `live` y añade `STRIPE_KEY` y `STRIPE_SECRET` del mismo modo. El pago se hace en la página de Stripe, así que los datos de la tarjeta nunca pasan por la aplicación.
2. Crea en Stripe un webhook a `https://tu-dominio/webhooks/stripe` con estos eventos: `checkout.session.completed`, `checkout.session.async_payment_succeeded`, `checkout.session.async_payment_failed`, `payment_intent.succeeded`, `payment_intent.payment_failed` y `charge.refunded`.
3. Copia su clave `whsec_...` en `STRIPE_WEBHOOK_SECRET`. Es obligatoria: el acceso solo se activa con el webhook.

Prueba primero con `STRIPE_MODE=test`. Las compras simuladas no dan acceso en los modos `test` y `live`.

</details>

---

## Stack tecnológico

| Capa | Tecnologías |
| :--- | :--- |
| **Backend** | Laravel 13 · PHP 8.6 (`^8.3`) · Sanctum · Socialite |
| **Frontend** | Blade · Tailwind CSS v4 · Vite 7 · Alpine.js |
| **Base de datos** | PostgreSQL (Neon en producción) · MySQL 8.4 (Docker local) · SQLite (`:memory:` en tests) |
| **Pagos** | Stripe PHP SDK (`^23.1`) con simulador integrado / `stripe-mock` |
| **Despliegue** | Docker multi-stage (Nginx + PHP-FPM + Supervisor) en Render |
| **Calidad** | PHPUnit 12 · Mockery · Laravel Pint |

---

## Ejecución en local

### Opción A — Con Docker (recomendada)

Incluye la aplicación, MySQL 8.4 y `stripe-mock` preconfigurados en [`docker-compose.yml`](docker-compose.yml):

1. Copia la plantilla de entorno y genera la clave de la aplicación:
   ```bash
   cp .env.docker.example .env
   echo "base64:$(openssl rand -base64 32)"
   ```
   Copia el valor que aparece en `APP_KEY=` dentro de `.env`.
2. Levanta los contenedores:
   ```bash
   docker compose up -d --build
   ```
3. Abre `http://127.0.0.1:8080` en tu navegador (puedes comprobar el estado en `http://127.0.0.1:8080/health`).

### Opción B — Sin Docker (PHP + Node.js)

Requiere **PHP >= 8.3**, **Composer 2**, **Node.js 22+** y una base de datos (**MySQL**, **PostgreSQL** o **SQLite**).

```bash
cp .env.docker.example .env
# Ajusta en .env: APP_ENV=local, APP_DEBUG=true, APP_URL=http://127.0.0.1:8000,
# SESSION_SECURE_COOKIE=false y tu BD

composer install && php artisan key:generate
npm install && npm run build
php artisan migrate --seed
php artisan serve
```

La app quedará disponible en `http://127.0.0.1:8000`. En local el simulador de pagos funciona sin necesidad de `stripe-mock` gracias a su respaldo integrado.

---

## Despliegue y configuración avanzada

La guía paso a paso para desplegar en Render con Docker y base de datos en la nube está en [`DEPLOY_RENDER.md`](DEPLOY_RENDER.md), junto con la definición del servicio en [`render.yaml`](render.yaml).

<details>
<summary>Estructura del proyecto y configuración de OAuth2</summary>

```text
ProgrammingAcademy/
├── app/
│   ├── Http/Controllers/   # Controladores públicos, Auth/OAuth2, Admin y Pagos
│   ├── Http/Middleware/    # Roles admin, acceso dinámico a vistas, proxies
│   ├── Models/             # Modelos Eloquent (cursos, usuarios, pagos, equipos…)
│   └── Services/           # Acceso a cursos, StripeGateway, webhooks y vistas
├── database/               # Migraciones, factories y seeders con datos demo
├── docker/                 # Configuración de Nginx, PHP-FPM, Supervisor y entrypoint
├── lang/                   # Traducciones (es, en, fr, ca, de)
├── resources/views/        # Vistas Blade (catálogo, dashboard, checkout, admin)
├── routes/                 # Rutas web (/health, webhooks, auth, admin) y API
├── tests/                  # Suite de pruebas Feature y Unit
├── Dockerfile              # Build multi-stage (Node 22 + PHP 8.6-FPM + Nginx)
├── docker-compose.yml      # Entorno local (app + MySQL 8.4 + stripe-mock)
└── render.yaml             # Blueprint de despliegue en Render
```

**OAuth2 (Google y GitHub):** configura en tu proveedor las URLs de callback coincidiendo con tu `APP_URL`:
- `https://programmingacademy.onrender.com/auth/google/callback` (o `http://127.0.0.1:8000/auth/google/callback` en local)
- `https://programmingacademy.onrender.com/auth/github/callback` (o `http://127.0.0.1:8000/auth/github/callback` en local)

</details>

---

## Tests y formato de código

Los tests corren sobre SQLite en memoria (`:memory:`), sin modificar tu base de datos local:

```bash
php artisan test
```

Para comprobar o aplicar el estilo de código PHP con **Laravel Pint**:

```bash
./vendor/bin/pint
```

---

## Licencia

Distribuido bajo licencia **MIT** ([`composer.json`](composer.json)).
