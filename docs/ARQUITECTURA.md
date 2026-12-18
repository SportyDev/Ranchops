# Documentación Técnica y de Arquitectura — RanchOps

> **Propósito:** Guía técnica para desarrolladores encargada de documentar la instalación, arquitectura, modelo de datos, seguridad, frontend y despliegue a producción de **RanchOps**.

---

## 1. Introducción y Arquitectura General

**RanchOps** es un sistema web de gestión ganadera integral diseñado bajo una arquitectura monolítica modular en **Laravel 13** con **PostgreSQL 15**.

### 1.1 Principios de Diseño
* **Dominio en español:** Tablas, columnas, rutas, controladores, Form Requests, vistas y mensajes de validación están en español. *Excepción:* la tabla `users` y sus columnas base (`name`, `email`, `password`, `role`) conservan el estándar de Laravel Breeze.
* **Controladores delgados (Thin Controllers):** La validación y autorización por rol viven en `app/Http/Requests/<Modulo>/`, mientras que las agregaciones y reportes complejos se delegan a `app/Services/` (`DashboardService`, `ReporteService`).
* **Acceso privado:** El registro público está desactivado. Solo el rol `admin` gestiona cuentas desde `/configuracion`.
* **Integridad contable:** El módulo de Finanzas (`transacciones`) es de solo inserción y lectura; no permite eliminar registros para preservar la trazabilidad del libro mayor.

### 1.2 Stack Tecnológico

| Capa | Tecnología / Paquete | Versión (`composer.json` / `package.json`) | Rol en el sistema |
| :--- | :--- | :--- | :--- |
| **Lenguaje** | PHP | `^8.3` (Sail runtime `8.5`) | Ejecución del backend |
| **Framework** | Laravel Framework | `^13.17` | Núcleo MVC, enrutamiento, ORM y seguridad |
| **Base de Datos** | PostgreSQL | `15-alpine` (Docker) | Persistencia relacional y búsquedas `ilike` |
| **Frontend** | Blade + Alpine.js | Alpine `^3.4.2` | Plantillas SSR e interactividad ligera (modales, estado) |
| **Estilos y Build** | Tailwind CSS + Vite | Vite `^8.0.0`, Tailwind `^3.1.0` / `@tailwindcss/vite ^4.0.0` | Diseño responsivo, Modo Claro/Oscuro y empaquetado |
| **Gráficas** | Chart.js | `4.x` (CDN) | Visualización de KPIs y series en el Dashboard |
| **Exportación** | `barryvdh/laravel-dompdf` | `^3.1` | Generación de reportes en PDF (CSV vía streams nativos) |
| **Autenticación** | `laravel/breeze` | `^2.4` (dev) | Base de autenticación y sesiones |
| **Entorno Local** | `laravel/sail` | `^1.68` (dev) | Orquestación de contenedores Docker |

> **Nota para desarrolladores:** `composer.json` incluye `filament/filament` (`^3.2`) y `spatie/laravel-permission` (`^8.3`), pero la interfaz operativa actual y el control de acceso por roles (RBAC) funcionan de forma nativa con **Blade/Alpine.js** y el middleware propio `VerificarRol` sobre la columna `users.role`.

### 1.3 Diagrama de Arquitectura (Mermaid)

```mermaid
flowchart LR
    Client["Navegador\n(Blade + Tailwind + Alpine.js + Chart.js)"]
    Routes["routes/web.php\n+ Middleware 'rol'"]
    Requests["Form Requests\n(Validación + RBAC)"]
    Controllers["Controladores\n(Thin Controllers)"]
    Services["Services\n(DashboardService / ReporteService)"]
    Models["Modelos Eloquent"]
    DB[("PostgreSQL 15")]
    Storage[("Storage Local\npublic/storage/animales")]

    Client --> Routes --> Requests --> Controllers
    Controllers --> Services --> Models
    Controllers --> Models
    Models --> DB
    Controllers --> Storage
```

---

## 2. Instalación y Configuración del Entorno Local (Laravel Sail)

El proyecto utiliza **Laravel Sail** (`compose.yaml`) con dos servicios principales: `laravel.test` (PHP 8.5) y `pgsql` (`postgres:15-alpine`).

### 2.1 Requisitos Previos
* **Docker Desktop** (o Docker Engine + Docker Compose v2). En Windows se requiere **WSL 2**.
* **Git**.
* *(Opcional)* PHP y Composer locales solo si no deseas usar el contenedor temporal para el primer `composer install`.

### 2.2 Pasos de Instalación

1. **Clonar el repositorio:**
   ```bash
   git clone <URL_DEL_REPOSITORIO> ranchops
   cd ranchops
   ```

2. **Crear el archivo de entorno:**
   ```bash
   cp .env.example .env
   ```

