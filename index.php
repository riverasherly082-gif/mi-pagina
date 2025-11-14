
<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión - Inicio</title>
    <style>
        body {
            font-family: 'Verdana', sans-serif;
            background: linear-gradient(to right, #d3cce3, #e9e4f0);
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #4a148c;
            color: white;
            padding: 30px 0;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }

        .container {
            max-width: 950px;
            margin: 40px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
        }

        nav a {
            display: inline-block;
            margin: 10px 10px 20px 0;
            padding: 12px 25px;
            background-color: #7b1fa2;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        nav a:hover {
            background-color: #4a0072;
        }

        ul {
          border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        nav a:hover {
            background-color: #4a0072;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            margin-bottom: 15px;
            font-size: 1.1em;
        }

        li a {
            color: #6a1b9a;
            text-decoration: none;
            font-weight: bold;
        }

        li a:hover {
            text-decoration: underline;
        }

        .btn-list {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #0097a7;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn-list:hover {
            background-color: #006064;
        }
        background-color: #7b1fa2;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        nav a:hover {
            background-color: #4a0072;
        }

        .btn-list {
            background-color: #0097a7;
            color: white;
        }

        .btn-list:hover {
            background-color: #006064;
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png" alt="Alumno">
        <div>
            
            <h1>Bienvenidos</h1>
        </div>
    </div>

    <div class="container">
   <h1>Hola</h1>
    </div>

</body>
</html>


    </style>
</head>
<body>

    <div class="header">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png" alt="Alumno">
        <div>
            <h1>Alumnos</h1>
            
        </div>
    </div>

    <div class="container">
        <nav>
            <a href="alumnos_insertar.php">Insertar Alumno</a>
            <a href="alumnos_listar.php">Listas Alumnos</a>
            <a href="menu.html" class="btn-list">Menú</a>
        </nav>
    </div>

</body>
</html>
```

<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión - Inicio</title>
    <style>
        body {
            font-family: 'Verdana', sans-serif;
            background: linear-gradient(to right, #d3cce3, #e9e4f0);
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #4a148c;
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }

        .header img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
        }

        .container {
            max-width: 950px;
            margin: 40px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
        }

        nav {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        nav a {
            padding: 12px 25px;