<?php 


    session_start();


    if(!isset($_SESSION["carrito"])){
        $_SESSION["carrito"] = [];
    }

    $msg = "";

    if(isset($_POST["agregar"])){

        $nombre = trim($_POST["nombre"]);

        if( !empty($_POST["precio"]) && $_POST["precio"] > 0){
            $precio = floatval($_POST["precio"]);
            $_SESSION["carrito"][] = ["nombre" => $nombre, "precio" => $precio];
        }else{
            $msg = "No puede estar vacio precio o ser 0";
        }
        
        

    }


    if(isset($_POST["vaciar"])){
        $_SESSION["carrito"] = [];
    }



    if(isset($_POST["cerrar"])) {
    session_destroy();
    header("Location: cesta.php");
    exit();

    }





?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
</head>
<body>
    <h1>🛍️ Carrito de Compras</h1>

    <form method="POST" action="">
        <label>
            Nombre del producto:
            <input type="text" name="nombre" required>
        </label>
        <br><br>

        <label>
            Precio:
            <input type="number" name="precio" step="0.01" min="0" required>
        </label>
        <br><br>

        <button type="submit" name="agregar">Agregar al carrito</button>
    </form>

    <p><strong> <?=$msg?> </strong></p>

    <br><hr><br>

    <h2>🧾 Carrito actual:</h2>

    <!-- Aquí mostrarás la tabla con los productos agregados -->
    <?php if(isset($_SESSION["carrito"]) && count($_SESSION["carrito"]) > 0): ?>
        <table border="1" cellpadding="5">
            <tr>
                <th>#</th>
                <th>Producto</th>
                <th>Precio (€)</th>
            </tr>

            <?php foreach($_SESSION["carrito"] as $index => $item): ?>
                <tr>
                    <td><?= $index ?></td>
                    <td><?= htmlspecialchars($item["nombre"]) ?></td>
                    <td><?= number_format($item["precio"], 2) ?></td>
                    
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p><em>No hay productos en el carrito.</em></p>
    <?php endif; ?>

    <br>

    <form method="POST" action="">
        <button type="submit" name="vaciar">Vaciar carrito</button>
        <button type="submit" name="cerrar">Cerrar sesión</button>
    </form>

</body>
</html>