3. **Verificar puertos y variables críticas en `.env`:**
   El proyecto usa puertos personalizados para evitar colisiones con otros entornos Docker locales. Asegúrate de que `APP_URL` coincida con `APP_PORT`:
   ```dotenv
   APP_NAME=RanchOps
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost:8002
   APP_LOCALE=es
   APP_FAKER_LOCALE=es_ES

   DB_CONNECTION=pgsql
   DB_HOST=pgsql
   DB_PORT=5432
   DB_DATABASE=laravel
   DB_USERNAME=sail
   DB_PASSWORD=password

   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database

   # Puertos expuestos en el host (Docker / Sail)
   APP_PORT=8002
   VITE_PORT=5172
   FORWARD_PGSQL_PORT=5412
   ```

4. **Instalar dependencias de Composer (si `vendor/` no existe aún):**
   ```bash
   docker run --rm \
     -u "$(id -u):$(id -g)" \
     -v "$(pwd):/var/www/html" \
     -w /var/www/html \
     laravelsail/php84-composer:latest \
     composer install --ignore-platform-reqs
   ```

5. **Levantar los contenedores en segundo plano:**
   ```bash
   ./vendor/bin/sail up -d
   ```

6. **Generar la clave de la aplicación, migrar y poblar la base de datos:**
   ```bash
   ./vendor/bin/sail artisan key:generate
   ./vendor/bin/sail artisan migrate:fresh --seed
   ```

7. **Crear el enlace simbólico para fotografías de ganado:**
   ```bash
   ./vendor/bin/sail artisan storage:link
   ```

8. **Instalar dependencias de Node y compilar assets:**
   ```bash
   ./vendor/bin/sail npm install
   ./vendor/bin/sail npm run dev
   ```

9. **Verificar el acceso:**
   * **Aplicación:** `http://localhost:8002` (redirige automáticamente a `/login`).
   * **Healthcheck de Laravel:** `http://localhost:8002/up`
   * **Conexión externa a PostgreSQL (DBeaver / TablePlus):** Host `127.0.0.1`, Puerto `5412`, DB `laravel`, Usuario `sail`, Contraseña `password`.

---

## 3. Estructura de Directorios y Arranque de la Aplicación

### 3.1 Organización de Carpetas Clave

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/                      # Flujo de autenticación Breeze
│   │   ├── ConfiguracionController.php # CRUD de usuarios (solo admin)
│   │   ├── FinanzasController.php     # Libro mayor e ingresos/gastos (solo admin)
│   │   ├── InventarioController.php   # CRUD de ganado + carga de fotos
│   │   ├── PanelController.php        # Dashboard dinámico por rol
│   │   ├── ProduccionController.php   # Registro de ordeña diaria
│   │   ├── ReporteController.php      # Exportación CSV/PDF, bitácora y constructor
│   │   ├── ReproduccionController.php # Servicios reproductivos y partos (+283 días)
│   │   └── SaludController.php        # Registros médicos (individual y por lote)
│   ├── Middleware/
│   │   └── VerificarRol.php           # Validación de rol por ruta (alias 'rol')
│   └── Requests/
│       └── <Modulo>/                  # Guardar*Request y Actualizar*Request
├── Models/                            # 7 modelos Eloquent (Animal, User, etc.)
└── Services/
    ├── DashboardService.php           # KPIs, series de 6 meses/7 días y tablas por rol
    └── ReporteService.php             # Lógica de consulta y armado de reportes

bootstrap/
└── app.php                            # Enrutamiento, alias 'rol', redirección y excepciones

database/
├── migrations/                        # Esquema PostgreSQL en español
└── seeders/                           # Seeders modulares por entidad

resources/views/
├── layouts/                           # app.blade.php (privado) y guest.blade.php (login)
├── components/
│   ├── layout/                        # sidebar.blade.php, topbar.blade.php, logout-modal.blade.php
│   └── ui/                            # stat-card.blade.php, estado-badge.blade.php
├── panel/                             # index + parciales _admin, _veterinario, _vaquero
└── <modulo>/                          # index, _tabla, _modal-formulario, _modal-eliminar

routes/
├── web.php                            # Rutas protegidas por auth, verified y 'rol'
├── auth.php                           # Login, logout y recuperación de contraseña
└── console.php                        # Comandos Artisan programados
```

### 3.2 Configuración de Arranque (`bootstrap/app.php`)

En Laravel 13, el registro de rutas, middlewares y manejo de excepciones se centraliza en `bootstrap/app.php`:

```php
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectUsersTo(fn () => route('panel'));

        $middleware->alias([
            'rol' => VerificarRol::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
```

* **`redirectUsersTo(fn () => route('panel'))`:** Evita bucles de redirección con el middleware `guest`, enviando siempre a los usuarios autenticados al panel principal (`/panel`).
* **Alias `rol`:** Permite proteger rutas de forma legible, por ejemplo `middleware('rol:admin,veterinario')`.
* **Endpoint `/up`:** Ruta nativa de monitoreo de salud útil para Docker y despliegues en producción.


