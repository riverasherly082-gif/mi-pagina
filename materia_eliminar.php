<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=escuela", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM materia WHERE id_materia = :id");
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        echo "<script>alert('Materia eliminada correctamente');
              window.location='materia_listar.php';</script>";
    } else {
        echo "<script>alert('Error al eliminar materia');</script>";
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}