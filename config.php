<?php
// Archivo de configuración general (config.php)

// Constante BASE_URL para definir el dominio del sitio
define('BASE_URL', 'https://segundaradio.42web.io/'); // Reemplaza 'https://example.com' con el dominio final de producción

// Ruta absoluta interna para acceder a radios.json
define('RUTA_RADIOS_JSON', __DIR__ . '/radios.json');

// Configuración para ocultar errores PHP en pantalla (display_errors = 0)
ini_set('display_errors', 0);
ini_set('error_reporting', E_ALL);

// Opcional: Registrar los errores en un archivo para depuración
// error_log(sys_get_temp_dir() . '/php_errors.log');
?>