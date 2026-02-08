<?php
/**
 * Front Controller - Punto de entrada único
 * Gestiona el arranque de la base de datos y el despacho de rutas
 */

// 1. Inicialización del sistema y Base de Datos
require_once __DIR__ . '/../framework/Database.php';
$db = new Database(); // Instancia global para ser usada en los controladores

// 2. Carga del mapa de rutas
$routes = require __DIR__ . '/../routes/web.php';

// 3. Captura de la ruta solicitada
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptName = $_SERVER['SCRIPT_NAME']; // Ej: /U3Prac3_ElianZambrano/.../public/index.php

/**
 * Lógica de Limpieza de Ruta:
 * Eliminamos la parte física de la URL (carpetas y nombre de archivo index.php)
 * para quedarnos solo con la ruta virtual que entiende nuestro sistema.
 */
if (strpos($requestUri, $scriptName) === 0) {
    // Caso: localhost/proyecto/public/index.php/ruta
    $path = substr($requestUri, strlen($scriptName));
} else {
    // Caso: localhost/proyecto/public/ruta (si usas .htaccess)
    $path = str_replace(dirname($scriptName), '', $requestUri);
}

// 4. Normalización de la ruta raíz y limpieza de barras adicionales
$path = '/' . trim($path, '/');
if ($path === '//') { $path = '/'; }

/**
 * 5. Despacho de la ruta (Routing)
 * Buscamos la coincidencia en el arreglo definido en routes/web.php
 */
$route = $routes[$path] ?? null;

if ($route) {
    // Se carga el controlador correspondiente (Operación CRUD o Navegación)
    require_once __DIR__ . '/../' . $route;
} else {
    // Manejo de error 404 personalizado para depuración
    http_response_code(404);
    echo "<div style='font-family:sans-serif; padding:20px; border:1px solid #ccc; border-radius:10px; max-width:600px; margin:50px auto;'>";
    echo "<h1 style='color:#e11d48;'>404 - Ruta no encontrada</h1>";
    echo "<p>El sistema no pudo encontrar el controlador para: <strong>\"" . htmlspecialchars($path) . "\"</strong></p>";
    echo "<hr><p style='font-size:12px; color:#666;'>Verifica que esta ruta esté registrada en <code>routes/web.php</code></p>";
    echo "</div>";
}