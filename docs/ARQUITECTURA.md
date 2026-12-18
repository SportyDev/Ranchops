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


## 4. Modelo de Datos y Almacenamiento (PostgreSQL 15)

El esquema relacional de **RanchOps** consta de 7 tablas de negocio (más las tablas estándar de Laravel para sesiones, caché, trabajos y restablecimiento de contraseñas). Todas las tablas operativas están nombradas en español y utilizan claves foráneas con integridad referencial explícita.

### 4.1 Diagrama Entidad-Relación (Mermaid)

```mermaid
erDiagram
    users ||--o{ producciones : "registra"
    users ||--o{ registros_medicos : "registra"
    users ||--o{ reproducciones : "registra"
    users ||--o{ transacciones : "registra (nullOnDelete)"
    users ||--o{ reportes : "genera"

    animales ||--o{ producciones : "produce"
    animales ||--o{ registros_medicos : "recibe (opcional)"
    animales ||--o{ reproducciones : "tiene"

    users {
        bigint id PK
        string name
        string email UK
        string role "default: vaquero"
        timestamp email_verified_at "nullable"
        string password
        timestamps timestamps
    }

    animales {
        bigint id PK
        string arete UK
        string foto "nullable"
        string nombre "nullable"
        string raza
        string sexo "default: hembra"
        date fecha_nacimiento "nullable"
        string estado
        timestamps timestamps
    }

    producciones {
        bigint id PK
        bigint animal_id FK
        bigint user_id FK
        decimal litros "5,2"
        enum turno "manana | tarde"
        datetime fecha_registro
        timestamps timestamps
    }

    registros_medicos {
        bigint id PK
        bigint animal_id FK "nullable"
        string lote_nombre "nullable"
        bigint user_id FK
        date fecha
        enum categoria "enfermedad | vacuna | revision"
        string diagnostico_tratamiento
        enum estado "activo | programado | completado"
        string veterinario "nullable"
        decimal costo "10,2 default: 0"
        timestamps timestamps
    }

    reproducciones {
        bigint id PK
        bigint animal_id FK
        bigint user_id FK
        date fecha_servicio
        string metodo
        string toro_semen "nullable"
        enum estado "gestante | observacion | vacia"
        date fecha_parto_estimada "nullable"
        timestamps timestamps
    }

    transacciones {
        bigint id PK
        enum tipo "ingreso | gasto"
        string categoria
        decimal monto "10,2"
        date fecha
        string descripcion
        bigint user_id FK "nullable"
        timestamps timestamps
    }

    reportes {
        bigint id PK
        string nombre_documento
        string categoria
        string formato
        bigint user_id FK
        timestamps timestamps
    }
```

### 4.2 Diccionario de Tablas y Reglas de Integridad

| Tabla | Modelo Eloquent | Columnas Clave, Tipos y Restricciones | Comportamiento `ON DELETE` |
| :--- | :--- | :--- | :--- |
| `users` | `User` | `email` (`unique`), `role` (`string`, default `'vaquero'`: `admin`, `veterinario`, `vaquero`), `email_verified_at` (`nullable`) | Tabla padre |
| `animales` | `Animal` | `arete` (`unique`), `foto` (`nullable`), `nombre` (`nullable`), `raza`, `sexo` (`default 'hembra'`), `fecha_nacimiento` (`nullable`), `estado` | Tabla padre |
| `producciones` | `Produccion` | `animal_id`, `user_id`, `litros` (`decimal(5,2)`), `turno` (`enum: manana, tarde`), `fecha_registro` (`dateTime`) | `cascadeOnDelete()` en `animal_id` y `user_id` |
| `registros_medicos` | `RegistroMedico` | `animal_id` (`nullable`), `lote_nombre` (`nullable`), `fecha` (`date`), `categoria` (`enum: enfermedad, vacuna, revision`), `estado` (`enum: activo, programado, completado`), `veterinario` (`nullable`), `costo` (`decimal(10,2)`, default `0`) | `cascadeOnDelete()` en `animal_id` y `user_id` |
| `reproducciones` | `Reproduccion` | `animal_id`, `user_id`, `fecha_servicio` (`date`), `metodo`, `toro_semen` (`nullable`), `estado` (`enum: gestante, observacion, vacia`, default `'observacion'`), `fecha_parto_estimada` (`date`, `nullable`) | `cascadeOnDelete()` en `animal_id` y `user_id` |
| `transacciones` | `Transaccion` | `tipo` (`enum: ingreso, gasto`), `categoria`, `monto` (`decimal(10,2)`), `fecha` (`date`), `descripcion`, `user_id` (`nullable`) | `nullOnDelete()` en `user_id` |
| `reportes` | `Reporte` | `nombre_documento`, `categoria`, `formato`, `user_id` | `cascadeOnDelete()` en `user_id` |

