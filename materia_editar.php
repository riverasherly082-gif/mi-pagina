<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=escuela", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM materia WHERE id_materia = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $materia = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Materia</title>
</head>
<body>

<h2>Editar Materia</h2>

<form action="materia_actualizar.php" method="POST">
    <input type="hidden" name="id_materia" value="<?= $materia['id_materia'] ?>">

    <label>Nombre de la materia:</label>
    <input type="text" name="nombre_materia" value="<?= $materia['nombre_materia'] ?>" required><br><br>

    <label>Créditos:</label>
    <input type="number" name="creditos" value="<?= $materia['creditos'] ?>" required><br><br>

    <label>Horas por semana:</label>
    <input type="number" name="horas_semana" value="<?= $materia['horas_semana'] ?>" required><br><br>

    <button type="submit">Actualizar</button>
</form>

</body>
</html>