<?php
/**
 * Controlador de Detalle de Post
 * Gestiona el procesamiento de contenido editorial mediante funciones personalizadas
 */

$title = "Detalle del Artículo";

// Estructura de datos del post (Modelo de datos estático para este ejercicio)
$post = [
    'titulo'    => 'El Rol de PHP en la Organización y Procesamiento de Información Web',
    'autor'     => 'Elian Zambrano',
    'fecha'     => '2026-02-04',
    'contenido' => 'PHP es un lenguaje de programación ampliamente utilizado en el desarrollo de aplicaciones web dinámicas. A lo largo de los años se ha consolidado como una herramienta versátil que permite crear sistemas interactivos y estructurados. En este proyecto se demuestra cómo es posible organizar información utilizando arreglos asociativos, los cuales permiten almacenar datos relacionados bajo una misma estructura lógica. Además, se aplican funciones personalizadas que procesan la información antes de mostrarla en pantalla, como el formateo de datos, el conteo de palabras y la generación de etiquetas dinámicas. Esta práctica ayuda a comprender la importancia de separar la lógica del programa de la presentación visual, favoreciendo un código más ordenado, reutilizable y fácil de mantener. También permite reforzar el uso de estructuras de control y el manejo de datos en PHP, sentando bases sólidas para el desarrollo de aplicaciones web más complejas en el futuro.',
    'tags'      => ['PHP', 'Funciones', 'Arreglos', 'Desarrollo Web']
];

/**
 * Función: formatear_info_autor
 * Genera una cadena formateada con los metadatos del autor y fecha
 */
function formatear_info_autor(array $postData): string {
    return "Escrito por <span class='font-bold text-slate-800'>{$postData['autor']}</span> el " . date('d/m/Y', strtotime($postData['fecha']));
}

/**
 * Función: renderizar_tags_html
 * Transforma un arreglo de etiquetas en elementos visuales con estilos de Tailwind
 */
function renderizar_tags_html(array $tags): string {
    $html = '';
    foreach ($tags as $tag) {
        $html .= "<span class='inline-block bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-md mr-2 mb-2 font-semibold'>#{$tag}</span>";
    }
    return $html;
}

/**
 * Función: contar_palabras
 * Realiza un conteo estadístico del contenido limpiando etiquetas HTML previas
 */
function contar_palabras(string $texto): int {
    return str_word_count(strip_tags($texto));
}

// Invocación de la plantilla de visualización
require_once __DIR__ . '/../../resources/post.template.php';