<?php
include("conexion.php");

if (!isset($_GET['id'])) {
  header("Location: calificaciones_listar.php");
  exit;
}

$id_calificacion = $_GET['id'];


$sql = "SELECT * FROM calificaciones WHERE id_calificacion = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_calificacion);
$stmt->execute();
$result = $stmt->get_result();
$cal = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_alumno = $_POST['id_alumno'];
  $nombre_alumno = $_POST['nombre_alumno'];
  $materia = $_POST['materia'];
  $nombre_docente = $_POST['nombre_docente'];
  $calificacion = $_POST['calificacion'];
  $periodo = $_POST['periodo'];

  $update = "UPDATE calificaciones SET id_alumno=?, nombre_alumno=?, materia=?, nombre_docente=?, calificacion=?, periodo=? WHERE id_calificacion=?";
  $stmt2 = $conn->prepare($update);
  $stmt2->bind_param("ssssssi", $id_alumno, $nombre_alumno, $materia, $nombre_docente, $calificacion, $periodo, $id_calificacion);
  if ($stmt2->execute()) {
    echo "<script>alert('Ya se actualizo'); window.location='calificaciones_listar.php';</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Calificación</title>
  
</head>
<body>
  <header class="header">
    <div class="logo"> Sistema de gestión</div>
    <nav class="nav">
      <a href="index.php">Inicio</a>
      <a href="calificaciones_listar.php">Calificaciones</a>
    </nav>
  </header>

  <main class="contenido">
    <h2> Editar </h2>

    <form method="post" class="formulario">
      <label>ID Alumno:</label>
      <input type="text" name="id_alumno" value="<?= $cal['id_alumno'] ?>" required>

      <label>Nombre del Alumno:</label>
      <input type="text" name="nombre_alumno" value="<?= $cal['nombre_alumno'] ?>" required>

      <label>Materia:</label>
      <input type="text" name="materia" value="<?= $cal['materia'] ?>" required>

      <label>Nombre del Docente:</label>
      <input type="text" name="nombre_docente" value="<?= $cal['nombre_docente'] ?>" required>

      <label>Calificación:</label>
      <input type="number" step="0.01" min="0" max="10" name="calificacion" value="<?= $cal['calificacion'] ?>" required>

      <label>Periodo:</label>
      <input type="text" name="periodo" value="<?= $cal['periodo'] ?>" required>

      <input type="submit" value="Guardar cambios" class="btn btn-edit">
      <a href="calificaciones_listar.php" class="btn btn-list">Cancelar</a>
    </form>
  </main>

  <footer class="footer">
  </footer>
</body>
</html>

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background-color: #9be281ff;
  color: #2c3e50;
  margin: 20px;
}

h2 {
  color: #34495e;
  border-bottom: 2px solid #2c3e50;
  padding-bottom: 8px;
  margin-bottom: 20px;
}

a {
  color: #2980b9;
  text-decoration: none;
  font-weight: bold;
}

a:hover {
  color: #1a5276;
}

table {
  width: 100%;
  border-collapse: collapse;
  background-color: white;
  border-radius: 8px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

th, td {
  padding: 12px 16px;
  text-align: left;
  border-bottom: 1px solid #761a39ff;
}

th {
  background-color: #2c3e50;
  color: white;
}

tr:hover {
  background-color: #3693d0ff;
}

.actions a {
  margin-right: 10px;
  padding: 6px 10px;
  border-radius: 4px;
}

.actions .edit {
  background-color: #3498db;
  color: white;
}

.actions .delete {
  background-color: #e74c3c;
  color: white;
}

.actions a:hover {
  opacity: 0.85;
}

.button-new {
  display: inline-block;
  margin-top: 20px;
  padding: 10px 20px;
  background-color: #2c3e50;
  color: white;
  border-radius: 6px;
  font-weight: bold;
  text-align: center;
}

.button-new:hover {
  background-color: #1a252f;
}
</style>