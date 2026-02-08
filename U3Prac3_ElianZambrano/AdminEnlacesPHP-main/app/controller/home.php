<?php
$title = "Inicio - DevArchive";

// Cambiamos 'posts' por 'links' que es la tabla que sí existe
$posts = $db->query('SELECT * FROM links ORDER BY id DESC LIMIT 6')->fetchAll();

require_once __DIR__ . '/../../resources/home.template.php';