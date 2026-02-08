<?php
/**
 * Mapa de Rutas de la Aplicación
 * Define la relación entre la URL solicitada y el controlador encargado de procesarla.
 */

return [
    // Rutas de Navegación General
    '/'              => 'app/controller/home.php',
    '/about'         => 'app/controller/about.php',
    '/post'          => 'app/controller/post.php',

    // Gestión de Enlaces (Ciclo CRUD Completo)
    '/links'         => 'app/controller/links.php',        // READ (Listado)
    '/links/create'  => 'app/controller/links-create.php', // CREATE (Formulario y Guardado)
    
    // Rutas específicas de la Tarea 3
    '/links/edit'    => 'app/controller/links-edit.php',   // UPDATE (Mostrar datos a editar)
    '/links/update'  => 'app/controller/links-update.php', // UPDATE (Procesar cambios en BD)
    '/links/delete'  => 'app/controller/links-delete.php'  // DELETE (Eliminación lógica/física)
];