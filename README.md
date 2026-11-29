# Tensor Academy — Plataforma de Formación en Machine Learning e IA

![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP 8.6](https://img.shields.io/badge/PHP-8.6%20(%5E8.3)-777BB4?style=flat-square&logo=php&logoColor=white)
![Tailwind CSS v4](https://img.shields.io/badge/Tailwind%20CSS-v4.1-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Vite 7](https://img.shields.io/badge/Vite-7.0-646CFF?style=flat-square&logo=vite&logoColor=white)
![MySQL 8.4](https://img.shields.io/badge/MySQL-8.4-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Stripe SDK](https://img.shields.io/badge/Stripe-PHP%20%5E23.1-635BFF?style=flat-square&logo=stripe&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Multi--Stage-2496ED?style=flat-square&logo=docker&logoColor=white)
![License MIT](https://img.shields.io/badge/License-MIT-10B981?style=flat-square)

**Tensor Academy** es una plataforma web integral de formación en **Machine Learning, Deep Learning, NLP/LLMs, Computer Vision, MLOps y Ciencia de Datos**, construida con **Laravel 13**, **PHP 8.6**, **Tailwind CSS v4**, **Vite 7**, **Alpine.js** y **MySQL 8.4**.

Incluye catálogo de cursos e inscripciones, competiciones técnicas por equipos con ranking de métricas ML, autenticación híbrida (email/contraseña + OAuth2 con Google y GitHub), panel de administración con control dinámico de vistas, y una pasarela de pagos integrada con **Stripe Simulator (`stripe-mock`)** y webhooks firmados HMAC.

---

## Tabla de contenidos

- [Características principales](#características-principales)
- [Stack tecnológico](#stack-tecnológico)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Instalación y desarrollo local](#instalación-y-desarrollo-local)
- [Cuentas de demostración y datos sembrados](#cuentas-de-demostración-y-datos-sembrados)
- [Pasarela de pagos (Stripe Simulator) y tarjetas de prueba](#pasarela-de-pagos-stripe-simulator-y-tarjetas-de-prueba)
- [Variables de entorno principales](#variables-de-entorno-principales)
- [Despliegue con Docker Compose y PaaS](#despliegue-con-docker-compose-y-paas)
- [Configuración de OAuth2 (Google y GitHub)](#configuración-de-oauth2-google-y-github)
- [Mapa de rutas principales](#mapa-de-rutas-principales)
- [Tests y calidad de código](#tests-y-calidad-de-código)
- [Licencia](#licencia)

---

## Características principales

### 1. Catálogo de Cursos, Contenido Detallado y Control de Acceso por Plan
- **6 rutas formativas especializadas**:
  - *Fundamentos de Machine Learning*
  - *Deep Learning & Redes Neuronales*
  - *NLP & Modelos de Lenguaje (LLMs)*
  - *Computer Vision*
  - *MLOps & Ingeniería de IA*
  - *Ciencia de Datos & Estadística*
- **18 cursos completos** (3 por ruta: `Beginner`, `Intermediate` y `Advanced`) con **portadas fotorrealistas locales**, resumen, objetivos de aprendizaje, prerrequisitos, temario por módulos, lecciones técnicas detalladas, clase en vídeo y recursos/notebooks de laboratorio.
- **Acceso restringido por plan de pago (`App\Services\CourseAccessService`)**:
  - Los **invitados y usuarios sin plan de pago** solo visualizan **referencias públicas** (portada, resumen, stack tecnológico, objetivos, prerrequisitos e índice bloqueado de módulos).
  - Los **administradores** y **estudiantes con pago aprobado (`succeeded`)** —ya sea **Plan Pro Mensual**, **Plan Pro Anual** o compra individual de un curso— acceden al contenido técnico completo, vídeo embebido, notebooks de laboratorio y al aula dedicada (`/courses/{course}/content`). Si un pago es reembolsado, el acceso se revoca automáticamente.

### 2. Competiciones ML, Equipos, Directorio con Miniaturas y Galería Personal
- **12 equipos de investigación** agrupados por especialidad con seguimiento de modelos enviados, retos ganados, precisión media y puntuación global.
- **12 competiciones / benchmarks técnicos** con dataset asociado, métrica de evaluación (`ROC-AUC`, `RMSE`, `Top-1 Accuracy`, `Mean Reward`, `Exact Match & Faithfulness`, `Dice / F1-Score`, `mAP@50`, `P99 Latency (ms)`, `Qini Coefficient`, `CRPS`, etc.), fecha y ganador.
- **Leaderboard global (`results`)** con precisión, F1-score, latencia en milisegundos y puntuación.
- **Directorio de Estudiantes (`/players`) con miniaturas interactivas**: al hacer clic en el nombre de cualquier estudiante se despliegan sus miniaturas (retrato, avatar de cuenta e imágenes subidas desde `/dashboard`) con visor ampliable (Lightbox) y enlace a su perfil completo.
- **Panel personal (`/dashboard`) con subida de imágenes**: cualquier usuario autenticado puede subir, reemplazar o eliminar su foto de perfil y gestionar una galería personal de imágenes con vista previa instantánea y Lightbox.

### 3. Autenticación Híbrida y OAuth2
- Registro e inicio de sesión tradicional con correo y contraseña.
- Inicio de sesión y registro con **Google** y **GitHub** mediante **Laravel Socialite**.
- Vinculación y desvinculación de proveedores OAuth2 desde `/dashboard`, almacenamiento cifrado de tokens (`oauth_token`, `oauth_refresh_token`) y gestión de contraseña local (protegiendo que cuentas exclusivamente OAuth2 establezcan contraseña antes de desvincular su único proveedor).

### 4. Sistema de Roles y Panel de Administración (`/admin`)
- Separación de roles `admin` y `student` protegida por el middleware `admin` (`App\Http\Middleware\EnsureUserIsAdmin`).
- **Dashboard de KPIs (`/admin`)**: métricas de usuarios, administradores, estudiantes, cursos, rutas, equipos, competiciones, inscripciones, mensajes de contacto, ingresos aprobados y vistas habilitadas.
- **Configuración Dinámica de Vistas de Usuario (`/admin/views`)**: gestionada mediante `App\Services\UserViewConfigService` (con caché de 10 minutos) y el middleware `view.access` (`CheckUserViewAccess`). Permite activar o desactivar de forma granular la visibilidad en la barra de navegación y el acceso de invitados o usuarios autenticados para las 8 secciones configurables:
  - `courses`, `categories`, `teams`, `games`, `results`, `players`, `plans`, `contact`.
- **Gestión de Usuarios (`/admin/users`)**: creación de cuentas, cambio de rol (con protección para evitar la auto-degradación del propio administrador) y eliminación de usuarios.
- **Gestión de Contenido (`/admin/content`)**: acceso centralizado y CRUD exclusivo de administrador para cursos, rutas, equipos, estudiantes, competiciones, resultados y moderación de mensajes de contacto.

### 5. Pasarela de Pagos Stripe Simulator + Webhooks Firmados
- Integración real con el SDK oficial `stripe/stripe-php` (`App\Services\StripeGatewayService` y `App\Services\StripeWebhookService`) conectada a `stripe/stripe-mock`, con **fallback automático local** (`local-simulator-fallback`) cuando `stripe-mock` no está en ejecución en modo `simulator`, y soporte para Stripe real cambiando `STRIPE_MODE`.
- Checkout con cálculo de importes en el servidor para:
  - **Cursos individuales** (según precio del curso).
  - **Plan Pro Mensual** (`35,00 €` / `3500` céntimos).
  - **Plan Pro Anual** (`350,00 €` / `35000` céntimos).
- Validación de número de tarjeta (algoritmo de Luhn), fecha de caducidad y CVC; simulación de desafío **3D Secure 2.0**; tarjetas de prueba con resultados deterministas; generación de recibos (`/payments/{payment}/receipt`); historial de pagos y reembolsos (`/payments/{payment}/refund`) restringidos al propietario.
- Endpoint `POST /webhooks/stripe` con verificación de firma HMAC (`Stripe-Signature`) e idempotencia persistida en `stripe_webhook_events`.

### 6. Contacto y Monitorización
- Formulario de contacto (`/contactUs`) con persistencia en `contact_messages` y envío de correo mediante `ContactUsMailable`.
- Endpoint `/health` que verifica el estado de la aplicación, la versión de PHP y la conectividad real con la base de datos (`SELECT 1`).

---

## Stack tecnológico

| Capa | Tecnología | Versión / Detalle |
| :--- | :--- | :--- |
| **Backend** | PHP / Laravel Framework | `PHP ^8.3` (`8.6-fpm` en Docker) · `Laravel ^13.0` |
| **Autenticación y API** | Laravel Socialite · Laravel Sanctum | `socialite ^5.33` · `sanctum ^4.0` |
| **Pagos** | Stripe PHP SDK | `stripe/stripe-php ^23.1` |
| **Utilidades Backend** | Spatie Laravel Sluggable · Guzzle · Tinker | `sluggable ^3.8` · `guzzle ^7.9` · `tinker ^3.0` |
| **Frontend** | Blade · Tailwind CSS · Vite · Alpine.js · Axios | `tailwindcss ^4.1` · `vite ^7.0` · `alpinejs ^3.14` · `axios ^1.8` |
| **Base de datos** | MySQL (producción/Docker) · SQLite (tests) | `MySQL 8.4` · `SQLite :memory:` |
| **Infraestructura** | Docker multi-stage · Nginx · Supervisor · `stripe-mock` | Node `22-alpine` · `php:8.6-fpm` · `stripe/stripe-mock:latest` |
| **Testing y Calidad** | PHPUnit · Mockery · Laravel Pint | `phpunit ^12.5` · `mockery ^1.6` · `pint ^1.27` |

---

## Estructura del proyecto

```text
ProgrammingAcademy/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # AdminController, AdminUserController, AdminViewConfigController
│   │   │   ├── Auth/           # AuthController, OAuthController
│   │   │   └── ...             # Course, Category, Team, Game, Player, Result, Payment, StripeWebhook, UserMedia, ContactUs
│   │   └── Middleware/         # EnsureUserIsAdmin, CheckUserViewAccess, TrustProxies, VerifyCsrfToken...
│   ├── Mail/                   # ContactUsMailable
│   ├── Models/                 # User, UserImage, Course, Category, Team, Game, Player, Result, Enrollment, Payment, StripeWebhookEvent, UserViewSetting, ContactMessage
│   ├── Policies/               # CategoryPolicy, FixturePolicy, GamePolicy
│   └── Services/               # CourseAccessService, StripeGatewayService, StripeWebhookService, UserViewConfigService
├── config/                     # Configuración Laravel + services.php (Google, GitHub, Stripe)
├── database/
│   ├── factories/              # Factories para User, Category, Team, Player, Game
│   ├── migrations/             # Esquema completo (incluye OAuth2, pagos, webhooks y user_view_settings)
│   └── seeders/                # DatabaseSeeder (usuarios, rutas, 18 cursos, equipos, competiciones, resultados)
├── docker/
│   ├── nginx/                  # Plantilla default.conf.template con sustitución de PORT
│   ├── php/                    # php.ini de producción
│   ├── supervisor/             # supervisord.conf (Nginx + PHP-FPM)
│   └── entrypoint.sh           # Espera a MySQL, migraciones, seeders y cacheado en producción
├── resources/
│   ├── css/                    # Tailwind CSS v4 y estilos personalizados
│   ├── js/                     # Entrypoint Vite + Alpine.js
│   └── views/                  # Vistas Blade (públicas, auth, dashboard, checkout/pagos, admin)
├── routes/
│   ├── api.php                 # Ruta /api/user protegida con Sanctum
│   └── web.php                 # Rutas públicas, configurables, auth/OAuth2, checkout, webhooks, admin y /health
├── tests/
│   ├── Feature/                # AdminPanelAndRolesTest, CourseAccessAndDirectoryTest, UserMediaUploadTest, OAuth2AuthTest, PaymentGatewayTest, ExampleTest
│   └── Unit/                   # ExampleTest
├── .env.docker.example         # Plantilla de variables de entorno
├── Dockerfile                  # Build multi-stage (Node 22 + Composer + PHP 8.6-FPM/Nginx/Supervisor)
├── docker-compose.yml          # Servicios app, db (MySQL 8.4) y stripe-mock
└── phpunit.xml                 # Configuración de pruebas con SQLite en memoria
```

---

## Instalación y desarrollo local

### Requisitos previos
- **PHP >= 8.3** (recomendado **PHP 8.6**) con extensiones: `pdo_mysql`, `mbstring`, `openssl`, `intl`, `zip`, `gd`, `bcmath`, `exif`.
- **Composer 2.x**
- **Node.js 22+** y **npm**
- **MySQL 8.4** (o MariaDB / SQLite local)

### Pasos de instalación

1. **Clonar el repositorio y preparar `.env`**:
   > **Nota:** Este repositorio incluye la plantilla `.env.docker.example` (no existe `.env.example`). Cópiala como `.env` y ajusta las variables para entorno local (`APP_ENV=local`, `APP_DEBUG=true`, `APP_URL=http://127.0.0.1:8000` y tus credenciales locales de base de datos):
   ```bash
   cp .env.docker.example .env
   ```

2. **Instalar dependencias PHP y generar la clave de aplicación**:
   ```bash
   composer install
   php artisan key:generate
   ```

3. **Instalar dependencias frontend y compilar assets**:
   ```bash
   npm install && npm run build
   ```
   *(Para desarrollo con recarga en caliente HMR, ejecuta `npm run dev` en una terminal aparte).*

4. **Ejecutar migraciones y cargar datos iniciales**:
   ```bash
   php artisan migrate --seed
   ```

5. **Iniciar el servidor de desarrollo**:
   ```bash
   php artisan serve
   ```
   Accede a la aplicación en `http://127.0.0.1:8000`.

> **Sobre el simulador de pagos en local:** Si ejecutas la app sin Docker (`stripe-mock` apagado) y mantienes `STRIPE_MODE=simulator`, `StripeGatewayService` utiliza automáticamente su modo `local-simulator-fallback`, por lo que todo el flujo de checkout, 3D Secure 2.0, recibos, reembolsos y webhooks firmados funciona sin dependencias externas. Si deseas conectarlo a `stripe-mock` localmente, levanta `stripe/stripe-mock` en el puerto `12111` con `STRIPE_API_BASE=http://127.0.0.1:12111`.

---

## Cuentas de demostración y datos sembrados

Al ejecutar `php artisan migrate --seed`, se crean **3 cuentas de prueba** listas para evaluar cada nivel de acceso en la plataforma (contraseña `tensor2026` en todas):

| Perfil | Nombre | Email | Contraseña | Qué puedes probar |
| :--- | :--- | :--- | :--- | :--- |
| **Administrador** (`admin`) | Levi Flores | `admin@tensoracademy.ai` | `tensor2026` | Panel `/admin` (`/admin/views`, `/admin/users`, `/admin/content`), CRUD completo de cursos/especializaciones/equipos/competiciones y acceso total al contenido de todos los cursos |
| **Usuario suscrito** (`student` + Plan Pro Anual) | Mateo Rojas | `pro@tensoracademy.ai` | `tensor2026` | Contenido completo desbloqueado en todos los cursos (lecciones detalladas, vídeo, notebooks y `/courses/{course}/content`), `/dashboard` con subida de avatar/galería y `/payments` (sin acceso a `/admin`) |
| **Usuario común no suscrito** (`student` sin plan) | Lucía Fernández | `estudiante@tensoracademy.ai` | `tensor2026` | En cursos solo visualiza **referencias** (contenido completo bloqueado hasta activar un plan de pago en `/plans` o checkout con Stripe Simulator); acceso a `/dashboard` (subida de imágenes) y sin acceso a `/admin` |

Además, el seeder crea **6 rutas de especialización**, **18 cursos con portadas realistas y lecciones detalladas** (3 por ruta), **12 equipos**, **6 estudiantes con retratos** en `/players`, **12 competiciones**, **12 registros en el ranking**, **1 pago anual aprobado** para el usuario suscrito, **1 inscripción activa** y la configuración por defecto de **8 vistas de usuario**.

> **Nota para pruebas:** Desde `estudiante@tensoracademy.ai` puedes completar un pago simulado con la tarjeta de prueba `4242 4242 4242 4242` en `/plans` o en cualquier curso para comprobar cómo se desbloquea automáticamente el acceso completo al instante (y cómo se revoca al emitir un reembolso desde `/payments`).
>
> **Importante:** Cambia estas contraseñas o crea nuevos administradores antes de exponer la plataforma en producción.

---

## Pasarela de pagos (Stripe Simulator) y tarjetas de prueba

La vista de checkout (`/checkout/{payment}`) permite probar todos los escenarios habituales de pago con tarjetas de test definidas en `App\Services\StripeGatewayService::testCards()`:

| Etiqueta | Número de tarjeta | Marca | Fecha / CVC sugeridos | Resultado simulado |
| :--- | :--- | :--- | :--- | :--- |
| **Visa Aprobada** | `4242 4242 4242 4242` | Visa | `12/2029` · `424` | Pago aprobado al instante (`succeeded`) |
| **Mastercard OK** | `5555 5555 5555 4444` | Mastercard | `08/2029` · `888` | Pago aprobado al instante (`succeeded`) |
| **Visa 3D Secure 2.0** | `4000 0000 0000 3220` | Visa 3DS | `11/2029` · `322` | Requiere desafío 3DS (`requires_action`) para aprobar o cancelar |
| **Rechazada** | `4000 0000 0000 0002` | Visa | `10/2029` · `002` | Rechazo del emisor (`card_declined`) |
| **Sin fondos** | `4000 0000 0000 9995` | Visa | `09/2029` · `995` | Fondos insuficientes (`insufficient_funds`) |
| **Caducada** | `4000 0000 0000 0069` | Visa | `07/2029` · `069` | Tarjeta caducada (`expired_card`) |

### Webhooks firmados y paso a Stripe real
- El endpoint `POST /webhooks/stripe` verifica la cabecera `Stripe-Signature` mediante HMAC-SHA256 usando `STRIPE_WEBHOOK_SECRET` y garantiza idempotencia por `stripe_event_id` en la tabla `stripe_webhook_events`.
- **Eventos soportados**: `payment_intent.succeeded`, `checkout.session.completed`, `payment_intent.payment_failed` y `charge.refunded`.
- **Uso con Stripe real**: cambia `STRIPE_MODE` a un valor distinto de `simulator` (por ejemplo, `test` o `live`) y configura `STRIPE_KEY`, `STRIPE_SECRET` y `STRIPE_WEBHOOK_SECRET` con las credenciales reales de tu cuenta de Stripe.

---

## Variables de entorno principales

| Variable | Valor por defecto (`.env.docker.example`) | Descripción |
| :--- | :--- | :--- |
| `APP_ENV` / `APP_DEBUG` | `production` / `false` | Entorno de ejecución (`local` / `true` en desarrollo) |
| `APP_KEY` | *(vacío)* | Clave de cifrado generada con `php artisan key:generate` |
| `APP_URL` | `https://tu-dominio.com` | URL base pública de la aplicación |
| `APP_PORT` | `8080` | Puerto HTTP expuesto en Docker |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT` | `mysql`, `db`, `3306` | Conexión a base de datos MySQL |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_ROOT_PASSWORD` | `academy`, `tensor`, ... | Credenciales de MySQL |
| `RUN_MIGRATIONS` / `RUN_SEEDERS` / `WAIT_FOR_DB` | `true` / `true` / `true` | Automatización en el arranque del contenedor Docker |
| `SESSION_SECURE_COOKIE` | `true` | Cookies seguras por HTTPS (`false` en HTTP local) |
| `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI` | `${APP_URL}/auth/google/callback` | Credenciales OAuth2 de Google |
| `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET`, `GITHUB_REDIRECT_URI` | `${APP_URL}/auth/github/callback` | Credenciales OAuth2 de GitHub |
| `STRIPE_MODE` | `simulator` | `simulator` usa `stripe-mock` + fallback local; otro valor usa la API oficial de Stripe |
| `STRIPE_API_BASE` | `http://stripe-mock:12111` | URL base para el simulador `stripe-mock` |
| `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET` | Claves mock `pk_test_*` / `sk_test_*` / `whsec_*` | Claves de API y secreto HMAC de webhooks |
| `STRIPE_CURRENCY` | `eur` | Divisa utilizada en el checkout |

---

## Despliegue con Docker Compose y PaaS

### Docker Compose (VPS / Servidor Propio)

El archivo [`docker-compose.yml`](docker-compose.yml) levanta 3 servicios en la red `tensor-net`:
- **`app`**: contenedor construido desde [`Dockerfile`](Dockerfile) (Node 22 para assets Vite + PHP 8.6-FPM + Nginx + Supervisor), expuesto en el puerto `8080` (`APP_PORT`).
- **`db`**: `mysql:8.4` con healthcheck y volumen persistente `mysql_data` (puerto externo `3308` por defecto).
- **`stripe-mock`**: `stripe/stripe-mock:latest` en el puerto `12111` para simular llamadas reales al SDK de Stripe.

1. Copia la plantilla y genera tu `APP_KEY`:
   ```bash
   cp .env.docker.example .env
   php artisan key:generate
   ```
   *(Edita `.env` para establecer tus contraseñas de MySQL, `DOCKER_APP_URL` y credenciales OAuth2 si aplica).*

2. Construye y levanta los contenedores:
   ```bash
   docker compose up -d --build
   ```

3. Verifica el estado, el healthcheck y los logs:
   ```bash
   docker compose ps
   curl http://127.0.0.1:8080/health
   docker compose logs -f app
   ```

### PaaS (Contenedor Único: Render, Railway, Fly.io, Cloud Run, Coolify)

El [`Dockerfile`](Dockerfile) multi-stage soporta cualquier plataforma que inyecte la variable `PORT` (por defecto `8080`) junto a una base de datos MySQL externa:

1. Configura en tu plataforma las variables de entorno: `APP_ENV=production`, `APP_KEY`, `APP_URL`, `DB_*`, `RUN_MIGRATIONS=true`, `RUN_SEEDERS=true`, `SESSION_SECURE_COOKIE=true`.
2. Configura el healthcheck HTTP en `/health` (devuelve HTTP `200` con JSON cuando la aplicación y MySQL responden, o `503` si falla la base de datos).

---

## Configuración de OAuth2 (Google y GitHub)

Actualiza las **Redirect URIs** autorizadas en Google Cloud Console y GitHub Developer Settings para que coincidan con tu dominio (`APP_URL`):

- `https://tu-dominio.com/auth/google/callback`
- `https://tu-dominio.com/auth/github/callback`

Para desarrollo local con `php artisan serve`, utiliza `http://127.0.0.1:8000/auth/google/callback` y `http://127.0.0.1:8000/auth/github/callback`. Si no se configuran `CLIENT_ID` / `CLIENT_SECRET`, la aplicación gestiona el intento de forma segura redirigiendo al login con un mensaje informativo.

---

## Mapa de rutas principales

| Área | Rutas principales | Acceso |
| :--- | :--- | :--- |
| **Páginas públicas** | `/`, `/about`, `/sites` | Público |
| **Vistas configurables** | `/courses`, `/all`, `/categories`, `/teams`, `/games`, `/results`, `/players`, `/plans`, `/contactUs` | Controlado por `view.access` desde `/admin/views` |
| **Contenido completo de cursos** | `/courses/{course}/content` | Exclusivo rol `admin` o estudiantes con pago `succeeded` |
| **Autenticación, perfil y galería** | `/login`, `/register`, `/logout`, `/auth/{provider}/redirect`, `/auth/{provider}/callback`, `/dashboard`, `/dashboard/avatar`, `/dashboard/images` | Invitados / Autenticados |
| **Pagos y webhooks** | `/checkout/course/{course}`, `/checkout/plan/{plan}`, `/checkout/{payment}`, `/payments`, `/payments/{payment}/receipt`, `/payments/{payment}/refund`, `POST /webhooks/stripe` | Checkout y recibos / Auth en historial y reembolsos / Firma HMAC en webhook |
| **Panel de administración** | `/admin`, `/admin/content`, `/admin/views`, `/admin/users` y rutas CRUD de `courses`, `categories`, `teams`, `players`, `games`, `results` | Exclusivo rol `admin` |
| **API & Monitorización** | `/api/user` (`auth:sanctum`), `/health` | Token Sanctum / Público |

---

## Tests y calidad de código

La suite de pruebas utiliza **SQLite en memoria** (`:memory:`) configurado en [`phpunit.xml`](phpunit.xml), por lo que puede ejecutarse sin modificar tu base de datos local:

```bash
php artisan test
```

Suites incluidas:
- `tests/Feature/AdminPanelAndRolesTest.php` — Control de acceso por roles (`admin` vs `student`), protección de rutas CRUD, gestión de usuarios y configuración dinámica de vistas.
- `tests/Feature/CourseAccessAndDirectoryTest.php` — Acceso restringido a cursos por plan de pago (referencias vs contenido completo, revocación tras reembolso) y miniaturas en el directorio de estudiantes.
- `tests/Feature/UserMediaUploadTest.php` — Subida/reemplazo/eliminación de foto de perfil y galería personal de imágenes desde `/dashboard`.
- `tests/Feature/OAuth2AuthTest.php` — Registro/login tradicional, callbacks OAuth2 (Google y GitHub), vinculación/desvinculación de cuentas y manejo de proveedores no configurados.
- `tests/Feature/PaymentGatewayTest.php` — Cálculo de precios en servidor, tarjetas aprobadas/rechazadas, desafío 3D Secure 2.0, webhooks firmados HMAC con idempotencia, recibos y reembolsos por propietario.
- `tests/Feature/ExampleTest.php` & `tests/Unit/ExampleTest.php` — Renderizado de vistas/rutas, validación del seeder, inscripciones, mensajes de contacto y `/health`.

*(Estado verificado en la última ejecución: **37 tests pasados, 608 aserciones**).*

Para formatear y verificar el estilo de código PHP con **Laravel Pint**:

```bash
./vendor/bin/pint
```

---

## Licencia

Este proyecto está distribuido bajo la licencia **MIT**, según lo definido en [`composer.json`](composer.json).