#### Decisiones de Diseño Destacadas
* **Preservación contable en `transacciones`:** A diferencia del resto de tablas que usan `cascadeOnDelete()`, la columna `transacciones.user_id` es `nullable` con `nullOnDelete()`. Si un administrador elimina a un usuario del sistema, sus asientos contables permanecen intactos en el libro mayor.
* **Registros médicos duales:** `registros_medicos` permite `animal_id` nulo junto con `lote_nombre` para registrar campañas sanitarias o vacunaciones aplicadas a un lote completo sin duplicar filas por animal.
* **Búsquedas en PostgreSQL:** Los filtros de texto en los controladores utilizan el operador nativo `ilike` de PostgreSQL para búsquedas insensibles a mayúsculas y minúsculas.

### 4.3 Almacenamiento de Archivos
* Las fotografías del ganado se almacenan mediante el disco `public` en `storage/app/public/animales/`.
* La columna `animales.foto` guarda la ruta relativa dentro del disco `public`.
* Para exponerlas públicamente vía `public/storage/`, es obligatorio ejecutar `php artisan storage:link` durante la instalación o despliegue.

---

## 5. Seguridad, Autenticación y Control de Acceso (RBAC)

### 5.1 Autenticación y Acceso Privado (`routes/auth.php`)
**RanchOps** opera bajo un esquema de **acceso privado**:
* Las rutas públicas de registro (`GET /register` y `POST /register`) están explícitamente comentadas en `routes/auth.php`.
* Únicamente los usuarios con rol `admin` pueden dar de alta nuevas cuentas desde `/configuracion`.
* El sistema conserva las rutas de Breeze para inicio/cierre de sesión (`/login`, `/logout`), recuperación de contraseña (`/forgot-password`, `/reset-password/{token}`) y verificación de correo (`/verify-email`).
* La ruta raíz `/` evalúa `auth()->check()`: si existe sesión activa redirige a `route('panel')`; de lo contrario, a `route('login')`.

### 5.2 Middleware de Autorización (`VerificarRol`)
El control de acceso basado en roles se implementa mediante `App\Http\Middleware\VerificarRol` (registrado con el alias `rol` en `bootstrap/app.php`):

```php
public function handle(Request $request, Closure $next, string ...$roles): Response
{
    $usuario = $request->user();

    if (! $usuario || ! in_array($usuario->role, $roles, true)) {
        abort(403, 'No tienes permisos para acceder a este módulo.');
    }

    return $next($request);
}
```

* Utiliza comparación estricta (`in_array(..., true)`) y acepta múltiples roles separados por coma en la definición de rutas (ej. `rol:admin,veterinario`).
* Si el usuario no cumple con el rol requerido, el servidor responde inmediatamente con HTTP `403 Forbidden`.
* Como segunda capa de defensa, las operaciones de escritura validan nuevamente la autorización dentro del método `authorize()` de cada `FormRequest`.

### 5.3 Matriz de Permisos por Rol (RBAC)

