<?php
/**
 * Controlador de Gestión de Enlaces
 * Implementa la operación READ del ciclo CRUD recuperando datos de la BD
 */

// Título de la página
$title = "Gestión de Recursos Técnicos";

/**
 * Consulta a la base de datos para obtener todos los enlaces registrados
 * Se utiliza el método query de la clase Database.
 */
$todosLosEnlaces = $db->query("SELECT * FROM links ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

/**
 * Lógica de Categorización:
 * Para mantener la compatibilidad con la vista de la Tarea 1 y 2,
 * agrupamos los resultados de la base de datos en un arreglo bidimensional.
 */
$enlacesCategorizados = [];

if (!empty($todosLosEnlaces)) {
    foreach ($todosLosEnlaces as $enlace) {
        // En un entorno CRUD real, podrías tener una columna 'category' en tu tabla.
        // Aquí agrupamos por defecto o bajo una categoría general si no existe.
        $categoria = $enlace['category'] ?? "Recursos Registrados";
        $enlacesCategorizados[$categoria][] = $enlace;
    }
}

// Carga de la plantilla para visualizar los datos dinámicos
require_once __DIR__ . "/../../resources/links.template.php";