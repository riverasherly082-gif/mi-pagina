<?php
include("conexion.php");


if (isset($_GET['eliminar'])) {
  $id = $_GET['eliminar'];
  $sql = "DELETE FROM calificaciones WHERE id_calificacion = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $id);
  $stmt->execute();
  echo "<script>alert('Calificación eliminada'); window.location='calificaciones_listar.php';</script>";
}

$result = $conn->query("SELECT * FROM calificaciones ORDER BY id_calificacion DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista Calificaciones</title>

</head>
<body>
  <header class="header">
    <nav class="nav">
      <a href="indexca.php">Inicio</a>
      <a href="calificaciones_insertar.php">Insertar Calificación</a>
    </nav>
  </header>

  <main class="contenido">
    <h2> Calificaciones </h2>

    <table>
      <tr>
        <th>ID</th>
        <th>ID Alumno</th>
        <th>Nombre Alumno</th>
        <th>Materia</th>
        <th>Docente</th>
        <th>Calificación</th>
        <th>Periodo</th>
        <th>Acciones</th>
      </tr>

      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id_calificacion'] ?></td>
        <td><?= $row['id_alumno'] ?></td>
        <td><?= $row['nombre_alumno'] ?></td>
        <td><?= $row['materia'] ?></td>
        <td><?= $row['nombre_docente'] ?></td>
        <td><?= $row['calificacion'] ?></td>
        <td><?= $row['periodo'] ?></td>
        <td>
          <a href="calificaciones_editar.php?id=<?= $row['id_calificacion'] ?>" class="btn btn-edit">Editar</a>
          <a href="calificaciones_listar.php?eliminar=<?= $row['id_calificacion'] ?>" class="btn btn-delete" onclick="return confirm('¿Eliminar esta calificación?');">Eliminar</a>
        </td>
      </tr>
      <?php } ?>
    </table>

    <br>
    <a href="calificaciones_insertar.php" class="btn btn-insert"> Nueva Calificación</a>
  </main>

  <footer class="footer">
  
  </footer>
</body>
<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background-color: #f2f4f8;
  color: #333;
  padding: 30px;
}

h2 {
  color: #2c3e50;
  font-size: 24px;
  border-bottom: 2px solid #34495e;
  padding-bottom: 10px;
  margin-bottom: 20px;
}

a {
  color: #0066cc;
  text-decoration: none;
  font-weight: bold;
}

a:hover {
  text-decoration: underline;
}

table {
  width: 100%;
  border-collapse: collapse;
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

th {
  background-color: #2c3e50;
  color: #fff;
  padding: 12px;
  text-align: left;
  font-size: 15px;
}

td {
  padding: 12px;
  border-bottom: 1px solid #ddd;
}

tr:hover {
  background-color: #f9f9f9;
}

.actions a {
  margin-right: 10px;
  padding: 6px 12px;
  border-radius: 4px;
  font-size: 14px;
}

.edit {
  background-color: #27ae60;
  color: white;
}

.delete {
  background-color: #c0392b;
  color: white;
}

.edit:hover,
.delete:hover {
  opacity: 0.85;
}

.button-new {
  display: inline-block;
  margin-top: 20px;
  background-color: #2c3e50;
  color: #fff;
  padding: 10px 20px;
  border-radius: 6px;
  font-size: 14px;
}

.button-new:hover {
  background-color: #1a252f;
}


</style>