| Módulo | Ruta Base | `admin` | `veterinario` | `vaquero` |
| :--- | :--- | :---: | :---: | :---: |
| **Panel** | `/panel` | Ver (Ejecutivo) | Ver (Clínico) | Ver (Ordeña) |
| **Inventario** | `/inventario` | Ver / Crear / Editar / Eliminar | Ver / Crear / Editar | Solo Ver |
| **Producción** | `/produccion` | Ver / Crear / Editar / Eliminar | Solo Ver | Ver / Crear / Editar |
| **Salud** | `/salud` | Ver / Crear / Editar / Eliminar | Ver / Crear / Editar / Eliminar | Solo Ver |
| **Reproducción** | `/reproduccion` | Ver / Crear / Editar / Eliminar | Ver / Crear / Editar / Eliminar | Solo Ver |
| **Reportes** | `/reportes` | Acceso Total (CSV/PDF/Custom) | Clínicos y Productivos | Sin acceso (`403`) |
| **Finanzas** | `/finanzas` | Ver / Registrar | Sin acceso (`403`) | Sin acceso (`403`) |
| **Configuración** | `/configuracion` | CRUD Usuarios | Sin acceso (`403`) | Sin acceso (`403`) |
| **Perfil** | `/profile` | Editar / Eliminar propio | Editar / Eliminar propio | Editar / Eliminar propio |

### 5.4 Mapa Maestro de Rutas (`routes/web.php`)

Todas las rutas operativas viven dentro del grupo `Route::middleware(['auth', 'verified'])`:

| Módulo | Método | URI | Nombre de Ruta | Controlador@Método | Middleware `rol` |
| :--- | :---: | :--- | :--- | :--- | :--- |
| **Panel** | `GET` | `/panel` | `panel` | `PanelController@index` | Todos los autenticados |
| **Inventario** | `GET` | `/inventario` | `inventario.index` | `InventarioController@index` | Todos los autenticados |
| **Inventario** | `POST` | `/inventario` | `inventario.store` | `InventarioController@store` | `rol:admin,veterinario` |
| **Inventario** | `PUT` | `/inventario/{animal}` | `inventario.update` | `InventarioController@update` | `rol:admin,veterinario` |
| **Inventario** | `DELETE` | `/inventario/{animal}` | `inventario.destroy` | `InventarioController@destroy` | `rol:admin` |
| **Producción** | `GET` | `/produccion` | `produccion.index` | `ProduccionController@index` | Todos los autenticados |
| **Producción** | `POST` | `/produccion` | `produccion.store` | `ProduccionController@store` | `rol:admin,vaquero` |
| **Producción** | `PUT` | `/produccion/{produccion}` | `produccion.update` | `ProduccionController@update` | `rol:admin,vaquero` |
| **Producción** | `DELETE` | `/produccion/{produccion}` | `produccion.destroy` | `ProduccionController@destroy` | `rol:admin` |
| **Salud** | `GET` | `/salud` | `salud.index` | `SaludController@index` | Todos los autenticados |
| **Salud** | `POST` / `PUT` / `DELETE` | `/salud`, `/salud/{salud}` | `salud.store/update/destroy` | `SaludController` | `rol:admin,veterinario` |
| **Reproducción** | `GET` | `/reproduccion` | `reproduccion.index` | `ReproduccionController@index` | Todos los autenticados |
| **Reproducción** | `POST` / `PUT` / `DELETE` | `/reproduccion`, `/reproduccion/{reproduccion}` | `reproduccion.store/update/destroy` | `ReproduccionController` | `rol:admin,veterinario` |
| **Reportes** | `GET` | `/reportes` | `reportes.index` | `ReporteController@index` | `rol:admin,veterinario` |
| **Reportes** | `GET` | `/reportes/exportar/{categoria}` | `reportes.exportar` | `ReporteController@exportarCsv` | `rol:admin,veterinario` |
| **Reportes** | `GET` | `/reportes/exportar/pdf/{categoria}` | `reportes.exportar_pdf` | `ReporteController@exportarPdf` | `rol:admin,veterinario` |
| **Reportes** | `POST` | `/reportes/personalizado` | `reportes.personalizado` | `ReporteController@personalizado` | `rol:admin,veterinario` |
| **Finanzas** | `GET` / `POST` | `/finanzas` | `finanzas.index`, `finanzas.store` | `FinanzasController` | `rol:admin` |
| **Configuración** | `GET` / `POST` / `PUT` / `DELETE` | `/configuracion`, `/configuracion/{usuario}` | `configuracion.*` | `ConfiguracionController` | `rol:admin` |




