<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_alumno = $_POST['id_alumno'];
  $nombre_alumno = $_POST['nombre_alumno'];
  $materia = $_POST['materia'];
  $nombre_docente = $_POST['nombre_docente'];
  $calificacion = $_POST['calificacion'];
  $periodo = $_POST['periodo'];

  $sql = "INSERT INTO calificaciones (id_alumno, nombre_alumno, materia, nombre_docente, calificacion, periodo)
          VALUES (?, ?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ssssds", $id_alumno, $nombre_alumno, $materia, $nombre_docente, $calificacion, $periodo);

  if ($stmt->execute()) {
    echo "<script>alert('tu calificación fue guardada correctamente'); window.location='calificaciones_listar.php';</script>";
  } else {
    echo "<script>alert(' Error al  la calificación: " . $stmt->error . "');</script>";
  }

  $stmt->close();
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Insertar Calificación</title>
  <link rel="stylesheet" href="ci.css">
</head>
<body>
  <header class="header">
    <nav class="nav">
      <a href="indexca.php">Inicio</a>
      <a href="alumnos_listar.php">Alumnos</a>
      <a href="docentes_listar.php">Docentes</a>
      <a href="calificaciones_listar.php" class="active">Calificaciones</a>
    </nav>
  </header>

  <main class="contenido">
    <h2> Insertar Calificación</h2>

    <form method="post" class="formulario">
      <label>ID del Alumno:</label>
      <input type="text" name="id_alumno" required>

      <label>Nombre del Alumno:</label>
      <input type="text" name="nombre_alumno" required>

      <label>Materia:</label>
      <input type="text" name="materia" required>

      <label>Nombre del Docente:</label>
      <input type="text" name="nombre_docente" required>

      <label>Calificación:</label>
      <input type="number" name="calificacion" step="0.01" min="0" max="10" required>

      <label>Periodo:</label>
      <input type="text" name="periodo" required>

      <input type="submit" value="Guardar" class="btn btn-insert">
      <a href="calificaciones_listar.php" class="btn btn-list">Ver Calificaciones</a>
    </form>
  </main>

  <footer class="footer">
  </footer>
</body>
</html>

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background: #ff64c1ff;
  color: #2c3e50;
  margin: 0;
  padding: 30px;
}

h2 {
  color: #2c3e50;
  border-bottom: 2px solid #34495e;
  padding-bottom: 10px;
  margin-bottom: 25px;
}

a {
  color: #2980b9;
  text-decoration: none;
  font-weight: bold;
}

a:hover {
  color: #1a5276;
  text-decoration: underline;
}

table {
  width: 100%;
  border-collapse: collapse;
  background-color: #9abbecff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

th, td {
  padding: 14px 20px;
  text-align: left;
  border-bottom: 1px solid #ccc;
}

th {
  background-color: #34495e;
  color: white;
  font-weight: bold;
}

tr:hover {
  background-color: #7fc0ebff;
}

.actions a {
  margin-right: 10px;
  padding: 5px 10px;
  border-radius: 4px;
}

.actions a.edit {
  background-color: #3498db;
  color: white;
}

.actions a.delete {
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
  background: #2c3e50;
  color: white;
  border-radius: 6px;
  font-weight: bold;
  text-align: center;
}

.button-new:hover {
  background: #1a252f;
}

 </style>