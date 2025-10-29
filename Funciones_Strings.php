<?php

==============================
FUNCIONES COMUNES DE STRINGS EN PHP
==============================

1️⃣ strlen()
Devuelve la longitud (número de caracteres) de una cadena.
Ejemplo:
    echo strlen("Hola Mundo");
Salida:
    10

------------------------------

2️⃣ strtolower() y strtoupper()
Convierte una cadena a minúsculas o mayúsculas.
Ejemplo:
    echo strtolower("PHP ES GENIAL");
    echo strtoupper("php es genial");
Salida:
    php es genial
    PHP ES GENIAL

------------------------------

3️⃣ ucfirst() y ucwords()
Pone en mayúscula la primera letra de una palabra o de cada palabra.
Ejemplo:
    echo ucfirst("hola mundo");
    echo ucwords("hola mundo desde php");
Salida:
    Hola mundo
    Hola Mundo Desde Php

------------------------------

4️⃣ trim(), ltrim(), rtrim()
Elimina espacios (u otros caracteres) al principio o final de una cadena.
Ejemplo:
    $texto = "   Hola PHP   ";
    echo trim($texto);
Salida:
    Hola PHP

------------------------------

5️⃣ substr()
Extrae parte de una cadena.
Ejemplo:
    echo substr("Programar en PHP", 0, 9);
Salida:
    Programar

------------------------------

6️⃣ strpos() y strrpos()
Busca la posición de la primera (o última) aparición de un texto dentro de otro.
Ejemplo:
    echo strpos("Aprender PHP es fácil", "PHP");
Salida:
    9

------------------------------

7️⃣ str_replace()
Reemplaza una parte de texto por otra.
Ejemplo:
    echo str_replace("malo", "bueno", "El día está malo");
Salida:
    El día está bueno

------------------------------

8️⃣ explode() y implode()
explode() convierte una cadena en un array (separa por un delimitador).
implode() une un array en una cadena.
Ejemplo:
    $cadena = "rojo,verde,azul";
    $colores = explode(",", $cadena);
    print_r($colores);
    echo implode("-", $colores);
Salida:
    Array ( [0] => rojo [1] => verde [2] => azul )
    rojo-verde-azul

------------------------------

9️⃣ strrev()
Invierte una cadena.
Ejemplo:
    echo strrev("PHP");
Salida:
    PHP

------------------------------

🔟 strcmp() y strcasecmp()
Compara dos cadenas (devuelve 0 si son iguales).
strcasecmp() ignora mayúsculas/minúsculas.
Ejemplo:
    echo strcmp("php", "PHP");
    echo strcasecmp("php", "PHP");
Salida:
    1
    0

------------------------------

11️⃣ number_format()
Formatea números como texto (por ejemplo, para mostrar precios).
Ejemplo:
    echo number_format(1234.5678, 2, ",", ".");
Salida:
    1.234,57

------------------------------

12️⃣ str_repeat()
Repite una cadena varias veces.
Ejemplo:
    echo str_repeat("Hola ", 3);
Salida:
    Hola Hola Hola 

------------------------------

13️⃣ substr_count()
Cuenta cuántas veces aparece una subcadena dentro de otra.
Ejemplo:
    echo substr_count("banana", "a");
Salida:
    3

------------------------------

14️⃣ nl2br()
Convierte los saltos de línea (\n) en etiquetas <br> para mostrar en HTML.
Ejemplo:
    echo nl2br("Hola\nMundo");
Salida:
    Hola<br>Mundo

------------------------------

15️⃣ htmlspecialchars()
Convierte caracteres especiales en entidades HTML (útil para evitar inyecciones).
Ejemplo:
    echo htmlspecialchars("<b>Hola</b>");
Salida:
    &lt;b&gt;Hola&lt;/b&gt;

------------------------------

16️⃣ str_shuffle()
Desordena aleatoriamente los caracteres de una cadena.
Ejemplo:
    echo str_shuffle("abcdef");
Salida (puede variar):
    bfadec

------------------------------

17️⃣ wordwrap()
Divide un texto largo en varias líneas según un ancho máximo.
Ejemplo:
    $texto = "Este es un texto largo de ejemplo";
    echo wordwrap($texto, 10, "\n");
Salida:
    Este es un
    texto largo
    de ejemplo

------------------------------

18️⃣ str_split()
Convierte una cadena en un array de caracteres.
Ejemplo:
    print_r(str_split("PHP"));
Salida:
    Array ( [0] => P [1] => H [2] => P )

------------------------------

19️⃣ addslashes() y stripslashes()
Añade o quita barras invertidas (\) para escapar comillas en texto.
Ejemplo:
    $texto = "I'm learning PHP";
    echo addslashes($texto);
Salida:
    I\m learning PHP

------------------------------

20️⃣ similar_text()
Calcula el porcentaje de similitud entre dos cadenas.
Ejemplo:
    similar_text("casa", "caso", $porcentaje);
    echo $porcentaje;
Salida:
    75






Ejercicio: palabra más repetida en un texto:



$texto = "PHP es poderoso. PHP es rápido y PHP domina la web.";

// 1️⃣ Limpiamos el texto (quitamos signos de puntuación y pasamos todo a minúsculas)
$texto = strtolower(str_replace([".", ",", ";", ":"], "", $texto));

// 2️⃣ Convertimos el texto en un array de palabras
$palabras = str_word_count($texto, 1);

// 3️⃣ Contamos cuántas veces aparece cada palabra
$frecuencias = array_count_values($palabras);

// 4️⃣ Buscamos el valor máximo (la frecuencia más alta)
$maxFrecuencia = max($frecuencias);

// 5️⃣ Obtenemos la(s) palabra(s) que tienen esa frecuencia máxima
$masRepetidas = array_keys($frecuencias, $maxFrecuencia);

// 6️⃣ Mostramos resultados
echo "Frecuencia de palabras:<br>";
foreach($frecuencias as $palabra => $cantidad){
    echo "$palabra: $cantidad<br>";
}

echo "<br>La palabra más repetida es: <strong>" . $masRepetidas[0] . "</strong> (" . $maxFrecuencia . " veces)";




?>