## 6. Arquitectura de Controladores, Services y Reglas de Negocio

**RanchOps** aplica el patrón de **Controladores Delgados (Thin Controllers)**: los controladores coordinan el flujo HTTP (filtros, paginación y respuestas), los **Form Requests** encapsulan la validación y autorización de escritura, y los **Services** concentran las agregaciones y exportaciones complejas.

### 6.1 Patrón de Validación y Doble Autorización (`FormRequest`)

Cada módulo de escritura cuenta con clases dedicadas en `app/Http/Requests/<Modulo>/` (`Guardar*Request` y `Actualizar*Request`). Además del middleware `rol` en las rutas, el método `authorize()` actúa como segunda capa de seguridad:

```php
// app/Http/Requests/Salud/GuardarRegistroMedicoRequest.php
public function authorize(): bool
{
    return in_array($this->user()->role, ['admin', 'veterinario'], true);
}

public function rules(): array
{
    return [
        'animal_id'               => ['nullable', 'exists:animales,id'],
        'lote_nombre'             => ['nullable', 'string', 'max:255'],
        'fecha'                   => ['required', 'date'],
        'categoria'               => ['required', 'in:enfermedad,vacuna,revision'],
        'diagnostico_tratamiento' => ['required', 'string', 'max:255'],
        'estado'                  => ['required', 'in:activo,programado,completado'],
        'veterinario'             => ['nullable', 'string', 'max:255'],
        'costo'                   => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
    ];
}
```

### 6.2 Capa de Servicios (`app/Services/`)

#### `DashboardService.php`
Centraliza todas las consultas del panel principal (`/panel`), evitando sobrecargar `PanelController`. Expone tres métodos especializados según el rol del usuario autenticado:

| Método | Rol | KPIs Calculados | Series / Gráficas | Tablas Recientes |
| :--- | :--- | :--- | :--- | :--- |
| `datosAdmin()` | `admin` | Total ganado, en ordeña (`En Ordeña` / `Lactante`), tratamientos activos, partos próximos (30 días), ingresos/gastos y litros del mes | Serie de **6 meses** (`serieLeche`, `serieIngresos`, `serieGastos`), composición del rebaño (5 estados) y salud por categoría | Top 5 `alertasMedicas` (`activo` / `programado`) y Top 5 `ultimosMovimientos` financieros |
| `datosVeterinario()` | `veterinario` | Casos en tratamiento, programados, gestantes totales y partos en próximos 30 días | Salud por categoría (`enfermedad`, `vacuna`, `revision`) y estado reproductivo (`gestante`, `observacion`, `vacia`) | Top 6 `casosActivos` y Top 6 `proximosPartos` ordenados por `fecha_parto_estimada` |
| `datosVaquero()` | `vaquero` | Litros hoy (total, turno `manana`, turno `tarde`) y vacas en ordeña | Serie de **últimos 7 días** (`serie7Dias` con etiquetas `Carbon::locale('es')`) | Top 8 `ultimasOrdenas` con `animal` y `usuario` |

#### `ReporteService.php`
Unifica la consulta de datos y la exportación multi-formato para las 5 categorías soportadas (`inventario`, `produccion`, `salud`, `reproduccion`, `finanzas`):

* **`obtenerDatos()`:** Utiliza una expresión `match ($categoria)` que aplica filtros dinámicos opcionales (`$desde`, `$hasta`, `$estado`, `$buscar` con `ilike`) y devuelve un arreglo normalizado (`titulo`, `encabezados`, `filas`). Cualquier categoría no reconocida responde con `abort(404)`.
* **`generarCsv()`:** Utiliza `response()->streamDownload()` para evitar saturar la memoria en exportaciones grandes. Inserta el **BOM UTF-8** (`\xEF\xBB\xBF`) al inicio del archivo para garantizar que Microsoft Excel interprete correctamente acentos y la letra `ñ`.
* **`generarPdf()`:** Renderiza la vista `resources/views/reportes/pdf.blade.php` mediante `Barryvdh\DomPDF\Facade\Pdf` en formato **carta horizontal** (`setPaper('letter', 'landscape')`).
* **Auditoría automática:** Tanto `generarCsv()` como `generarPdf()` insertan automáticamente un registro en la tabla `reportes` con el nombre del archivo generado, la categoría (marcando `(Personalizado)` si aplica), el formato (`CSV` o `PDF`) y el `user_id` responsable.

