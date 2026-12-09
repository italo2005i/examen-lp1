# TiendaApp

Sistema de gestión de ventas e inventario en un solo proyecto Laravel, en un solo puerto. Las pantallas son Blade. Los datos llegan por la API local (`/api`) del mismo servidor: no es una página monolítica que reciba el catálogo ya armado desde el controlador de la vista.

Al abrir la raíz verás el landing de TiendaApp. Después del login está el tablero, el catálogo y las ventas. En **Contáctenos** el visitante deja su correo, un motivo y un comentario; el mensaje sale por correo.

## Correo

Contáctenos envía al sandbox de Mailtrap (`sandbox.smtp.mailtrap.io`, puerto 2525). Usuario y contraseña salen de la pestaña SMTP de ese sandbox. El mensaje no llega a un buzón real: aparece en la bandeja de Mailtrap. El formulario sigue usando Cloudflare Turnstile (la casilla de «no soy un robot») con claves de prueba.

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="hola@tiendaapp.test"
MAIL_FROM_NAME="TiendaApp"
CONTACT_INBOX="tienda@tiendaapp.test"
```

`CONTACT_INBOX` es quien figura como destinatario. `Reply-To` queda en el correo de quien escribió.

## Requisitos

- PHP 8.2 o superior, con las extensiones `pdo_sqlite`, `mbstring`, `tokenizer`, `xml`, `curl` y `fileinfo`
- Composer 2

La base de desarrollo es **SQLite** (un archivo, sin instalar un servidor de base de datos). Más abajo está cómo pasar a MySQL si lo necesitas.

## Instalación

Desde la raíz del proyecto:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Abre `http://127.0.0.1:8000`. La interfaz y la API salen de esa misma dirección.

## Usuarios de prueba

La contraseña de los tres es `password`.

| Rol | Correo | Qué ve en el menú |
|---|---|---|
| Admin | `admin@tiendaapp.test` | Resumen, productos, categorías y todas las ventas |
| Vendedor | `vendedor@tiendaapp.test` | Resumen y solo sus ventas |
| Almacenista | `almacenista@tiendaapp.test` | Resumen, productos y categorías. No entra a ventas |

## Datos de partida

Los datos están poblados mínimamente a propósito — es el punto de partida del curso.

Después de `migrate --seed` hay 3 categorías, 10 productos, 5 clientes y 8 ventas, todas del mes en curso. No hay proveedores ni movimientos de stock sembrados: el stock del catálogo es el saldo actual. Al registrar una venta desde la aplicación, esa venta sí descuenta stock y deja un movimiento de salida.

## MySQL (opcional)

Crea una base vacía y, en `.env`, reemplaza el bloque de SQLite por:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tiendaapp
DB_USERNAME=root
DB_PASSWORD=
```

Luego corre de nuevo `php artisan migrate --seed`.
