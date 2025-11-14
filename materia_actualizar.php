<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=escuela", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_POST['id_materia'];
    $nombre = $_POST['nombre_materia'];
    $creditos = $_POST['creditos'];
    $horas = $_POST['horas_semana'];

    $stmt = $conn->prepare("UPDATE materia SET 
                            nombre_materia = :nombre,
                            creditos = :creditos,
                            horas_semana = :horas
                            WHERE id_materia = :id");

    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':creditos', $creditos);
    $stmt->bindParam(':horas', $horas);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        echo "<script>alert('Materia actualizada correctamente');
              window.location='materia_listar.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar');</script>";
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}