### 6.3 Reglas de Negocio por Controlador

Todos los listados (`index`) comparten el mismo estándar: carga ansiosa (`with(...)`), filtros `GET` con `ilike` de PostgreSQL, tarjetas de resumen (`$resumen`) y paginación de **12 registros** preservando parámetros de búsqueda (`->paginate(12)->withQueryString()`).

* **`ReproduccionController`:**
  * El selector de animales del modal filtra únicamente hembras (`Animal::where('sexo', 'hembra')`).
  * Al guardar o actualizar (`store`/`update`), si el estado es distinto de `gestante`, el controlador fuerza `fecha_parto_estimada = null` para evitar fechas huérfanas. Cuando el estado es `gestante`, la fecha estimada se calcula sumando **283 días** a `fecha_servicio`.
* **`SaludController`:**
  * Permite registrar eventos individuales (`animal_id`) o colectivos (`lote_nombre`).
  * Normaliza el campo `costo` a `0` si llega vacío (`$datos['costo'] = $datos['costo'] ?? 0`).
* **`ConfiguracionController`:**
  * **Contraseña opcional en edición:** Si `password` llega vacío en `update()`, se elimina del arreglo (`unset($datos['password'])`) para conservar el hash existente.
  * **Protección contra bloqueo administrativo:** Impide que el administrador en sesión degrade su propio rol (`$usuario->id === $request->user()->id && $datos['role'] !== 'admin'`) o elimine su propia cuenta en `destroy()`, redirigiendo con un mensaje flash de `error`.
* **`FinanzasController`:**
  * Solo implementa `index()` y `store()` (sin `update` ni `destroy`), garantizando la inmutabilidad del libro mayor.


## 7. Arquitectura Frontend (Blade, Tailwind CSS, Alpine.js y Vite)

El frontend de **RanchOps** combina renderizado del lado del servidor (**Blade**) con interactividad ligera (**Alpine.js**) y utilidades de **Tailwind CSS** empaquetadas con **Vite**.

### 7.1 Layout Maestro y Prevención de Parpadeo (`layouts/app.blade.php`)

El layout principal administra el tema visual y el estado del menú lateral antes de que el navegador pinte la página, evitando el parpadeo blanco (FOUC) en modo oscuro:

* **Script anti-parpadeo en `<head>`:** Lee `ranchops_sidebar` (`open` | `closed`) y `ranchops_tema` (`dark` | `light`, con fallback a `prefers-color-scheme: dark`) desde `localStorage` y aplica `data-sidebar` y la clase `.dark` directamente en `<html>`.
* **Clase `preload`:** El `<body>` inicia con `class="preload"` y la remueve a los `50ms` vía `x-init`, evitando transiciones CSS indeseadas al cargar la página.
* **Composición por componentes y slots:**
  * `<x-layout.sidebar />`: Menú lateral colapsable en escritorio y off-canvas en móvil.
  * `<x-layout.topbar>`: Cabecera con slots `titulo`, `subtitulo` y `acciones` (`@yield('acciones_cabecera')`).
  * `@yield('contenido')`: Área principal con scroll independiente.
  * `@yield('modales')` y `@yield('scripts')`: Inyectados al final del `<body>` para evitar conflictos de `z-index` o `overflow-hidden`.

### 7.2 Navegación Dinámica por Rol (`components/layout/sidebar.blade.php`)

El menú lateral se construye de forma declarativa mediante un arreglo `$enlaces` que define `nombre`, `url`, `activo` (`request()->is(...)`), `icono` (Material Symbols Outlined) y `roles`. Cada enlace se renderiza únicamente si el rol del usuario autenticado coincide de forma estricta:

