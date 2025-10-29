<?php


if (!isset($_COOKIE["login"]) || $_COOKIE["login"] != "ok") {
    header("Location: login.php");
    exit;
}


if(isset($_POST["cerrar"])){
        
    setcookie("login","",time()-3600);
    header("Location: login.php");
    exit;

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

    <h1>BIENVENIDO ADMIN 💪</h1>

    <form method="POST">

        <button name="cerrar">Cerrar</button>

    </form>
</body>
</html>