<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=escuela", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->query("SELECT * FROM materia");
    $materias = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Materias</title>
</head>
<body>

<h2>Lista de Materias</h2>

<a href="materia_agregar.php">Agregar nueva materia</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Créditos</th>
        <th>Horas por semana</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($materias as $m): ?>
    <tr>
        <td><?= $m['id_materia'] ?></td>
        <td><?= $m['nombre_materia'] ?></td>
        <td><?= $m['creditos'] ?></td>
        <td><?= $m['horas_semana'] ?></td>
        <td>
            <a href="materia_editar.php?id=<?= $m['id_materia'] ?>">Editar</a> |
            <a href="materia_eliminar.php?id=<?= $m['id_materia'] ?>" 
               onclick="return confirm('¿Seguro que deseas eliminar esta materia?')">Eliminar</a>
              
        </td>
    </tr>
     
    <?php endforeach; ?>

</table>
  <a href="materia.html">Inicio</a>
</body>
</html>
<style>/* Fuente bonita */


body{
    background: linear-gradient(135deg, #f13333ff, #7a1a90ff);
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 40px;
    animation: fadeIn 0.8s ease;
}

/* Animación */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

h1{
    color: #3a3a3a;
    text-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

/* Enlace superior */
a.add-link{
    font-weight: 600;
    color: #5b8cff;
    text-decoration: none;
    background: #dfeaff;
    padding: 8px 15px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(100,140,255,0.2);
    transition: .3s;
    display: inline-block;
}

a.add-link:hover{
    background: #bcd1ff;
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(120,160,255,0.25);
}

/* Tabla */
table{
    margin-top: 25px;
    border-collapse: separate;
    border-spacing: 0;
    width: 550px;
    background: #ffffffcc;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    animation: floatTable 2.5s ease-in-out infinite alternate;
}

/* Movimiento de la tabla (flotar suavemente) */
@keyframes floatTable{
    from { transform: translateY(0); }
    to   { transform: translateY(-4px); }
}

th
    background: #bcd7ff;
    color: #333;
    padding: 12px;
    font-weight: 600;
</style>