<?php

require 'conexion.php';

if (!isset($_GET['id'])) {
    header("Location: alumnos_listar.php");
    exit;
}
$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM alumnos WHERE id_alumno = ?");
if (!$stmt) { die("Error prepare: " . $conn->error); }
$stmt->bind_param("s", $id);
if ($stmt->execute()) {
    echo "<script>alert('Alumno eliminado'); window.location='alumnos_listar.php';</script>";
} else {
    echo "<script>alert('Error al eliminar'); window.location='alumnos_listar.php';</script>";
}
$stmt->close();
$conn->close();
?>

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


