<?php


    $edad = "";
    $genero = "";
    $deportes_array = [];

    if(isset($_POST["orden"]) && $_POST["orden"] == "Eliminar"){
    
        setcookie("edad","",time() - 3600);
        setcookie("genero","",time() - 3600);
        setcookie("deportes", "", time() - 3600);

        $edad = "";
        $genero = "";
        $deportes_array = [];
        
    }else{
        if (isset($_POST["edad"])){
            $edad = $_POST["edad"];
            setcookie("edad",$edad,time()+ 7*24*60*3600);
        }else{
            if (isset($_COOKIE["edad"])){
                $edad = $_COOKIE["edad"];
            }
        }


        if (isset($_POST["genero"])){
            $genero = $_POST["genero"];
            setcookie("genero",$genero,time() + 7*24*60*3600);
        }else{
            if (isset($_COOKIE["genero"])){
                $genero = $_COOKIE["genero"];
            }
        }

        if (isset($_POST["deportes"])){
            $deportes_array = $_POST["deportes"];
            $deportes_string = implode(",", $deportes_array);
            setcookie("deportes", $deportes_string, time() + 7 * 24 * 60 * 60);
        }else{
            if (isset($_COOKIE["deportes"])) {
                $deportes_array = explode(",", $_COOKIE["deportes"]);
            }
        }


    }

?>






<html>
<head>
<meta charset="UTF-8">
<link href="default.css"rel="stylesheet"type="text/css"/>
</head>
<body>
<div id="container"style="width: 380px;">
<div id="header">
     <h1>SUS DATOS ALMACENADOS</h1>
</div>

<div id="content">
<fieldset>
<form method="post">
<label>Edad</label><input type="number"name="edad"value="<?= $edad  ?>"><br>
Género :<br>
        <label>Mujer </label>
        <input type="radio"name="genero"value="Mujer" <?=($genero == "Mujer") ? "checked" : ""?>  >
        <label>Hombre</label>
        <input type="radio"name="genero"value="Hombre" <?=($genero == "Hombre") ? "checked" : ""?> >
        <br>
<label>Deportes</label><br>
        <select name="deportes[]"multiple="multiple"size="3">
     <option value="Futbol" <?= in_array("Futbol", $deportes_array) ? "selected" : "" ?>    >Futbol</option>
     <option value="Tenis" <?= in_array("Tenis", $deportes_array) ? "selected" : "" ?>     >Tenis</option>
     <option value="Ciclismo" <?= in_array("Ciclismo", $deportes_array) ? "selected" : "" ?>  >Ciclismo</option>
     <option value="Otro"   <?= in_array("Otro", $deportes_array) ? "selected" : "" ?>    >Otro</option>
    </select>
    <br>
    <button name="orden"value="Confirmar">Almacenar valores </button>
    <button name="orden"value="Eliminar">Eliminar valores </button>
</form>
</fieldset>
</div>
</div>
</body>
</html>
