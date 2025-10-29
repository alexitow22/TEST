

<?php 



if(isset($_GET["cerrar"])){
    session_unset();
    session_destroy();
    require_once("sesiones.php");

}


?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>Bienvenido: <?= $_SESSION["usuario"] ?></p>
    <br>
    <p>Hora de inicio de sesion: <?= $_SESSION["fecha"] ?></p>

    <form action="">
        <button type="submit" name="cerrar">Cerrar Sesion</button>
    </form>

</body>
</html>