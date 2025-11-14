<?php
include("conexion.php");

if (!isset($_GET['id'])) {
  header("Location: docentes_listar.php");
  exit;
}

$id_docente = $_GET['id'];


$sql = "SELECT * FROM docentes WHERE id_docente = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id_docente);
$stmt->execute();
$result = $stmt->get_result();
$docente = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nombre = $_POST['nombre'];
  $edad = $_POST['edad'];
  $materia = $_POST['materia'];
  $correo = $_POST['correo'];
  $telefono = $_POST['telefono'];

  $update = "UPDATE docentes SET nombre=?, edad=?, materia=?, correo=?, telefono=? WHERE id_docente=?";
  $stmt2 = $conn->prepare($update);
  $stmt2->bind_param("sissss", $nombre, $edad, $materia, $correo, $telefono, $id_docente);
  if ($stmt2->execute()) {
    echo "<script>alert('Docente actualizado correctamente'); window.location='docentes_listar.php';</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Docente</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
  <header class="header">
    <div class="logo">Sistema de gestión</div>
    <nav class="nav">
      <a href="index.php">Inicio</a>
      <a href="docentes_listar.php">Docentes</a>
    </nav>
  </header>

  <main class="contenido">
    <h2>Editar Docente</h2>

    <form method="post" class="formulario">
      <label>Nombre completo:</label>
      <input type="text" name="nombre" value="<?= $docente['nombre'] ?>" required>

      <label>Edad:</label>
      <input type="number" name="edad" value="<?= $docente['edad'] ?>" required>

      <label>Materia:</label>
      <input type="text" name="materia" value="<?= $docente['materia'] ?>" required>

      <label>Correo:</label>
      <input type="email" name="correo" value="<?= $docente['correo'] ?>" required>

      <label>Teléfono:</label>
      <input type="text" name="telefono" value="<?= $docente['telefono'] ?>" required>

      <input type="submit" value="Guardar cambios" class="btn btn-edit">
      <a href="docentes_listar.php" class="btn btn-list">Cancelar</a>
    </form>
  </main>


  </footer>
</body>
</html>
<style>
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
  padding: 40px;
  color: #222;
}

h2 {
  color: #0d47a1;
  text-align: center;
  margin-bottom: 30px;
  font-weight: 700;
}

a {
  color: #1565c0;
  text-decoration: none;
  font-weight: 600;
}

a:hover {
  text-decoration: underline;
  color: #0d47a1;
}

form {
  background: white;
  max-width: 900px;
  margin: auto;
  padding: 25px 30px;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  align-items: center;
}

label {
  flex: 1 0 120px;
  font-weight: 600;
  color: #0d47a1;
}

input[type="text"],
input[type="email"],
input[type="number"] {
  flex: 2 0 200px;
  padding: 8px 12px;
  border: 2px solid #90caf9;
  border-radius: 8px;
  font-size: 14px;
  transition: border-color 0.3s;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="number"]:focus {
  border-color: #0d47a1;
  outline: none;
}

button {
  background-color: #1976d2;
  color: white;
  border: none;
  padding: 10px 22px;
  font-weight: 700;
  border-radius: 10px;
  cursor: pointer;
  transition: background-color 0.3s;
  flex: 1 0 150px;
  margin-left: 10px;
}

button:hover {
  background-color: #0d47a1;
}

</style>
