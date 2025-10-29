<?php
if (isset($_REQUEST['num1'],$_REQUEST['num2'])) {
    $error = "";
    $resultado = "";
    $num1 = $_POST['num1'] ?? null;
    $num2 = $_POST['num2'] ?? null;
    $operador = $_POST['operacion'] ?? null;
    $formato = $_POST['formato'] ?? 'decimal';


    if (is_numeric($num1) && is_numeric($num2)){

        $num1 = (float)$num1;

        $num2 = (float)$num2;

            

        switch($operador){

            case '+':
                $resu = $num1 + $num2;
                break;
            case '-':
                $resu = $num1 - $num2;
                break;
            case '*':
                $resu = $num1 * $num2;
                break;
            case '/':
                if($num2 != 0){
                    $resu = $num1 / $num2;
                }else{
                    $error = "No se puede dividir por 0";
                }
                break;
            default:
                $error = "Operacion no valida";

        }
    }
    


    if (!$error){

        switch($formato){
            case 'binario':
                $resultado = 'Resultado: ' . decbin((int)$resu);
                break;
            case 'hexadecimal':
                $resultado = 'Resultado: ' . dechex((int)$resu);
                break;
            case 'decimal':
            default:
                $resultado = 'Resultado: ' . $resu;
                        
            }
        }
    }

else{
    $error = 'Por favor, introduce dos valores numéricos válidos.';
}

?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora PHP</title>
</head>
<body>
    <h2>Calculadora Sencilla en PHP</h2>
    <form action="02.php" method="POST">
        <label>Número 1:
            <input type="number" name="num1" required>
        </label>
        <br><br>
        <label>Número 2:
            <input type="number" name="num2" required>
        </label>
        <br><br>

        <button type="submit" name="operacion" value="+">+</button>
        <button type="submit" name="operacion" value="-">-</button>
        <button type="submit" name="operacion" value="*">*</button>
        <button type="submit" name="operacion" value="/">/</button>

        <br><br>

        <label><input type="radio" name="formato" value="decimal" checked> Decimal</label>
        <label><input type="radio" name="formato" value="binario"> Binario</label>
        <label><input type="radio" name="formato" value="hexadecimal"> Hexadecimal</label>
    </form>

    <br><br>

    <?php
    if ($error) {
        echo '<p>' . $error . '</p>';
    } elseif ($resultado) {
        echo '<p>' . $resultado . '</p>';
    }
    ?>
</body>
</html>