# TiendaApp

## Examen

**Lenguaje de Programación I · Semestre 2026-II**

TiendaApp te contrata como desarrollador. La empresa atiende un local de abarrotes, bebidas y limpieza, y ya opera con una primera versión de su sistema de ventas e inventario. Tu trabajo es llevar esa aplicación a la fase 2.

El código de la primera versión está en https://github.com/saemhco/lp-ventas. No subas el archivo `.env`. La base de datos la eliges tú.

### Primera versión

Quien trabaja inicia sesión y, según su puesto, entra al tablero, al catálogo o a las ventas.

| Puesto | Correo | Qué puede hacer hoy |
|---|---|---|
| Administración | `admin@tiendaapp.test` | Ver el resumen, mantener productos y categorías, y consultar todas las ventas |
| Ventas | `vendedor@tiendaapp.test` | Ver el resumen y registrar y consultar solo sus ventas |
| Almacén | `almacenista@tiendaapp.test` | Ver el resumen y mantener productos y categorías |

La contraseña de las tres cuentas es `password`.

El catálogo de partida trae 3 categorías y 10 productos. Hay 5 clientes y 8 ventas, todas del mes en curso. Registrar una venta descuenta el stock y deja el movimiento de salida. El formulario **Contáctenos** ya está publicado: el visitante deja su correo, elige un motivo y escribe el mensaje, y la página comprueba que no sea un robot. Ese mensaje todavía no llega al correo de la empresa.

La ficha de proveedor ya existe y guarda nombre y contacto. El directorio llega vacío. Todavía no se puede dar de alta, corregir ni dar de baja a un proveedor, y nadie avisa cuando entra uno nuevo. Toda cuenta de partida puede iniciar sesión.

### Fase 2

En la fase 2 el directorio de proveedores queda usable, almacén puede consultar las ventas sin registrarlas, una cuenta dada de baja deja de entrar, y el correo de la empresa queda en marcha. Las pantallas se quedan como están: esta fase se resuelve en el servicio que hay detrás.

### 1. Deja el local funcionando en tu máquina

Antes de tocar nada, la primera versión tiene que estar operando en tu máquina, con los datos de partida. Entra con las tres cuentas y comprueba que cada puesto encuentra lo suyo: administración ve el resumen, el catálogo y todas las ventas; ventas ve el resumen y solo sus ventas; almacén ve el resumen y el catálogo.

### 2. Habilita Contáctenos

El formulario está en `/contacto`. Un vecino puede escribir para preguntar por un producto, por un pedido, por el stock, por un proveedor o por otro motivo. Hoy ese mensaje se queda en la página y no sale.

La empresa te pasó el correo de pruebas:

- host: `sandbox.smtp.mailtrap.io`
- puerto: `2525`
- usuario: `61877946588d28`
- contraseña: `8e4041bff993d4`

El mensaje lo recibe `tienda@tiendaapp.test` y sale de `hola@tiendaapp.test`. Quien escribió queda como destino de la respuesta. Envía una consulta de producto y ábrela en la bandeja del sandbox, en la columna izquierda. La casilla de «no soy un robot» ya está con las claves de prueba.

### 3. Completa la ficha del proveedor

Almacén llama y escribe a quien abastece el local. Hoy la ficha solo recuerda el nombre del negocio y el nombre de la persona de contacto, y con eso no les alcanza para ubicarlos. La empresa pide teléfono y correo en esa misma ficha. Si ya hubiera un proveedor cargado, puede quedar sin esos dos datos.

### 4. Llena el directorio de proveedores

El directorio llega vacío y almacén no tiene a quién llamar el primer día. La empresa quiere unos cinco proveedores de partida, cada uno con nombre, contacto, teléfono y correo. Quien prepare la aplicación desde cero, con los datos de partida, tiene que encontrarlos ya creados.

### 5. Relaciona productos y proveedores

Cuando un producto se acaba, almacén necesita saber a quién pedirlo. Un producto puede venir de un proveedor, y un proveedor puede abastecer varios productos. No todos los productos tienen proveedor todavía: el vínculo es opcional, y el catálogo que ya viene con la aplicación sigue sin uno.

### 6. Abre el mantenimiento de proveedores

Almacén tiene que poder consultar el directorio, dar de alta un proveedor, corregir su ficha y darlo de baja. Ese mantenimiento vive en `/api/suppliers`. El listado muestra los proveedores de partida. Administración también puede hacerlo. Quien está en ventas no administra proveedores y la aplicación se lo niega.

### 7. La ficha incompleta se rechaza con un mensaje claro

Un proveedor sin nombre no le sirve a nadie en el local. Al darlo de alta o al corregirlo, si falta el nombre, la aplicación lo explica en español, con el mensaje del negocio. Ese aviso queda separado de la acción que guarda la ficha.

### 8. El almacén consulta las ventas y no las registra

Almacén necesita saber qué salió del local, para reponer, pero registrar una venta es trabajo del puesto de ventas. Hoy almacén no puede consultar las ventas. Tiene que poder pedir todas las del local. Si intenta registrar una, la aplicación se lo niega. Ventas sigue recibiendo solo las suyas. Administración sigue viéndolas todas.

### 9. Una cuenta dada de baja no entra

Una persona dejó de trabajar en el local y su acceso tiene que cerrarse, aunque la cuenta siga existiendo. Entre los datos de partida queda `inactivo@tiendaapp.test`, con la misma contraseña de las otras. Al intentar entrar, la aplicación se lo explica con un mensaje claro y no le abre la sesión. Las tres cuentas del local siguen entrando.

### 10. El stock y el aviso quedan en un solo lugar

Cada venta descuenta el stock y anota el movimiento de salida. Esa regla no puede quedar escrita dentro de la venta: es una capacidad del producto, reutilizable, y la venta solo la invoca. Mañana otro proceso del local va a sacar mercadería con la misma regla. Con stock suficiente, la venta descuenta y deja el movimiento. Si no alcanza, se rechaza, como hasta ahora.

Además, cuando entra un proveedor nuevo, la empresa quiere enterarse sin mirar el directorio. TiendaApp manda un correo a `tienda@tiendaapp.test` con el nombre de ese proveedor. Ese correo también aparece en el sandbox.
