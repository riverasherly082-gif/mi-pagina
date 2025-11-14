
<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Sistema gestión</title>
    </head>
<body>

    <div class="header">
        <h1>Docente</h1>
        <h2>Holaaa</h2>
    </div>

    <div class="container">
        <nav>
            <a href="index.php">Inicio</a>
            <a href="docentes_insertar.php">Insertar docente</a>
            <a href="docentes_listar.php">Listas docentes</a>
            <a href="menu.html" class="btn">Menú</a>
        </nav>

        <ul>
           <li> <a href="docentes_insertar.php">Insertar</a></li>
            <li>  <a href="docentes_listar.php">Listas</a></li>
        </ul>
    </div>

</body>
</html>


    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #e0f2fe, #fce7f3);
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #6d28d9;
            color: white;
            padding: 20px;
            text-align: center;
        }

        h1, h2 {
            margin: 0;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        nav {
            margin-bottom: 20px;
        }

        nav a {
            padding: 8px 15px;
            background-color: #4f46e5;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #3730a3;
        }
        

            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
            color: #4f46e5;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            margin-bottom: 10px;
            font-size: 16px;
        }

        .btn 
        {

        }
    </style>
