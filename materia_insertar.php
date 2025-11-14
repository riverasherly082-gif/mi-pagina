<?php
// Conexión con PDO
try {
    $conn = new PDO("mysql:host=localhost;dbname=escuela", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

$nombre = $_POST['nombre_materia'] ?? null;
$creditos = $_POST['creditos'] ?? null;
$horas = $_POST['horas_semana'] ?? null;

if (!$nombre || !$creditos || !$horas) {
    echo "<script>alert('Todos los campos son obligatorios'); window.history.back();</script>";
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO materia (nombre_materia, creditos, horas_semana)
                            VALUES (:nombre, :creditos, :horas)");

    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':creditos', $creditos);
    $stmt->bindParam(':horas', $horas);

    if ($stmt->execute()) {
        echo "<script>alert('Materia agregada correctamente'); 
              window.location='materia_listar.php';</script>";
    } else {
        echo "<script>alert('Error al agregar materia');</script>";
    }
     

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
 