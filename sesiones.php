
<?php 

session_start();

define("USUARIO", "Alejandro");
define("CONTRASEÑA", "1234");

$usuario = "";
$contras = "";
$msg = "";

if(isset($_GET["usuario"]) && isset($_GET["contrasena"])){
    $usuario = $_GET["usuario"];
    $contras = $_GET["contrasena"];

    if($usuario == USUARIO && $contras == CONTRASEÑA){
        $_SESSION["usuario"] = $usuario;
        $_SESSION["fecha"] = date("Y-m-d H:i:s");
        require_once("Bienvenida.php");
        exit();
    }else{
        $msg = "ERROR: Usuario o Contraseña incorrectos";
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

    <h1>LOGIN</h1>

    <form action="">

        <label for="">Usuario:
            <input type="text" name="usuario">
        </label>
            <br><br>
        <label for="">Contraseña: 
            <input type="text" name="contrasena">
        </label>
        <br><br>
        <button type="submit" name="entrar">INICIO DE SESION</button>
        

    </form>

    <p><strong><?= $msg ?></strong></p>


</body>
</html>