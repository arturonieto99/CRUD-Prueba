<?php
// Para debug (muestra errores mientras desarrollas)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php';
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'create':
        $nombre = $conn->real_escape_string($_POST['nombre']);
        $celular = $conn->real_escape_string($_POST['celular']);
        $correo = $conn->real_escape_string($_POST['correo']);
        $genero = $conn->real_escape_string($_POST['genero']);
        $pais = $conn->real_escape_string($_POST['pais']);
        $ciudad = $conn->real_escape_string($_POST['ciudad']);
        $conn->query("INSERT INTO personas (nombre_completo, celular, correo, genero, pais, ciudad)
                      VALUES ('$nombre', '$celular', '$correo', '$genero', '$pais', '$ciudad')");
        echo "Registro guardado exitosamente.";
        break;

    case 'read':
        $result = $conn->query("SELECT * FROM personas ORDER BY id DESC");
        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode($data);
        break;

    case 'update':
        $id = (int)$_POST['id'];
        $nombre = $conn->real_escape_string($_POST['nombre']);
        $celular = $conn->real_escape_string($_POST['celular']);
        $correo = $conn->real_escape_string($_POST['correo']);
        $genero = $conn->real_escape_string($_POST['genero']);
        $pais = $conn->real_escape_string($_POST['pais']);
        $ciudad = $conn->real_escape_string($_POST['ciudad']);
        $conn->query("UPDATE personas SET 
                      nombre_completo='$nombre', celular='$celular', correo='$correo',
                      genero='$genero', pais='$pais', ciudad='$ciudad' WHERE id=$id");
        echo "Registro actualizado.";
        break;

    case 'delete':
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM personas WHERE id=$id");
        echo "Registro eliminado.";
        break;

    default:
        echo "Acción no válida.";
        break;
}
?>