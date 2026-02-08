<?php
/**
 * Controlador de Edición de Enlaces
 */

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: ' . $_SERVER['SCRIPT_NAME'] . '/links');
    exit;
}

// Consultar el enlace específico
$link = $db->query("SELECT * FROM links WHERE id = :id", ['id' => $id])->fetch();

if (!$link) {
    die("Error: El recurso solicitado no existe en la base de datos.");
}

$title = "Editar Enlace";

/**
 * CORRECCIÓN DE RUTA: 
 * Verificamos que el archivo existe antes de requerirlo.
 * Asegúrate de que el archivo se llame exactamente 'links-edit.template.php' 
 * (todo en minúsculas y con guion) dentro de la carpeta 'resources'.
 */
$templatePath = realpath(__DIR__ . '/../../resources/links-edit.template.php');

if ($templatePath && file_exists($templatePath)) {
    require_once $templatePath;
} else {
    die("Error Crítico: No se encontró la plantilla en: resources/links-edit.template.php. 
         Verifica que el nombre del archivo sea exacto.");
}