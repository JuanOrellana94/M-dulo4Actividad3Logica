<?php


//FUNCION PARA SUMAR NUMEROS QUE SON PARES
function evenNumberSum(array $numbers){
    $suma=0;
    foreach ($numbers as $sum){
        if ($sum%2===0){
            $suma+=$sum;
        }     
    }
    return $suma;
}

$resultado = [];

//RECIBIR EL FORM
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $input=trim($_POST["numbers"]??"");
    
    if(!empty($input)){
        //CONVERTIR EL INPUT A UN ARRAY
        $numbers=array_map("intval",explode(",",$input));
        //LLAMAR FUNCION
        $result=evenNumberSum($numbers);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema de Suma de Números Pares:</title>
</head>
<body>
    <h1>2. Problema de Suma de Números Pares: <small><a href="./">Regresar</a></small></h1>
    <p>Crea un script que sume todos los números pares en un array de números enteros.</p>
    <?php //Formulario?>

    <form method="POST">
        <label for="numbers">Ingresa numeros separados por coma:</label><br><br>
        <input type="text" name="numbers" id="numbers" placeholder="Ex: 1,2,3,4,5" required>
        <button type="submit">Calcular</button>
    </form>

    <?php //Resultado?>
    <?php if (!empty($result)): ?>
        <h2>Resultado:</h2>
        <p>La suma de los numeros pares es: <strong><?php print_r($result);?></strong></p>
    <?php endif; ?>    
    
</body>
</html>