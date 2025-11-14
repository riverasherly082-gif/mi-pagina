<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_docente = $_POST['id_docente'];
  $nombre = $_POST['nombre'];
  $edad = $_POST['edad'];
  $materia = $_POST['materia'];
  $correo = $_POST['correo'];
  $telefono = $_POST['telefono'];

  $sql = "INSERT INTO docentes (id_docente, nombre, edad, materia, correo, telefono)
          VALUES (?, ?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ssisss", $id_docente, $nombre, $edad, $materia, $correo, $telefono);

  if ($stmt->execute()) {
    echo "<script>alert('Docente insertado correctamente'); window.location='docentes_listar.php';</script>";
  } else {
    echo "<script>alert('Error al insertar: " . $stmt->error . "');</script>";
  }

  $stmt->close();
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Insertar Docente</title>
  
</head>
<body>
  <header class="header">
    <nav class="nav">
      <a href="indexd.php">Inicio</a>
      <a href="alumnos_listar.php">Alumnos</a>
      <a href="docentes_listar.php">Docentes</a>
    </nav>
  </header>

  <main class="contenido">
    <h2> Nuevo docente</h2>

    <form action="docentes_insertar.php" method="post" class="formulario">
      <label>ID Docente:</label>
      <input type="text" name="id_docente" required>

      <label>Nombre completo:</label>
      <input type="text" name="nombre" required>

      <label>Edad:</label>
      <input type="number" name="edad" required>

      <label>Materia que imparte:</label>
      <input type="text" name="materia" required>

      <label>Correo electrónico:</label>
      <input type="email" name="correo" required>

      <label>Teléfono:</label>
      <input type="text" name="telefono" required>

      <input type="submit" value="Guardar" class="btn btn-insert">
      <a href="docentes_listar.php" class="btn btn-list">Ver  docentes</a>
    </form>
  </main>

  <footer class="footer">
  </footer>
</body>
</html>

<style>

cursor: pointer;
    margin-top: 10px;
  }

  input[type="submit"]:hover {
    background-color: #d81b60;
  }

  a {
    color: #6a1b9a;
    text-decoration: none;
  }

  a:hover {
    text-decoration: underline;
  }



  body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #fce4ec, #f3e5f5);
    margin: 0;
    padding: 40px;
  }

  h2 {
    color: #880e4f;
    text-align: center;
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
    color: #ad1457;
    transition: 0.3s;
  }

  nav a:hover {
    color: #6a1b9a;
  }

  form {
    max-width: 900px;
    margin: auto;
    background-color: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 15px #ccc;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
  }

  label {
    font-weight: bold;
    color: #4a148c;
  }

  input[type="text"], input[type="email"] {
    width: 90%;
    padding: 6px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }

  .full-width {
    grid-column: span 2;
    text-align: center;
  }

  input[type="submit"] {
    background-color: #ec407a;
    color: white;
    padding: 10px 20px;
    border: none;
    font-weight: bold;
    border-radius: 5px;