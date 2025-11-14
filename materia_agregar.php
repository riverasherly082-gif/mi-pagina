<!DOCTYPE html>
<html>
<head>
    <title>Agregar Materia</title>
</head>
<body>

<h2>Agregar Materia</h2>

<form action="materia_insertar.php" method="POST">
    <label>Nombre de la materia:</label>
    <input type="text" name="nombre_materia" required><br><br>

    <label>Créditos:</label>
    <input type="number" name="creditos" required><br><br>

    <label>Horas por semana:</label>
    <input type="number" name="horas_semana" required><br><br>

    <button type="submit">Guardar</button>
</form>

</body>
</html>
 <a href="materia.html">Inicio</a>
<style>
body{
    background: linear-gradient(135deg, #f8a4a4ff, #89b3ebff);
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 40px;
    animation: fadeIn 0.8s ease;
}

/* Animación suave */
@keyframes fadeIn{
    from { opacity: 0; transform: translateY(15px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Título */
h1{
    color: #3a3a3a;
    font-weight: 600;
    margin-bottom: 25px;
    text-shadow: 0 2px 6px rgba(0,0,0,0.12);
}

/* Contenedor del formulario */
.form-box{
    background: #e93e3edd;
    width: 450px;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    animation: floatBox 3s ease-in-out infinite alternate;
}

/* Flotar suavemente */
@keyframes floatBox {
    from { transform: translateY(0); }
    to   { transform: translateY(-6px); }
}

/* Labels */
label{
    font-weight: 600;
    color: #555;
    display: block;
    margin-top: 12px;
}

/* Inputs */
input[type="text"],
input[type="number"]{
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: 2px solid #063695ff;
    background: #8be7caff;
    font-size: 15px;
    margin-top: 5px;
    transition: 0.25s;
}

input:focus{
    border-color: #8fb3ff;
    box-shadow: 0 0 10px rgba(130,160,255,0.4);
    outline: none;
}

/* Botón principal */
button{
    width: 100%;
    margin-top: 25px;
    padding: 12px;
    font-size: 17px;
    font-weight: 600;
    border: none;
    border-radius: 15px;
    cursor: pointer;
    background: linear-gradient(135deg, #b7d6ff, #94c3ff);
    color: #2c2c2c;
    box-shadow: 0 8px 15px rgba(120,160,255,0.3);
    transition: .3s;
    position: relative;
    overfl
</style>