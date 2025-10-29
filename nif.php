<?php
/**
 * Calcula la letra de control asociado a un nif
 * @param int $digitos
 * @return string
 */
function calculaNIF(int $digitos): String
	{
		$array_letras = ['T','R','W','A','G','M','Y','F','P','D','X','B','N','J','Z','S','Q','V','H','L','C','K','E'];
		$pos = $digitos % 23;		

		$sacarletra = $array_letras[$pos];
			 
		

		return $sacarletra;
	}

?>
<html>

<head>
	<meta charset="UTF-8">
	<title>Calcula NIF</title>
</head>

<body>
	
	<?php if  ($_SERVER['REQUEST_METHOD'] == "GET" ) : ?>
	
		<form method='POST'>
			<p>DNI: <input type='text' name='dni' pattern="[0-9]{1,8}" maxlength="8" required ></p>
			<input type='submit' value='Enviar' />
		</form>
	<?php else :?>

		<?php 

			$digitos = " ";
			
			if(isset($_POST['dni']) && ctype_digit($_POST['dni']) && ($_POST['dni'] > 0 )){
				$digitos = $_POST['dni'];
				echo "Su DNI con el NIF es: ". $digitos.calculaNIF($digitos);
			}else{
				echo "Escribe solo numeros del (0-9) en el campo DNI, puto";
			}
			
			
			
		?>
		
	<?php endif ?>
	
</body>

</html>