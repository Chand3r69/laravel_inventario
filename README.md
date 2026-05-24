# Sistema de Inventario

Sistema web para la gestión de inventarios, desarrollado como proyecto académico
para la asignatura **Programación Web II**. Permite administrar productos y categorías,
visualizar estadísticas en tiempo real y exportar reportes en formato PDF.

## Repositorio

[https://github.com/Chand3r69/laravel_inventario](https://github.com/Chand3r69/laravel_inventario)

## Tecnologías

| Tecnología | Versión | Propósito |
|---|---|---|
| PHP | 8.3 | Lenguaje backend |
| Laravel | 13 | Framework MVC |
| MySQL | 8+ | Base de datos relacional |
| Tailwind CSS | 4 | Framework de estilos |
| Alpine.js | 3 | Interactividad en el frontend |
| Chart.js | 4 | Visualización de gráficos |
| DomPDF | 3 | Generación de reportes PDF |
| GD | — | Procesamiento nativo de imágenes |

## Módulos del sistema

1. **Autenticación** — Inicio de sesión, registro y edición de perfil mediante Laravel Breeze con verificación de correo electrónico.
2. **Dashboard** — Panel principal con tarjetas de resumen, gráfico de barras (productos por categoría), gráfico de dona (distribución de stock) y tabla de productos con stock bajo.
3. **Categorías** — CRUD completo para gestionar categorías de productos.
4. **Productos** — CRUD completo con buscador por nombre o código, filtro por categoría y estado. Incluye subida de imágenes con optimización automática (recorte cuadrado centrado a 300×300 y miniatura 150×150, convertidas a WebP mediante GD).
5. **Reportes PDF** — Exportación del listado general de productos y del listado de productos con stock bajo.
6. **Modo oscuro** — Interruptor manual con persistencia de preferencia en almacenamiento local del navegador.

## Requisitos del entorno

- PHP >= 8.2 (con extensiones `gd`, `pdo_mysql`, `mbstring`, `xml`, `bcmath`, `curl`, `zip`)
- Composer
- MySQL 8+
- Node.js >= 18

## Instalación

```bash
# 1. Clonar el repositorio
git clone https://github.com/Chand3r69/laravel_inventario.git
cd laravel_inventario

# 2. Instalar dependencias de PHP
composer install

# 3. Configurar variables de entorno
cp .env.example .env
```

Editar `.env` con los datos de la base de datos:

```
DB_DATABASE=proy_inventario
DB_USERNAME=root
DB_PASSWORD=
APP_URL=http://localhost:8000
```

```bash
# 4. Generar clave de la aplicación
php artisan key:generate
```

```bash
# 5. Crear la base de datos
```
En MySQL ejecutar:

```sql
CREATE DATABASE proy_inventario CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
# 6. Ejecutar migraciones y seeders
php artisan migrate --seed

# 7. Crear enlace simbólico para imágenes
php artisan storage:link

# 8. Instalar dependencias frontend y compilar
npm install
npm run build

# 9. Iniciar el servidor de desarrollo
php artisan serve
```

## Uso básico

1. Abrir `http://localhost:8000` en el navegador (redirige automáticamente al login).
2. Iniciar sesión (registrarse o usar credenciales por defecto si se crearon).
3. Navegar entre los módulos usando el menú superior.
4. Los reportes en PDF se descargan al hacer clic en las opciones del menú Reportes.

## Configuración adicional

- **Zona horaria:** Venezuela se encuentra en UTC−4. Editar `config/app.php`:

  ```php
  'timezone' => 'America/Caracas',
  ```

- **URL de la aplicación:** Al usar `php artisan serve` la URL base es `http://localhost:8000`. Asegurarse de que `APP_URL` en `.env` refleje este valor para la correcta visualización de imágenes.
