<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = '';
    $alias = '';
    $edad = '';
    $armas = [];
    $magia = '';
    $subdirectorio = 'uploads';

    if(isset($_POST['nombre'])){
        $nombre = $_POST['nombre'];
    }

    if(isset($_POST['alias'])){
        $alias = $_POST['alias'];
    }

    if(isset($_POST['edad'])){
        $edad = $_POST['edad'];
    }

    if(isset($_POST['armas']) && is_array($_POST['armas'])){
        foreach($_POST['armas'] as $opcionesarmas){
            $armas[] = $opcionesarmas;
        }
    }

    if(isset($_POST['magia'])){
        $magia = $_POST['magia'];
    }
    
    echo "Nombre: " . $nombre;
    echo "<br>";
    echo "Alias: " . $alias;
    echo "<br>";
    echo "Edad: ". $edad;
    echo "<br>";
    echo "Armas: ";
    foreach($armas as $op){
        echo $op . ", ";
    }
    echo "<br>";
    echo "¿Practicas artes magicas?: " . ($magia == "si" ? "Si" : "No");
    echo "<br>";

    if(isset($_FILES['imagen']) && $_FILES['imagen']['type'] === 'image/png' && !empty($_FILES['imagen']['name'])){
        $rutaDestino = $subdirectorio . '/' . $_FILES['imagen']['name'];
        if(move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
            echo "<p>Imagen PNG subida correctamente a: <strong>$rutaDestino</strong></p>";
            echo "<img src='$rutaDestino' style='max-width:400px; height:auto;'>";

        }
    }else{
        echo "<img src='uploads/calavera.png' style='max-width:400px; height:auto;' alt='Imagen predeterminada'>";
    }

} else {
?>
    <form action="index.php" method="POST" enctype="multipart/form-data">
        <h1>FORMULARIO de JUGADOR </h1>
        <label>Nombre: <input type="text" name="nombre"></label>
        <br><br>
        <label>Alias: <input type="text" name="alias"></label>
        <br><br>
        <label>Edad: <input type="number" name="edad"></label>
        <br><br>
        <label><input type="checkbox" name="armas[]" value="maza"> Maza</label>
        <br>
        <label><input type="checkbox" name="armas[]" value="antorcha"> Antorcha</label>
        <br>
        <label><input type="checkbox" name="armas[]" value="martillo"> Martillo</label>
        <br>
        <label><input type="checkbox" name="armas[]" value="latigo"> Látigo</label>
        <br><br>
        <p>¿Practica artes magicas?</p>
        <label><input type="radio" name="magia" value="si">si</label>
        <label><input type="radio" name="magia" value="no">no</label>
        <br><br>
        <label>Subir Imagen: <br><input type="file" name="imagen"></label>
        <br><br>
        <button type="submit" name="enviar" value="enviar">Enviar</button>
        <button type="reset" name="borrar" value="borrar">Borrar</button>
    </form>
<?php
}
?>
