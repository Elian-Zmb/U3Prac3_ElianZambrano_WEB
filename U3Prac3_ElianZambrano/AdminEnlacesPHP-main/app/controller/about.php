<?php
/**
 * Controlador de la sección 'Acerca de'
 * Define metadatos y carga la plantilla de presentación
 */

// Definición del título de la página para la pestaña del navegador y el header
$title = "Sobre el Desarrollador";

// Carga de la vista correspondiente
// Se utiliza __DIR__ para garantizar que la ruta sea relativa al controlador actual
require_once __DIR__ . '/../../resources/about.template.php';