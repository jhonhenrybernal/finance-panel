# Finance Panel (Laravel + Blade)

Este proyecto es un **panel web financiero** construido con **Laravel 12 + Blade**, pensado para mostrar a un usuario autenticado **solo su información**:

- Mi cuenta (resumen del usuario)
- Mis cuentas (tabla)
- Mis transacciones (tabla)
- Detalle de una cuenta y transacciones recientes

El objetivo es servir como **demo/panel** para clientes, utilizando datos ficticios en base de datos y, adicionalmente, permitir la integración de un **ChatWeb plugin** (por CDN) con una sola línea de código.

> Nota: Este panel NO expone una API pública. Es una aplicación web con vistas.

---

## ✅ Requisitos

- PHP 8.2+
- Composer
- Node.js **20.19+** o **22.12+**
- NPM
- MySQL/MariaDB (o la BD que uses)
- Extensiones PHP comunes para Laravel (pdo, mbstring, openssl, etc.)

---

## 🚀 Instalación

Clona el repo e instala dependencias:

```bash
composer install
npm install
```

Copia el `.env`:

```bash
cp .env.example .env
php artisan key:generate
```

Configura tu base de datos en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=TU_BD
DB_USERNAME=TU_USER
DB_PASSWORD=TU_PASS
```

---

## 🧱 Base de datos (tablas existentes)

Este proyecto puede apuntar a una BD ya existente (por ejemplo, la misma BD que usa el proyecto financiero base).

Si necesitas correr migraciones:

```bash
php artisan migrate
```

---

## 🌱 Seeder (datos ficticios)

Si tienes un seeder para usuario demo y datos financieros, ejecútalo:

```bash
php artisan db:seed --class=FinanceUserSeeder
```

Credenciales típicas del usuario demo:

- Email: `demo.finance@example.com`
- Password: `Demo1234!`

> Ajusta estas credenciales si tu seeder usa otras.

---

## ▶️ Arranque en desarrollo (2 terminales)

Este proyecto usa **Vite** (Tailwind) para estilos. Por eso debes levantar **PHP + NPM**.

### Terminal 1: Vite (assets)
```bash
npm run dev
```

### Terminal 2: Laravel (servidor PHP)
```bash
php artisan serve --host=127.0.0.1 --port=9000
```

Abrir en el navegador:
- Home: `http://127.0.0.1:9000`
- Login: `http://127.0.0.1:9000/login`

---

## 🏗️ Build para producción (sin `npm run dev`)

Genera los assets compilados:

```bash
npm run build
```

Luego puedes servir con Laravel (o con tu servidor preferido en producción).

---

## 🔐 Acceso y seguridad

- Todas las rutas funcionales están protegidas por `auth`.
- El usuario autenticado solo ve **sus registros**:
  - Cuentas filtradas por `user_id`
  - Transacciones filtradas por `account_id` (solo cuentas del usuario)

---

## 🧭 Rutas principales

- `GET /my-account` → Resumen del usuario + listado rápido de cuentas
- `GET /my/accounts` → Tabla de cuentas del usuario
- `GET /my/accounts/{account}` → Detalle de cuenta + últimas transacciones
- `GET /my/transactions` → Tabla de transacciones del usuario

---

## 🎨 Estilos (Tailwind)

La UI usa Tailwind CSS (vía Vite).  
Si no se ven estilos o aparece error tipo `Vite manifest not found`, asegúrate de:

- Tener Node compatible (20.19+ o 22.12+)
- Correr `npm install`
- Correr `npm run dev` (o `npm run build`)

---

## 💬 Integración del ChatWeb Plugin (CDN)

Este proyecto contempla integrar un **plugin de chat** por CDN sin lógica adicional del backend.

Ejemplo (placeholder) para agregar en tu layout Blade (por ejemplo en `resources/views/layouts/app.blade.php` antes de `</body>`):

```html
<script src="https://TU-CDN/chatweb.js"></script>
```

> Nota: reemplaza la URL por el CDN real del plugin.  
> No se requiere programar backend; la integración es principalmente cargar el script.

---

## ✅ Recomendaciones

- Usa `127.0.0.1` en vez de `localhost` en Windows si tienes conflictos con Apache/XAMPP/Laragon.
- Si Vite falla, revisa tu versión de Node:
  ```bash
  node -v
  npm -v
  ```
- Para un demo estable, mantén el usuario `demo.finance@example.com` fijo en el seeder.

---

## 📌 Objetivo del proyecto

Este panel es un **frontend web** para consultar información financiera ficticia de un usuario autenticado y demostrar un flujo real de:

- autenticación
- consulta de cuentas/transacciones
- experiencia visual limpia con Tailwind
- posibilidad de integrar un chat por CDN (ChatWeb plugin)

---
