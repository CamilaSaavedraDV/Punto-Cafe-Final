# Punto Café

Aplicación web para administrar una cafetería. Incluye gestión de empleados por rol, catálogo y stock, pedidos para clientes y recepción, seguimiento desde cocina y reportes de clientes.

## Tecnologías

- PHP 8.2 o superior y Laravel 12.
- Blade y Eloquent ORM.
- SQLite por defecto; Laravel también tiene configuración para MySQL.
- Vite para compilar los recursos JavaScript. Los estilos propios se sirven desde `public/css`.

## Puesta en marcha con SQLite

1. Instalar Composer, PHP con PDO SQLite y Node.js/npm.
2. Desde la raíz del proyecto, ejecutar `composer run setup`. El comando instala dependencias, crea `.env`, prepara la base SQLite, ejecuta las migraciones, instala dependencias de JavaScript y compila los recursos.
3. Cargar los datos para la demostración con `php artisan db:seed`.
4. Iniciar la aplicación con `php artisan serve` y abrir la dirección local que informa Artisan.

Si se prefiere preparar los pasos manualmente, copiar `.env.example` como `.env`, ejecutar `php artisan key:generate`, crear `database/database.sqlite`, correr `php artisan migrate`, `npm install` y `npm run build`.

## Cuentas para la demostración

El seeder crea cuentas para los cinco roles. La contraseña inicial de todas es `password`:

| Rol | Email |
|---|---|
| Administrador | `admin@puntocafe.test` |
| Cocinero | `cocina@puntocafe.test` |
| Recepcionista | `recepcion@puntocafe.test` |
| Encargado | `encargado@puntocafe.test` |
| Cliente | `cliente@puntocafe.test` |

## Módulos

- **Cliente:** menú, carrito, checkout, historial de pedidos y envío de reportes.
- **Cocina:** pedidos activos, cambios de estado y stock.
- **Recepción:** creación y seguimiento de pedidos, con asignación opcional de mesa.
- **Encargado:** reportes, stock y administración del menú.
- **Administrador:** altas, edición y bajas de cuentas de empleados, además de acceso a reportes, stock y menú.

Las migraciones de `database/migrations` crean el esquema; no hace falta entregar un volcado SQL para instalar la aplicación.