```blade
@foreach ($enlaces as $item)
    @if (in_array($rol, $item['roles'], true))
        <a href="{{ $item['url'] }}" ...>
            <span class="material-symbols-outlined">{{ $item['icono'] }}</span>
            <span class="hide-on-collapse">{{ $item['nombre'] }}</span>
        </a>
    @endif
@endforeach
```

### 7.3 Patrón de Modales Desacoplados y Anti-Doble Clic (Alpine.js)

Todos los módulos CRUD siguen la convención de 4 archivos (`index.blade.php`, `_tabla.blade.php`, `_modal-formulario.blade.php`, `_modal-eliminar.blade.php`). Los modales se comunican mediante eventos globales de ventana:

1. **Disparo desde la vista o tabla:**
   ```html
   @click="$dispatch('abrir-modal-salud', { modo: 'editar', registro: { ... } })"
   ```
2. **Recepción y reutilización Crear/Editar:** El modal escucha `@abrir-modal-salud.window="abrir($event.detail)"`, alterna dinámicamente la URL del formulario (`actionUrl`) e inyecta `<input type="hidden" name="_method" value="PUT">` solo cuando `modo === 'editar'`. Si falla la validación del servidor, se reabre automáticamente con `abierto: {{ $errors->any() ? 'true' : 'false' }}`.
3. **Protección Anti-Doble Clic (`enviando`):**
   ```html
   <form method="POST" :action="actionUrl"
         @submit="if (enviando) { $event.preventDefault(); return; } enviando = true;">
   ```
   Mientras `enviando` es `true`, se bloquea el cierre con `Escape` o clic en el fondo, se deshabilitan los botones (`:disabled="enviando"`) y se muestra un ícono `sync` giratorio.

### 7.4 Configuración de Tailwind CSS y Vite

* **`tailwind.config.js`:** Configurado con `darkMode: 'class'`, el plugin `@tailwindcss/forms` y colores semánticos (`primary` y `secondary`) basados en variables CSS (`rgb(var(--color-primary) / <alpha-value>)`).
* **`vite.config.js`:** Compila únicamente los puntos de entrada `resources/css/app.css` y `resources/js/app.js` con recarga en caliente (`refresh: true`).

---

## 8. Guía de Extensibilidad: Cómo Agregar un Nuevo Módulo

Para incorporar una nueva entidad manteniendo la consistencia arquitectónica de **RanchOps**, sigue estos 6 pasos:

1. **Migración y Modelo (en español):**
   ```bash
   ./vendor/bin/sail artisan make:model NombreEntidad -m
   ```
   Define `$table`, `$fillable`, `$casts` y relaciones Eloquent. Usa `cascadeOnDelete()` o `nullOnDelete()` según las reglas de auditoría.

2. **Form Requests de Validación y RBAC:**
   ```bash
   ./vendor/bin/sail artisan make:request Modulo/GuardarEntidadRequest
   ./vendor/bin/sail artisan make:request Modulo/ActualizarEntidadRequest
   ```
   Implementa el control de roles en `authorize()` y mensajes de error en español en `messages()`.

3. **Controlador y Service (si hay agregaciones):**
   ```bash
   ./vendor/bin/sail artisan make:controller ModuloController
   ```
   Mantén el controlador delgado (`index`, `store`, `update`, `destroy`), usa `ilike` para búsquedas en PostgreSQL y pagina con `->paginate(12)->withQueryString()`. Si requiere métricas o exportaciones, agrega la lógica en `app/Services/`.

4. **Rutas con Middleware `rol`:**
   Registra las rutas en `routes/web.php` dentro de `Route::middleware(['auth', 'verified'])`, agrupando escritura y borrado con `->middleware('rol:...')`.

5. **Vistas Blade Modulares:**
   Crea `resources/views/<modulo>/` con `index.blade.php`, `_tabla.blade.php`, `_modal-formulario.blade.php` y `_modal-eliminar.blade.php`. Inyecta los modales en `@section('modales')` y aplica el patrón `enviando: false`.

6. **Registro en el Sidebar:**
   Agrega el nuevo elemento al arreglo `$enlaces` en `resources/views/components/layout/sidebar.blade.php` especificando sus `roles` permitidos.

---

