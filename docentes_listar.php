<?php
include("conexion.php");

if (isset($_GET['eliminar'])) {
  $id = $_GET['eliminar'];
  $sql = "DELETE FROM docentes WHERE id_docente = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $id);
  $stmt->execute();
  echo "<script>alert('Docente eliminado correctamente'); window.location='docentes_listar.php';</script>";
}


$result = $conn->query("SELECT * FROM docentes");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listas</title>
  <link rel="stylesheet" href="ci.css">
</head>
<body>
  <header class="header">
    <nav class="nav">
      <a href="indexd.php">Inicio</a>
      <a href="docentes_insertar.php">Ingresa Docente</a>
    </nav>
  </header>

  <main class="contenido">
    <h2> Lista de Docentes</h2>

    <table>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Edad</th>
        <th>Materia</th>
        <th>Correo</th>
        <th>Teléfono</th>
        <th>Materia</th>
      </tr>

      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['id_docente'] ?></td>
        <td><?= $row['nombre'] ?></td>
        <td><?= $row['edad'] ?></td>
        <td><?= $row['materia'] ?></td>
        <td><?= $row['correo'] ?></td>
        <td><?= $row['telefono'] ?></td>
        <td>
          <a href="docentes_editar.php?id=<?= $row['id_docente'] ?>" class="btn btn-edit">Editar</a>
          <a href="docentes_listar.php?eliminar=<?= $row['id_docente'] ?>" class="btn btn-delete" onclick="return confirm('¿Eliminar este docente?');">Eliminar</a>
        </td>
      </tr>
      <?php } ?>
    </table>

    <br>
    <a href="docentes_insertar.php" class="btn btn-insert">  Nuevo Docente</a>
  </main>

  <footer class="footer">
  </footer>
</body>
</html>

<style>
  body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #50a0daff, #fce4ec);
    margin: 0;
    padding: 40px;
  }

  h2 {
    text-align: center;
    color: #1a237e;
    margin-bottom: 30px;
  }

  nav {
    text-align: center;
    margin-bottom: 20px;
  }

  nav a {
    margin: 0 15px;
    text-decoration: none;
    font-weight: bold;
    color: #0d47a1;
    transition: 0.3s;
  }

  nav a:hover {
    color: #c2185b;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 0 10px #ccc;
    border-radius: 10px;
    overflow: hidden;
  }

  th, td {
    padding: 10px 15px;
    text-align: center;
    border-bottom: 1px solid #ccc;
  }

  th {
    background-color: #1976d2;
    color: white;
  }

  tr:nth-child(even) {
    background-color: #f9f9f9;
  }

  a.btn {
    padding: 5px 10px;
    border-radius: 5px;
    color: white;
    font-weight: bold;
    text-decoration: none;
    margin: 0 5px;
  }

  .editar {
    background-color: #43a047;
  }

  .eliminar {
    background-color: #e53935;
  }

  .nuevo {

    display: inline-block;
    margin-top: 15px;
    background: #3949ab;
    color: white;
    padding: 8px 15px;
    border-radius: 5px;
    text-decoration: none;
  }

  .nuevo:hover {
    background: #1a237e;
  }
</style>
