<?php
// Ejemplo de lógica en links-delete.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    if ($id) {
        $db->query("DELETE FROM links WHERE id = :id", ['id' => $id]);
    }
}
// Redirección de vuelta a la lista usando la ruta dinámica
header('Location: ' . $_SERVER['SCRIPT_NAME'] . '/links');
exit;