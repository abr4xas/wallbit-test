## Sincronización de Tasas de Cambio (DolarApi)

Este proyecto incluye un comando para sincronizar las tasas de cambio del dólar desde la API de [DolarApi](https://dolarapi.com).

### Configuración

#### Variables de Entorno

Crea un archivo `.env` en la raíz del proyecto (puedes copiarlo desde `.env.example` si existe) y configura las siguientes variables:

**Base de Datos:**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tu_base_de_datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

O si prefieres usar SQLite:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/ruta/completa/a/database/database.sqlite
```

**Cola de Trabajos (Queue):**

Si planeas usar los jobs de forma asíncrona, configura la conexión de cola:

```env
QUEUE_CONNECTION=database
```

O si prefieres usar Redis:

```env
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

**Nota:** La API de DolarApi está configurada por defecto y no requiere variables de entorno adicionales. La URL base está configurada en `AppServiceProvider`.

#### Migraciones

Antes de ejecutar el comando, asegúrate de haber ejecutado las migraciones:

```bash
php artisan migrate
```

Esto creará la tabla `exchange_rates` necesaria para almacenar las tasas de cambio.

#### Worker de Colas

Si planeas usar los jobs de forma asíncrona (aunque el comando actual ejecuta de forma síncrona), necesitarás ejecutar el worker de colas en una terminal separada:

```bash
php artisan queue:work
```

Para desarrollo, puedes usar el modo `--once` para procesar un solo job:

```bash
php artisan queue:work --once
```

O usar el modo `listen` que reinicia automáticamente cuando detecta cambios en el código:

```bash
php artisan queue:listen
```

**Nota:** El comando `sync:dolar-api` ejecuta los trabajos de forma síncrona por defecto, por lo que no es necesario tener el worker corriendo para usar el comando. Sin embargo, si en el futuro decides usar los jobs de forma asíncrona, necesitarás el worker activo.

### Uso del Comando

El comando `sync:dolar-api` sincroniza las tasas de cambio desde la API y devuelve los resultados en formato JSON.

#### Sincronizar todos los tipos de cambio

```bash
php artisan sync:dolar-api
```

O explícitamente:

```bash
php artisan sync:dolar-api --type=all
```

Esto sincronizará todos los tipos disponibles:
- `oficial` - Dólar oficial
- `blue` - Dólar blue
- `bolsa` - Dólar bolsa
- `contado-con-liqui` - Dólar contado con liquidación
- `tarjeta` - Dólar tarjeta

#### Sincronizar un tipo específico

```bash
php artisan sync:dolar-api --type=blue
```

Tipos válidos: `blue`, `oficial`, `bolsa`, `contado-con-liqui`, `tarjeta`

### Formato de Respuesta

El comando devuelve un JSON con la siguiente estructura:

```json
{
    "rates": [
        {
            "type": "oficial",
            "buy": 850.00,
            "sell": 870.00,
            "rate": 860.00,
            "diff": 0.00
        },
        {
            "type": "blue",
            "buy": 1280.00,
            "sell": 1330.00,
            "rate": 1305.00,
            "diff": 51.74
        }
    ],
    "average": 1043.20
}
```

**Campos:**
- `rates`: Array con las tasas de cambio sincronizadas
  - `type`: Tipo de dólar (oficial, blue, bolsa, contado-con-liqui, tarjeta)
  - `buy`: Precio de compra
  - `sell`: Precio de venta
  - `rate`: Precio promedio (compra + venta) / 2
  - `diff`: Diferencia porcentual respecto al dólar oficial
- `average`: Promedio de todos los rates

### Notas Importantes

- El comando sincroniza los datos de forma síncrona (no usa cola de trabajos)
- Los datos se guardan automáticamente en la base de datos
- El cálculo de `diff` requiere que el dólar oficial esté sincronizado primero
- Todos los valores numéricos se redondean a 2 decimales
- Si decides usar los jobs de forma asíncrona en el futuro, asegúrate de tener el worker de colas corriendo: `php artisan queue:work`
