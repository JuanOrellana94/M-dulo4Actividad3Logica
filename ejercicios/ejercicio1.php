<?php
// Problema de Lista Invertida:
// Escribe un programa que tome un array de números y devuelva una nueva lista
// que contenga los mismos elementos en orden inverso.
 
$result = [];

//RECIBIR EL FORM
if($_SERVER["REQUEST_METHOD"]==="POST"){

    $input=trim($_POST["numbers"]??"");
    
    if(!empty($input)){
        $numbers=array_map("intval",explode(",",$input));
        $result=array_reverse($numbers);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Problema de Lista Invertida: </title>
</head>
<body>
    <h1>1 Lista Invertida <small><a href="./">Regresar</a></small></h1>
    <p>Escribe un programa que tome un array de números y devuelva una nueva lista que contenga los mismos elementos en orden inverso.</p>
    
    <?php //Formulario?>
    <form method="POST">
        <label for="numbers">Ingresa numeros separados por coma:</label><br><br>
        <input type="text" name="numbers" id="numbers" placeholder="Ex: 1,2,3,4,5" required>
        <button type="submit">Invertir</button>
    </form>

    <?php //Resultado?>
    <?php if (!empty($result)): ?>
        <h2>Lista invertida:</h2>
        <pre><?php print_r($result); ?></pre>
    <?php endif; ?>    
</body>
</html>