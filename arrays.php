<?php


$estudiantes = ["Ana", "Luis", "Carlos", "Ana", "María", "Pedro", "Luis", "Sofía", "Lucía", "Pedro"];


foreach($estudiantes as $values){
    echo $values. " ";
}

 $estudiantes_unicos = array_unique($estudiantes);

echo "<br>";

foreach($estudiantes_unicos as $values){
    echo $values. " ";
}

echo "<br>";

   $frecuencia = array_count_values($estudiantes);

    foreach($frecuencia as $nombre => $veces){
        echo "Nombre $nombre: $veces veces ";
        /*
            if($nombre == "Ana"){
                echo "Nombre $nombre: $veces veces<br>";
            }
        */
    }


    

?>