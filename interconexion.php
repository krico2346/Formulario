<?php
include 'conexion.php';

$nombre= $_POST['nombre'];
$correo= $_POST['correo'];
$telefono= $_POST['telefono'];
$solicitud= $_POST['solicitud'];

try{


    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, telefono, solicitud) VALUES (:nombre, :correo, :telefono, :solicitud)");
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':correo', $correo);
    $stmt->bindParam(':telefono', $telefono);
    $stmt->bindParam(':solicitud', $solicitud);
    $stmt->execute();

    echo "<script>
            alert('Registro guardado correctamente');
            window.location.href='index.html';
        </script>";


}catch (PDOException $e) {
    echo "<script>
            alert('Error al guardar: " . $e->getMessage() . "');
            window.location.href='index.html';
        </script>";
}

?>