## 9. Operación, Mantenimiento y Comandos de Desarrollo (Sail)

### 9.1 Comandos Frecuentes

```bash
# Reiniciar base de datos desde cero y cargar todos los seeders
./vendor/bin/sail artisan migrate:fresh --seed

# Limpiar cachés de configuración, rutas, vistas y eventos
./vendor/bin/sail artisan optimize:clear

# Listar todas las rutas registradas y verificar sus middlewares
./vendor/bin/sail artisan route:list

# Ejecutar pruebas automatizadas
./vendor/bin/sail artisan test

# Compilar assets en desarrollo (HMR) o producción
./vendor/bin/sail npm run dev
./vendor/bin/sail npm run build
```

### 9.2 Solución de Problemas Comunes (Troubleshooting)

| Síntoma | Causa Probable | Solución |
| :--- | :--- | :--- |
| Las fotos del ganado no cargan (`404`) | Falta el enlace simbólico en `public/storage` | Ejecutar `./vendor/bin/sail artisan storage:link` |
| Error de conexión a PostgreSQL desde Sail | Contenedor `pgsql` detenido o `.env` con `DB_HOST=127.0.0.1` | Verificar `DB_HOST=pgsql` en `.env` y ejecutar `./vendor/bin/sail up -d` |
| Cambios en `.env` o rutas no se reflejan | Caché de configuración/rutas activa | Ejecutar `./vendor/bin/sail artisan optimize:clear` |
| Estilos de Tailwind rotos o sin actualizar | Servidor Vite detenido o falta compilación | Ejecutar `./vendor/bin/sail npm run dev` (local) o `npm run build` |
| Error `403 Forbidden` al entrar a un módulo | El usuario no posee el rol requerido en `users.role` | Verificar permisos en `/configuracion` o en `routes/web.php` |

---

## 10. Despliegue y Publicación en Producción

### 10.1 Requisitos del Servidor
* **SO:** Ubuntu Server 22.04 / 24.04 LTS.
* **Servidor Web:** Nginx + PHP-FPM **8.4 o 8.5** (con extensiones `pdo_pgsql`, `pgsql`, `mbstring`, `xml`, `bcmath`, `gd`, `zip`, `curl`).
* **Base de Datos:** PostgreSQL 15+.
* **Herramientas de Build:** Composer 2 y Node.js 20+ (solo para `npm run build`).
* **SSL:** Certbot (Let's Encrypt) o túnel seguro (ej. Cloudflare Tunnel).

### 10.2 Variables Críticas de `.env` en Producción

```dotenv
APP_NAME=RanchOps
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tudominio.com
APP_LOCALE=es

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ranchops_prod
DB_USERNAME=ranchops_user
DB_PASSWORD=CONTRASENA_SEGURA_AQUI

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### 10.3 Secuencia de Despliegue

```bash
# 1. Instalar dependencias de PHP optimizadas (sin paquetes dev)
composer install --no-dev --optimize-autoloader

# 2. Compilar assets de producción
npm ci
npm run build

# 3. Ejecutar migraciones de base de datos
php artisan migrate --force

# 4. Crear enlace simbólico para fotografías de ganado
php artisan storage:link

# 5. Generar cachés de rendimiento
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 6. Ajustar permisos de escritura para el servidor web (www-data)
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### 10.4 Configuración Base de Nginx

El `root` del servidor web debe apuntar **exclusivamente** a la carpeta `/public`:

```nginx
server {
    listen 80;
    server_name tudominio.com;
    root /var/www/ranchops/public;

    index index.php;
    charset utf-8;
    client_max_body_size 10M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 10.5 Respaldos Recomendados (Cron)

Programa respaldos diarios de la base de datos PostgreSQL y de la carpeta de fotografías (`storage/app/public/animales`):

```bash
# Ejemplo en crontab (respaldo diario a las 2:00 AM)
0 2 * * * pg_dump -U ranchops_user -F c ranchops_prod > /var/backups/ranchops/db_$(date +\%F).dump
30 2 * * * tar -czf /var/backups/ranchops/fotos_$(date +\%F).tar.gz -C /var/www/ranchops/storage/app/public animales
```