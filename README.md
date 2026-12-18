# RanchOps

Aplicación web para la gestión de ranchos ganaderos. Maneja inventario de cabezas, producción de leche, historial médico, reproducción, finanzas y exportación de reportes en PDF/CSV.

El acceso es privado (sin registro público) y está dividido por roles: `admin`, `veterinario` y `vaquero`.

## Documentación Técnica

!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!  IMPORTANTE !!!!!!!!!!!!!!!!!!!!!!!!!!!!

La arquitectura del sistema, estructura de carpetas, modelo de datos, reglas de negocio y control de roles están detallados en [`docs/ARQUITECTURA.md`] Dentro del Repositorio (./docs/ARQUITECTURA.md).

## Usuarios de prueba (Seeder)

Al ejecutar las migraciones con `--seed`, se crean estas cuentas. La contraseña para todas es **`password`**:

| Rol | Nombre | Correo |
| :--- | :--- | :--- |
| Administrador | Administrador RanchOps | `admin@ranchops.com` |
| Veterinario | Dra. Laura Hernández | `laura.hernandez@ranchops.com` |
| Veterinario | Dr. Miguel Salazar | `miguel.salazar@ranchops.com` |
| Vaquero | José Manuel García | `jose.garcia@ranchops.com` |
| Vaquero | Pedro Ramírez | `pedro.ramirez@ranchops.com` |

## Stack

* **Backend:** Laravel (PHP 8.4+), DomPDF
* **Base de datos:** PostgreSQL 15
* **Frontend:** Blade, Tailwind CSS, Alpine.js, Chart.js, Vite
* **Entorno:** Docker (Laravel Sail) o instalación local (Laragon/Herd)

---

## Instalación

### Opción 1: Ubuntu / WSL2 con Docker (Sail)

Necesitas Docker Desktop corriendo y Ubuntu en WSL2. Clona el proyecto dentro del sistema de archivos de Linux (`~/proyectos`), no en `C:\`.

```bash
cd ~/proyectos
git clone [https://github.com/SportyDev/Ranchops.git](https://github.com/SportyDev/Ranchops.git) ranchops
cd ranchops
```

Instala las dependencias de PHP usando el contenedor de Composer:

```bash
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html laravelsail/php84-composer:latest composer install --ignore-platform-reqs
```

Crea el archivo `.env` y ajusta `APP_NAME=RanchOps`, `APP_URL=http://localhost:8003` y los puertos de Sail (`APP_PORT=8003`, `FORWARD_PGSQL_PORT=5413`):

```bash
cp .env.example .env
```

Levanta los contenedores, migra la base de datos con datos de prueba, enlaza el storage y compila los assets:

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

Entra en `http://localhost:8003`.

> Atajos disponibles en el `Makefile`: `make up`, `make down`, `make migrate`, `make fresh`, `make npm-dev`.

---

### Opción 2: Local sin Docker (Windows / Laragon / Herd)

Requiere PHP 8.4+, Composer, Node.js y PostgreSQL instalados.

```bash
git clone [https://github.com/SportyDev/Ranchops.git](https://github.com/SportyDev/Ranchops.git) ranchops
cd ranchops
composer install
npm install
cp .env.example .env
```

Configura tu conexión a PostgreSQL en `.env`:

```env
APP_URL=[http://127.0.0.1:8000](http://127.0.0.1:8000)
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ranchops
DB_USERNAME=postgres
DB_PASSWORD=tu_contraseña
```

Prepara el proyecto y levanta el servidor:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Entra en `http://127.0.0.1:8000`.
