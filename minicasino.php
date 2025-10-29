<?php
session_start();


$espar = null;

$msg = "";

$apuesta = "";

if(isset($_POST["numero"]) && $_POST["numero"] > 0){
    $_SESSION["numero"] = (int)$_POST["numero"];
}


if(!isset($_COOKIE['visitas'])){
    setcookie('visitas', 1, time() + 30*24*60*60);
    $visitas = 1;
} else {
    $visitas = $_COOKIE['visitas'] + 1;
    setcookie('visitas', $visitas, time() + 30*24*60*60);
}



if(isset($_POST["tipo"]) && $_POST["tipo"] == "par"){

    $espar = true;
        
}elseif(isset($_POST["tipo"]) && $_POST["tipo"] == "impar"){
    $espar = false;
}



if(isset($_POST["apostar"]) && isset($_SESSION["numero"])){

    $apuesta = (int)$_POST["cantidad"];

    
    if($apuesta <= 0 || $apuesta > $_SESSION["numero"]){
        $msg = "Cantidad inválida. Tu dinero disponible es {$_SESSION['numero']}$";
    } else {
        $numero_ganador = random_int(1,10);

        if($numero_ganador % 2 == 0){
            $resultado = "PAR";
        } else {
            $resultado = "IMPAR";
        }

        if(($numero_ganador % 2 == 0 && $espar === true) || ($numero_ganador % 2 != 0 && $espar === false)){
            $_SESSION["numero"] += $apuesta;
            $msg = " Has ganado. El número fue: $numero_ganador ($resultado). Ahora tienes {$_SESSION['numero']}$";
        }else{
            $_SESSION["numero"] -= $apuesta;
            $msg = "Has perdido. El número fue: $numero_ganador ($resultado). Ahora tienes {$_SESSION['numero']}$";
}

    }



}


if(isset($_POST["abandonar"])){

    session_destroy();
    setcookie('visitas', $visitas, time() + 30*24*60*60);
    header("Location: ".$_SERVER['PHP_SELF']);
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
    <h1>BIENVENIDO AL CASINO</h1>

    <p>Esta es su <?= $visitas ?> visita</p>

    <form method="POST">
        <label>Introduce el dinero con el que vas a jugar: 
            <input type="number" name="numero" min="0">
        </label>
        <input type="submit" value="Guardar dinero">
    </form>

    <br>
    
    <p> Dinero disponible: <?= isset($_SESSION["numero"]) ? $_SESSION["numero"] : 0 ?>$</p>


    <form method="POST">
        <label for="">Introduzca el dinero con el que va a apostar: 
            <input type="number" name ="cantidad">

        </label>
        <br>
        <label><b>Tipo de apuesta :</b></label>
        <input type="radio" name="tipo" value="par" checked> Par
        <input type="radio" name="tipo" value="impar"> Impar
        <br><br>
        <input type="submit" name="apostar" value="Apostar cantidad">
        <input type="submit" name="abandonar" value="Abandonar el Casino">
        
        




    </form>

        <p><?= $msg ?></p>

</body>
</html>