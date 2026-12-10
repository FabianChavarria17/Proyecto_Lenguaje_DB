# Sistema de Gestión de Ferretería

Proyecto del curso SC-504 Lenguajes de Bases de Datos – Grupo 7.

## Descripción

Aplicación web para administrar las operaciones de una ferretería, incluyendo productos, clientes, proveedores, ventas y compras.

## Tecnologías utilizadas

- PHP 8
- Oracle Autonomous Database
- Oracle Instant Client
- Extensión OCI8
- HTML, CSS y JavaScript
- Git y GitHub

## Requisitos

- PHP 8 o compatible.
- Extensión OCI8 habilitada.
- Oracle Instant Client de 64 bits.
- Wallet de Oracle Autonomous Database.
- Acceso a la base de datos del proyecto.

## Configuración de Oracle

1. Instalar Oracle Instant Client.
2. Agregar la ruta de Instant Client a la variable de entorno PATH.
3. Habilitar OCI8 en el archivo php.ini.
4. Descomprimir los archivos del wallet en la carpeta network/admin de Instant Client.
5. Verificar que sqlnet.ora apunte a la ubicación correspondiente.
6. Configurar las credenciales y el servicio de Oracle en config/config.php.

### Parámetros de conexión

El archivo config/config.php contiene los siguientes parámetros:

- DEMO_MODE: determina si se utilizan datos de demostración o la base de datos Oracle.
- DB_USER: usuario de conexión.
- DB_PASS: contraseña del usuario.
- DB_CONN: servicio Oracle definido en el wallet.
- DB_SCHEMA: esquema utilizado por la aplicación.

**Importante:** No publicar el wallet, contraseñas ni credenciales en GitHub.

## Ejecución del proyecto

Desde la carpeta raíz del proyecto, iniciar el servidor de desarrollo PHP:

```bash
php -S localhost:8000
```

Después, abrir en el navegador:

http://localhost:8000

## Módulos del sistema

- Inicio: panel principal.
- Productos: administración y consulta de productos.
- Clientes: registro y consulta de clientes.
- Proveedores: registro y consulta de proveedores.
- Ventas: registro e historial de ventas.
- Compras: registro e historial de compras.

## Base de datos

La aplicación utiliza Oracle Autonomous Database y procedimientos almacenados para realizar operaciones de inserción y gestión de transacciones.

La conexión PHP se implementa mediante OCI8.

---
Proyecto académico – SC-504 Lenguajes de Bases de Datos – Grupo 7.
