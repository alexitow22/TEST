
<?php

if(isset($_POST["quitarcookie"])){

    setcookie("visita","",time()-3600);
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;

}






$visita = 0;

if(isset($_COOKIE["visita"])){
    $visita = $_COOKIE["visita"] + 1;
}else{
    $visita = 1;
}

setcookie("visita",$visita,time()+7*24*60*3600);

$msg = "";

if($visita == 1){
    $msg = "Bienvenido por primera vez";
}else{
    $msg = "Cookie: " . $visita;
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

    <p><?=$msg?></p>

    <form method="POST">
        
        <button  type="submit" name="quitarcookie">Borrar datos</button>

    </form>
    
</body>
</html>