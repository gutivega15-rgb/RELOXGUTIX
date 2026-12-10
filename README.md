# ReloxGutix

ReloxGutix es una distribuidora de relojes en Colombia. Esta aplicación Laravel ofrece un catálogo oficial con carrito de compras demostrativo, una tasa TRM de referencia y una API REST para consultar y administrar el inventario mediante Laravel Sanctum.

## Requisitos

- PHP 8.2 o superior
- Composer
- Una base de datos compatible con Laravel (el proyecto está configurado inicialmente para MySQL)

## Instalación

1. Instala las dependencias:

   ```bash
   composer install
   ```

2. Crea el archivo `.env` a partir de `.env.example` y configura la conexión a la base de datos. Define también la URL de tasas:

   ```dotenv
   API_DIVISAS_URL=https://open.er-api.com/v6/latest/USD
   ```

3. Genera la clave de la aplicación y crea las tablas y datos de demostración:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

   El seeder crea el usuario `admin@reloxgutix.com` con contraseña `password123` y cinco relojes de ejemplo.

4. Inicia el servidor:

   ```bash
   php artisan serve
   ```

La tienda está disponible en `/` y `/reloxgutix/trm`. El carrito se conserva localmente en el navegador; confirmar genera un resumen de demostración y no registra pedidos ni descuenta inventario. En entorno `local`, la consulta de divisas omite la verificación SSL para facilitar el uso con XAMPP; este comportamiento no se aplica en producción.

## Endpoints

| Método | Ruta | Autenticación requerida | Descripción |
|---|---|---|---|
| GET | `/reloxgutix/trm` | No | Muestra el catálogo de relojes, carrito y tasa TRM de referencia. |
| POST | `/api/login` | No | Valida credenciales y entrega un token de Sanctum. |
| GET | `/api/relojes` | No | Lista relojes paginados; acepta `?buscar=` para filtrar por nombre, marca o SKU. |
| GET | `/api/relojes/{reloj}` | No | Consulta el detalle de un reloj. |
| POST | `/api/relojes` | Sí (Sanctum) | Crea un reloj. |
| PUT | `/api/relojes/{reloj}` | Sí (Sanctum) | Reemplaza los datos de un reloj. |
| PATCH | `/api/relojes/{reloj}` | Sí (Sanctum) | Actualiza parcialmente un reloj. |
| DELETE | `/api/relojes/{reloj}` | Sí (Sanctum) | Elimina un reloj. |

### Ejemplo de inicio de sesión

Envía `email` y `password` a `POST /api/login`. Usa el `token` de la respuesta como Bearer token para las rutas protegidas.

```json
{
  "email": "admin@reloxgutix.com",
  "password": "password123"
}
```
