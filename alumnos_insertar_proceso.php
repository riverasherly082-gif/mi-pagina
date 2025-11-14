<?php

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alumno = trim($_POST['id_alumno']);
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $edad = isset($_POST['edad']) && $_POST['edad'] !== '' ? (int)$_POST['edad'] : null;
    $fecha_nacimiento = !empty($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : null;

    
    if ($id_alumno === '' || $nombre === '' || $apellidos === '') {
        echo "<script>alert('ID, nombre y apellidos son obligatorios.'); window.history.back();</script>";
        exit;
    }

    
    $stmt = $conn->prepare("INSERT INTO alumnos (id_alumno, nombre, apellidos, edad, fecha_nacimiento) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Error en preparación: " . $conn->error);
    }
    $stmt->bind_param("sssds", $id_alumno, $nombre, $apellidos, $edad, $fecha_nacimiento);
   
    if ($edad === null) {
        $stmt->bind_param("sssss", $id_alumno, $nombre, $apellidos, $edad, $fecha_nacimiento);
    }
    $stmt = $conn->prepare("INSERT INTO alumnos (id_alumno, nombre, apellidos, edad, fecha_nacimiento) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) { die("Error prepare: " . $conn->error); }
    
    if ($edad === null) {
      
        $edad_param = null;
        $stmt->bind_param("sssis", $id_alumno, $nombre, $apellidos, $edad_param, $fecha_nacimiento);
    } else {
        $stmt->bind_param("sssis", $id_alumno, $nombre, $apellidos, $edad, $fecha_nacimiento);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Alumno insertado correctamente'); window.location='alumnos_listar.php';</script>";
    } else {
        
        $err = $conn->error;
        echo "<script>alert('Error al insertar: " . addslashes($err) . "'); window.history.back();</script>";
    }
    $stmt->close();
    $conn->close();
} else {
    header("Location: alumnos_insertar.php");
    exit;
}
?>

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(to right, #dbeafe, #f3e8ff);
        margin: 0;
        padding: 0;
    }

    h2 {
        text-align: center;
        color: #4c1d95;
        margin-top: 20px;
    }

    form {
        width: 90%;
        max-width: 900px;
        margin: 30px auto;
        background: #ffffff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
        color: #333;
    }

    input[type="text"], input[type="number"], input[type="email"] {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    input[type="submit"] {
        background-color: #4f46e5;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
    }
    input[type="submit"]:hover {
        background-color: #3730a3;
    }

    a {
        margin-left: 15px;
        color: #4f46e5;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }
</style>


