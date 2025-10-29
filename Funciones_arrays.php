<?php 
 
 FUNCIONES DE ARRAYS MÁS USADAS EN PHP (Con ejemplos y salidas)


 1 in_array(valor, array)
   Comprueba si un valor existe dentro de un array.
   $lenguajes = ["HTML", "CSS", "PHP"];
   echo in_array("PHP", $lenguajes);
   ➜ Salida: 1 (verdadero)

2 array_search(valor, array)
   Devuelve la clave del valor buscado.
   $colores = ["rojo", "verde", "azul"];
   echo array_search("azul", $colores);
   ➜ Salida: 2

3 array_keys(array)
   Devuelve todas las claves de un array asociativo.
   $persona = ["nombre" => "Ana", "edad" => 25];
   print_r(array_keys($persona));
   ➜ Salida: Array ( [0] => nombre [1] => edad )

4 array_values(array)
   Devuelve los valores del array.
   print_r(array_values($persona));
   ➜ Salida: Array ( [0] => Ana [1] => 25 )

5 array_count_values(array)
   Cuenta cuántas veces aparece cada valor.
   $nums = [1, 2, 2, 3, 3, 3];
   print_r(array_count_values($nums));
   ➜ Salida: Array ( [1] => 1 [2] => 2 [3] => 3 )

6 array_unique(array)
   Elimina valores duplicados.
   $nombres = ["Ana", "Luis", "Ana"];
   print_r(array_unique($nombres));
   ➜ Salida: Array ( [0] => Ana [1] => Luis )

7 array_merge(array1, array2)
   Une dos arrays.
   $a = [1, 2]; $b = [3, 4];
   print_r(array_merge($a, $b));
   ➜ Salida: Array ( [0] => 1 [1] => 2 [2] => 3 [3] => 4 )

8 array_push(array, valor)
   Agrega un elemento al final.
   $frutas = ["manzana", "pera"];
   array_push($frutas, "uva");
   ➜ Salida: ["manzana", "pera", "uva"]

9 array_pop(array)
   Elimina el último elemento.
   array_pop($frutas);
   ➜ Salida: ["manzana", "pera"]

10 array_shift(array)
   Elimina el primer elemento.
   $colores = ["rojo", "verde", "azul"];
   array_shift($colores);
   ➜ Salida: ["verde", "azul"]

11 array_unshift(array, valor)
   Agrega al inicio.
   array_unshift($colores, "negro");
   ➜ Salida: ["negro", "verde", "azul"]

12 sort(array)
   Ordena de forma ascendente.
   $nums = [4, 1, 3];
   sort($nums);
   ➜ Salida: [1, 3, 4]

13 rsort(array)
   Ordena de forma descendente.
   $nums = [4, 1, 3];
   rsort($nums);
   ➜ Salida: [4, 3, 1]

14 asort(array)
   Ordena por valor manteniendo las claves.
   $precios = ["pera" => 3, "manzana" => 2];
   asort($precios);
   ➜ Salida: Array ( [manzana] => 2 [pera] => 3 )

15 arsort(array)
   Igual que asort pero descendente.
   ➜ Salida: Array ( [pera] => 3 [manzana] => 2 )

16 ksort(array)
   Ordena por clave ascendente.
   ksort($precios);
   ➜ Salida: Array ( [manzana] => 2 [pera] => 3 )

17 krsort(array)
   Ordena por clave descendente.
   krsort($precios);
   ➜ Salida: Array ( [pera] => 3 [manzana] => 2 )

18 array_reverse(array)
   Invierte el orden.
   $nums = [1, 2, 3];
   print_r(array_reverse($nums));
   ➜ Salida: [3, 2, 1]

19 array_slice(array, inicio, longitud)
   Devuelve una parte sin modificar el original.
   $frutas = ["manzana", "pera", "uva", "kiwi"];
   print_r(array_slice($frutas, 1, 2));
   ➜ Salida: ["pera", "uva"]

20 array_splice(array, inicio, longitud, reemplazo)
   Extrae o reemplaza elementos.
   array_splice($frutas, 1, 2, ["mango"]);
   ➜ Salida: ["manzana", "mango", "kiwi"]

21 array_sum(array)
   Suma los valores numéricos.
   $nums = [2, 3, 4];
   echo array_sum($nums);
   ➜ Salida: 9

22 array_product(array)
   Multiplica los valores.
   echo array_product($nums);
   ➜ Salida: 24

23 array_combine(claves, valores)
   Combina dos arrays (uno como claves, otro como valores).
   $claves = ["nombre", "edad"];
   $valores = ["Ana", 25];
   print_r(array_combine($claves, $valores));
   ➜ Salida: Array ( [nombre] => Ana [edad] => 25 )

24 range(inicio, fin)
   Crea un array con números o letras.
   print_r(range(1, 5));
   ➜ Salida: [1, 2, 3, 4, 5]

25 array_key_exists(clave, array)
   Comprueba si existe una clave.
   $persona = ["nombre" => "Ana", "edad" => 25];
   echo array_key_exists("edad", $persona);
   ➜ Salida: 1 (verdadero)

26 array_map(función, array)
   Aplica una función a cada elemento.
   $nums = [1, 2, 3];
   print_r(array_map(fn($n) => $n * 2, $nums));
   ➜ Salida: [2, 4, 6]

27 array_filter(array, función)
   Filtra los elementos que cumplan una condición.
   $nums = [5, 10, 15, 20];
   print_r(array_filter($nums, fn($n) => $n > 10));
   ➜ Salida: [15, 20]

28 array_reduce(array, función, valor_inicial)
   Reduce el array a un solo valor (suma, concatenación, etc.).
   $nums = [1, 2, 3, 4];
   echo array_reduce($nums, fn($carry, $n) => $carry + $n, 0);
   ➜ Salida: 10

29 array_rand()
   $matriz=array('lunes','martes','miércoles','jueves','viernes','sábado','domingo');
   $n_dias= array_rand($matriz,3); // Elige al azar 3 indices del array
   print_r($n_dias);

?>