
<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Sistema gestión</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #e0f7fa, #fce4ec);
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #00796b;
            color: white;
            padding: 25px;
            text-align: center;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        nav a {
            margin-right: 20px;
            text-decoration: none;
            padding: 10px 18px;
            background-color: #0288d1;
            color: white;
            border-radius: 8px;
            transition: background 0.3s;
        }

        nav a:hover {
            background-color: #01579b;
        }

        ul {
            list-style: none;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        li {
            background: #f1f1f1;
            padding: 15px;
            border-radius: 8px;
            flex: 1 1 auto;
            min-width: 300px;
        }

        li a {
            text-decoration: none;
            color: #0288d1;
            font-weight: bold;
        }

        .btn-list {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 20px;
            background-color: #8e24aa;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn-list:hover {
            background-color: #6a1b9a;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Calificación</h1>
        <h2>¡Hola!</h2>
    </div>

    <div class="container">
        <nav>
            <a href="calificaciones_insertar.php">Insertar calificación</a>
        </nav>

        <ul>
            <li> <a href="docentes_insertar.php">Insertar</a></li>
            <li> <a href="calificaciones_listar.php">Listas</a></li>
        </ul>

        <a href="menu.html" class="btn-list">Volver al menú</a>
    </div>

</body>
</html>