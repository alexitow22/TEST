
<?php

    $msg = "";
    $usuario = "";
    $contraseña = "";

    if(isset($_POST["usuario"]) && isset($_POST["contra"])){

        $usuario = $_POST["usuario"];
        $contraseña = $_POST["contra"];

    }


    if(isset($_POST["sesion"])) {
        if($usuario == "admin" && $contraseña == "1234"){
            setcookie("login","ok",time()+60*3600);
            header("Location: panel.php");
            exit;
        } else{
        $msg = "Credenciales incorrectas ❌";
        }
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

    <h1>////// BIENVENIDO AL LOGIN //////</h1>
    <br>

    <form method="POST">

        <label for="">Usuario:
            <input type="text" name="usuario">
        </label>
            <br><br>
        <label for="">Contraseña:
            <input type="text" name="contra">
        </label>
            <br><br>
        <button type="submit" name="sesion">Iniciar Sesion</button>

    </form>

    <p><?=$msg?></p>

    
    
</body>
</html>