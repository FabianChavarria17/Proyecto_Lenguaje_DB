<?php
/*
 * =====================================================================
 *  CONFIGURACIÓN DE CONEXIÓN - Ferretería (Grupo 7, SC-504)
 * =====================================================================
 *  La base de datos está en Oracle Autonomous Database (nube), NO en
 *  localhost. Para que PHP se conecte, cada computadora necesita:
 *
 *  1) Extensión oci8 habilitada en PHP
 *     - En C:\xampp\php\php.ini quitar el ";" de la línea:
 *         extension=oci8_19
 *     - (La extensión PHP Server de VS Code usa el php.exe de XAMPP)
 *
 *  2) Oracle Instant Client (19 o superior) instalado y en el PATH
 *     - Ej.: C:\oracle\instantclient\instantclient_23_26
 *     - Agregar esa ruta en Variables de entorno > Path
 *     - Cerrar y abrir VS Code por completo después de cambiar el PATH
 *     - Verificar en la terminal:  php -m | findstr oci   (debe salir oci8)
 *
 *  3) Wallet de la nube (Wallet_ProyectoGrupo7.zip, el mismo que usa
 *     SQL Developer con "Cartera de Cloud")
 *     - Descomprimir TODOS sus archivos (sueltos, sin subcarpeta) en:
 *         <Instant Client>\network\admin
 *     - En el sqlnet.ora debe quedar DIRECTORY="?/network/admin"
 *     - El wallet NO se sube a GitHub (contiene credenciales)
 *
 *  Errores comunes:
 *   - "La extensión oci8 no está habilitada"  -> revisar paso 1 y 2
 *   - ORA-12541 (No listener at 127.0.0.1)    -> DB_CONN apunta a localhost;
 *                                               usar el servicio de la nube
 *   - ORA-01017 (invalid username/password)   -> DB_PASS no coincide con
 *                                               la contraseña de FERRE_APP
 *   - Errores de TNS / wallet                 -> archivos del wallet mal
 *                                               ubicados (paso 3)
 * =====================================================================
 */

// true  = NO se conecta a Oracle, usa datos de ejemplo (para ver la interfaz)
// false = se conecta a Oracle con los datos de abajo
define('DEMO_MODE', false);

// Credenciales del usuario de aplicación (usuario final, NO el dueño de tablas)
// Debe ser la misma contraseña que tiene FERRE_APP en la base de la nube
define('DB_USER', 'FERRE_APP');
define('DB_PASS', 'App_Ferre2026');

// Nombre del servicio definido en el tnsnames.ora del wallet
// (es el mismo "Servicio" que aparece en la conexión de SQL Developer).
// Opciones del wallet: proyectogrupo7_high / _medium / _low / _tp / _tpurgent
define('DB_CONN', 'proyectogrupo7_high');

// Esquema dueño de las tablas (se aplica con ALTER SESSION en db.php)
define('DB_SCHEMA', 'FERRE_OWNER');

// Usuario del sistema que registra las ventas/compras (luego se reemplaza por login)
define('ID_USUARIO_ACTUAL', 1);

define('APP_NAME', 'Ferretería - Sistema Transaccional');
