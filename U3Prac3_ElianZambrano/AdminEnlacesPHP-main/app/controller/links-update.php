<?php
/**
 * Controlador de Procesamiento de Actualización
 * Gestiona la persistencia de cambios para registros existentes (Operación Update)
 */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $id = $_POST['id'] ?? null;
    $inputTitle = $_POST['title'] ?? '';
    $url = $_POST['url'] ?? '';
    $description = $_POST['description'] ?? '';

    if ($id && !empty($inputTitle) && !empty($url)) {
        
        // Uso de parámetros preparados para seguridad (Criterio 3.A)
        $db->query(
            "UPDATE links SET title = :title, url = :url, description = :description WHERE id = :id",
            [
                'id'          => $id,
                'title'       => $inputTitle,
                'url'         => $url,
                'description' => $description
            ]
        );
    }
}

/**
 * REDIRECCIÓN CORREGIDA:
 * Usamos SCRIPT_NAME para asegurar que regrese a /index.php/links
 * evitando el error 404 de Apache en XAMPP.
 */
header('Location: ' . $_SERVER['SCRIPT_NAME'] . '/links');
exit;