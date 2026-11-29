# Despliegue gratuito en Render

Guía para publicar **Tensor Academy** (Laravel 13 + PHP 8.6 + Vite/Tailwind v4) gratis en [Render](https://render.com) usando el `Dockerfile` del proyecto y el Blueprint `render.yaml`.

| Pieza | Servicio gratuito |
|---|---|
| App (Nginx + PHP-FPM) | Render — Web Service **Free** (Docker) |
| Base de datos MySQL | **TiDB Cloud Serverless** (recomendado, sin tarjeta) o **Aiven Free MySQL** |
| Pagos | Simulador Stripe integrado (no necesita `stripe-mock`) |
| HTTPS | Incluido por Render (`https://<servicio>.onrender.com`) |

---

## 0. Requisitos previos

1. Sube los cambios a GitHub (Render despliega desde el repositorio):
   ```bash
   git add .
   git commit -m "Preparar despliegue en Render"
   git push origin main
   ```
   > Asegúrate de que `public/build` está actualizado o no importa: el `Dockerfile` recompila los assets con Vite durante el build.
2. Cuenta gratuita en [render.com](https://render.com) conectada con GitHub.

---

## 1. Crear la base de datos MySQL gratuita

### Opción A — TiDB Cloud Serverless (recomendada)
1. Regístrate en [tidbcloud.com](https://tidbcloud.com) y crea un cluster **Serverless** (elige región en Europa, p. ej. Frankfurt, si Render también está en Frankfurt).
2. Pulsa **Connect** → selecciona *General* y anota:
   - **Host** (p. ej. `gateway01.eu-central-1.prod.aws.tidbcloud.com`)
   - **Port**: `4000`
   - **User** (p. ej. `xxxxxxxx.root`)
   - **Password** (genera una)
3. Crea la base de datos desde la consola SQL de TiDB:
   ```sql
   CREATE DATABASE academy;
   ```

### Opción B — Aiven Free MySQL
1. Crea un servicio **MySQL – Free plan** en [aiven.io](https://aiven.io).
2. Anota host, puerto, usuario (`avnadmin`), contraseña y base de datos (`defaultdb`).
3. Cambia `DB_PORT` en Render por el puerto que te indique Aiven.

> Ambas exigen TLS: ya está configurado con `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt` (el contenedor incluye `ca-certificates`).

### Opción C — Demo rápida sin BD externa (SQLite)
Pon `DB_CONNECTION=sqlite` y deja vacíos los `DB_*` (borra `DB_PORT`). Los datos se **pierden** en cada redeploy o reinicio (disco efímero), pero el seeder los vuelve a crear al arrancar.

> También funciona con PostgreSQL (Neon, Supabase): `DB_CONNECTION=pgsql` y puerto `5432`. La imagen ya incluye `pdo_pgsql`.

---

## 2. Generar la `APP_KEY`

En tu máquina, dentro del proyecto:
```bash
php artisan key:generate --show
```
Copia el valor completo (`base64:...`).

---

## 3. Desplegar en Render

### Opción recomendada — Blueprint
1. En Render: **New +** → **Blueprint**.
2. Selecciona el repositorio `levifvy/ProgrammingAcademy`. Render detectará `render.yaml`.
3. Rellena las variables marcadas como secretas:

   | Variable | Valor |
   |---|---|
   | `APP_KEY` | `base64:...` (paso 2) |
   | `APP_URL` | `https://tensor-academy.onrender.com` (o el nombre que te asigne Render) |
   | `DB_HOST` | Host de TiDB / Aiven |
   | `DB_DATABASE` | `academy` (TiDB) o `defaultdb` (Aiven) |
   | `DB_USERNAME` | Usuario de la BD |
   | `DB_PASSWORD` | Contraseña de la BD |

4. Pulsa **Apply**. El primer build tarda ~5-10 minutos (compila Vite, Composer y extensiones PHP).

### Alternativa — Web Service manual
**New +** → **Web Service** → repositorio → *Language*: **Docker**, *Instance type*: **Free**, *Health Check Path*: `/health`, y copia las variables de `render.yaml` en **Environment**.

> Si `APP_URL` no coincide con la URL real asignada, edítala en **Environment** y Render redesplegará automáticamente.

---

## 4. Verificar el despliegue

1. Abre `https://<tu-servicio>.onrender.com/health` → debe responder:
   ```json
   {"status":"ok","app":"Tensor Academy","php":"8.6.x","database":"connected"}
   ```
2. Entra con los usuarios demo (contraseña `tensor2026`):
   - Admin: `admin@tensoracademy.ai`
   - Estudiante: `estudiante@tensoracademy.ai`
   - Estudiante Pro: `pro@tensoracademy.ai`
3. Prueba el selector de idioma (ES/EN/FR/CA/DE) y el botón claro/oscuro.

> **Seguridad:** los usuarios demo se crean con la contraseña pública `tensor2026`. Si no quieres una demo abierta, cambia la contraseña del admin desde su panel tras el primer despliegue. Los datos demo solo se cargan si la base de datos está vacía, así que los reinicios no deshacen tus cambios.

---

## 5. Notas del plan gratuito

- **Suspensión por inactividad:** el servicio se duerme tras ~15 min sin tráfico; la primera visita tarda ~30-60 s en despertar.
- **Disco efímero:** avatares e imágenes de galería subidos (`storage/app/public`) se pierden en cada redeploy/reinicio. Para persistirlos, usa un almacenamiento S3 compatible (p. ej. Cloudflare R2, 10 GB gratis) con el disco `s3` de Laravel.
- **Sesiones:** se usan sesiones en cookie cifrada (`SESSION_DRIVER=cookie`) para que los usuarios no pierdan la sesión cuando el contenedor se reinicia.
- **Pagos:** `STRIPE_MODE=simulator` usa el simulador local integrado; no hay cargos reales.
- **OAuth (opcional):** para login con Google/GitHub, añade `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` y configura en cada proveedor las URLs de callback:
  - `https://<tu-servicio>.onrender.com/auth/google/callback`
  - `https://<tu-servicio>.onrender.com/auth/github/callback`
- **Logs:** pestaña **Logs** del servicio en Render (la app escribe en `stderr`).

---

## Solución de problemas

| Síntoma | Causa probable / solución |
|---|---|
| `Timed out waiting for database` | Host/puerto incorrectos o la BD aún no está lista. Revisa `DB_HOST` y `DB_PORT`. |
| `SSL connection is required` / error TLS | Comprueba que `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt` está definida. |
| `No application encryption key has been specified` | Falta `APP_KEY` o no incluye el prefijo `base64:`. |
| CSS/JS sin cargar o *mixed content* | `APP_URL` debe empezar por `https://` y coincidir con la URL de Render. |
| Error 419 al enviar formularios | `APP_URL` no coincide con el dominio real; corrígela y redespliega. |
