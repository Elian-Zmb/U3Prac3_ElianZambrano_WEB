<?php
/**
 * Controlador para la Creación de Enlaces
 * Gestiona la validación y persistencia de nuevos recursos (Operación CREATE)
 */

$title = "Registrar Nuevo Recurso";
$errors = [];

// Procesamiento exclusivo para peticiones POST (Criterio 2.B del Foro)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputTitle = $_POST['title'] ?? '';
    $url = $_POST['url'] ?? '';
    $description = $_POST['description'] ?? '';

    // Validaciones de Integridad de Datos
    if (empty($inputTitle)) {
        $errors[] = "El título es obligatorio.";
    }
    
    if (empty($url)) {
        $errors[] = "La URL es obligatoria.";
    } elseif (!filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = "El formato de la URL no es válido.";
    }

    if (empty($description)) {
        $errors[] = "La descripción es obligatoria.";
    }

    // Si no hay errores, se procede con la inserción (Criterio CRUD: Create)
    if (empty($errors)) {
        $db->query('INSERT INTO links (title, url, description) VALUES (:title, :url, :description)', [
            'title'       => $inputTitle,
            'url'         => $url,
            'description' => $description
        ]);

        // Redirección al listado principal tras éxito
        header('Location: /links');
        exit;
    }
}

// Carga de la plantilla del formulario
require_once __DIR__ . '/../../resources/links-create.template.php';