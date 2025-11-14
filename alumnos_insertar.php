<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Insertar Alumno</title>
  
</head>
<body>
  <div class="header"><h1>Insertar Alumno</h1></div>
  <div class="container">
    <nav>
      <a href="menu.html">Inicio</a>
      <a href="alumnos_insertar.php" class="active">Insertar Alumno</a>
    </nav>

    <form action="alumnos_insertar_proceso.php" method="post">
      <div class="form-row">
        <div style="flex:1; min-width:200px;">
          <label for="id_alumno">ID Alumno</label>
          <input type="text" name="id_alumno" id="id_alumno" required>
        </div>
        <div style="flex:1; min-width:200px;">
          <label for="nombre">Nombre</label>
          <input type="text" name="nombre" id="nombre" required>
        </div>
        <div style="flex:1; min-width:200px;">
          <label for="apellidos">Apellidos</label>
          <input type="text" name="apellidos" id="apellidos" required>
        </div>
      </div>

      <div class="form-row" style="margin-top:12px;">
        <div style="flex:0 0 120px;">
          <label for="edad">Edad</label>
          <input type="number" name="edad" id="edad" min="0">
        </div>
        <div style="flex:1; min-width:200px;">
          <label for="fecha_nacimiento">Fecha de nacimiento</label>
          <input type="date" name="fecha_nacimiento" id="fecha_nacimiento">
        </div>
      </div>

      <div style="margin-top:14px;">
        <input type="submit" class="btn-primary" value="Guardar">
        <a href="alumnos_listar.php" style="margin-left:8px;">Ver lista</a>
      </div>
    </form>
  </div>
</body>
</html>


<style>
.btns a:hover {
    background-color: #1565c0;
  }

  nav {
    text-align: center;
    margin-bottom: 20px;
  }

  nav a {
    margin: 0 10px;
    text-decoration: none;
    color: #2c387e;
    font-weight: bold;
  }


  body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #f1f8e9, #e3f2fd);
    margin: 0;
    padding: 20px;
  }

  h2 {
    text-align: center;
    color: #2e7d32;
  }

  form {
    max-width: 500px;
    margin: 0 auto;
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px #ccc;
  }

  label {
    display: block;
    margin: 10px 0 5px;
    font-weight: bold;
  }

  input[type="text"],
  input[type="number"],
  input[type="date"] {
    width: 100%;
    padding: 8px;
    border: 1px solid #bbb;
    border-radius: 5px;
  }

  .btns {
    display: flex;
    justify-content: space-between;
    margin-top: 15px;
  }

  .btns input[type="submit"],
  .btns a {
    background-color: #388e3c;
    color: white;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    transition: background 0.3s;
  }

  .btns a {
    background-color: #1976d2;
    text-align: center;
  }

  .btns input[type="submit"]:hover {
    background-color: #2e7d32;
  }