<?php

session_start();



if(!isset($_SESSION["respuestas"])){
    $_SESSION["respuestas"] = ["madrid","42","azul","rubius","roma"];
    $_SESSION["puntuaje"] = 0;
    
}


$msg = "";

if (isset($_POST["enviar"])) {
    
   

  if(isset($_POST["resp1"]) && isset($_POST["resp2"]) && isset($_POST["resp3"]) &&isset($_POST["resp4"]) &&isset($_POST["resp5"])){

    $puntaje_actual = 0;

    if (strtolower(trim($_POST["resp1"])) == $_SESSION["respuestas"][0]){
        $puntaje_actual++;
    }

    if (strtolower(trim($_POST["resp2"])) == $_SESSION["respuestas"][1]){ 
        $puntaje_actual++;
    }


    if (strtolower(trim($_POST["resp3"])) == $_SESSION["respuestas"][2]){
        $puntaje_actual++;
    }

    if (strtolower(trim($_POST["resp4"])) == $_SESSION["respuestas"][3]){
        $puntaje_actual++;
    }

    if (strtolower(trim($_POST["resp5"])) == $_SESSION["respuestas"][4]){
        $puntaje_actual++;
    }

    $_SESSION["puntaje"] = $puntaje_actual;
    

    $msg = "¡Quiz terminado! Tu puntaje es: {$_SESSION["puntaje"]}/5";

  }
    
}

if (isset($_POST["reiniciar"])) {
    session_unset();
    session_destroy();
    header("Location: " . $_SERVER["PHP_SELF"]);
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

    <h1>TEST1:</h1>
    <br><br>

    <form method="POST">

        <label for="">¿Cuál es la capital de España?
            <input type="text" name="resp1">
        </label>
            <br><br>
         <label for="">¿Cuánto es 7 × 6?
            <input type="text" name="resp2">
        </label>
            <br><br>
         <label for="">¿Cuál es el color del cielo en un día despejado?
            <input type="text" name="resp3">
        </label>
            <br><br>
         <label for="">¿Quién escribió El Libro Troll?
            <input type="text" name="resp4">
        </label>
            <br><br>
         <label for="">¿Cuál es la capital de Italia?
            <input type="text" name="resp5">
        </label>
        <br><br>
        <button type="submit" name="enviar">Enviar</button>
        <button type="submit" name="reiniciar">Reiniciar</button>
    </form>

        <p><?= $msg ?></p>

</body>
</html>