<?php
require 'conexion.php';

$res = $conn->query("SELECT * FROM alumnos ORDER BY nombre, apellidos");
$alumnos = [];
if ($res) {
    while ($row = $res->fetch_assoc()) $alumnos[] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Lista de Alumnos</title>
  
</head>
<body>
  <div class="header"><h1>Lista de Alumnos</h1></div>
  <div class="container">
    <nav>
      <a href="index.php">Inicio</a>
      <a href="alumnos_insertar.php">Insertar Alumno</a>
      <a href="alumnos_listar.php" class="active">Lista Alumnos</a>
    </nav>

    <table>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellidos</th>
        <th>Edad</th>
        <th>Fecha Nac.</th>
        <th>Acciones</th>
      </tr>

      <?php if (empty($alumnos)): ?>
        <tr><td colspan="6" style="text-align:center;">No hay registros.</td></tr>
      <?php else: ?>
        <?php foreach ($alumnos as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['id_alumno']) ?></td>
            <td><?= htmlspecialchars($a['nombre']) ?></td>
            <td><?= htmlspecialchars($a['apellidos']) ?></td>
            <td><?= $a['edad'] !== null ? htmlspecialchars($a['edad']) : '' ?></td>
            <td><?= $a['fecha_nacimiento'] !== null ? htmlspecialchars($a['fecha_nacimiento']) : '' ?></td>
            <td class="actions">
              <a class="edit" href="alumnos_editar.php?id=<?= urlencode($a['id_alumno']) ?>">Editar</a>
              <a class="delete" href="alumnos_eliminar.php?id=<?= urlencode($a['id_alumno']) ?>" onclick="return confirm('¿Eliminar alumno <?= addslashes($a['nombre'] . ' ' . $a['apellidos']) ?>?')">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </table>
    

  </div>
</body>
</html>

<style>
  body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #e1f5fe, #fffde7);
    padding: 30px;
    margin: 0;
  }

  h2 {
    text-align: center;
    color: #0277bd;
  }

  nav {
    text-align: center;
    margin-bottom: 20px;
  }

  nav a {
    margin: 0 10px;
    text-decoration: none;
    font-weight: bold;
    color: #1565c0;
    transition: color 0.3s;
  }

  nav a:hover {
    color: #0d47a1;
  }

  table {
    width: 90%;
    margin: auto;
    border-collapse: collapse;
    background-color: #ffffff;
    box-shadow: 0 0 10px #ccc;
  }

  th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ccc;
  }

  th {
    background-color: #0288d1;
    color: white;
  }

  tr:hover {
    background-color: #f1f8e9;
  }

  .acciones a {
    margin: 0 5px;
    text-decoration: none;
    color: #00796b;
    font-weight: bold;
  }

  .acciones a:hover {
    color: #004d40;
  }
</style>
