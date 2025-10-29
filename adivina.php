<?php

if(!isset($_COOKIE["numero_correcto"])){
    $num_correcto = random_int(1,20);
    setcookie("numero_correcto",$num_correcto,time()+7*24*3600);
}else{
    $num_correcto = $_COOKIE["numero_correcto"];
}

if (isset($_COOKIE["veces"])) {
    $veces = ($_COOKIE["veces"]);
} else {
    $veces = 0;
}

$msg = "";
$numero = "";

if (isset($_POST["reiniciar"])) {
    setcookie("numero_correcto", random_int(1, 20), time() + 7 * 24 * 3600);
    setcookie("veces", 0, time() + 7 * 24 * 3600);
    setcookie("numero", "", time() - 3600);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST["numero"])){

    $numero = $_POST["numero"];
    
    setcookie("numero",$numero,time()+7*24*3600);

    $veces++;

    setcookie("veces",$veces,time()+7*24*3600);

    if($numero < $num_correcto){
        $msg = "Te estas acercando";
    }elseif($numero > $num_correcto){
        $msg = "Te estas pasando";
    }else{
        $msg = "¡Correcto! El número era $num_correcto.";
        setcookie("numero_correcto",random_int(1,20),time()+7*24*3600);
        setcookie("veces", 0, time() + 7 * 24 * 3600);
    }

    if ($veces >= 5 && $numero != $num_correcto) {
        $msg = "Has perdido. El número era $num_correcto.";
        setcookie("numero_correcto", random_int(1, 20), time() + 7 * 24 * 3600);
        setcookie("veces", 0, time() + 7 * 24 * 3600);
    }


}else{
    if(isset($_COOKIE["numero"])){

        $numero = $_COOKIE["numero"];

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
    <form method="POST">
        <h1>Advina el numero</h1>
        <br>
        <label for="">Introduce un numero: 
            <input type="number" name="numero" value= "<?= $numero ?>" min="1" max="20" >
            <input type="submit" value="Probar">
        </label>
    </form>

    <p><strong><?= $msg ?></strong></p>
    <p>Intentos realizados: <?= $veces ?>/5</p>

    <hr>
    <form method="POST" action="">
        <input type="hidden" name="reiniciar" value="1">
        <button type="submit" name="reset">Reiniciar juego</button>
    </form>
</body>
</html>