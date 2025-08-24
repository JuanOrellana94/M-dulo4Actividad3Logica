<?php

//   Problema de Frecuencia de Caracteres:
//Implementa una función que tome una cadena de texto y devuelva
// un array asociativo que muestre la frecuencia de cada carácter en la cadena.

function characterFrequency(string $text){
    $frequency=[];
    for($i=0;$i<strlen($text);$i++){
        $char=$text[$i];
        if($char !==" "){
            $frequency[$char]=($frequency[$char]?? 0) + 1;
        }
    }
    return $frequency;
}

$result=0;

//RECIBIR EL FORM
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input = trim($_POST["text"] ?? "");

    if (!empty($input)) {
        $result = characterFrequency($input);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema de Frecuencia de Caracteres:</title>
</head>
<body>
    <h1>3.Problema de Frecuencia de Caracteres: <small><a href="./">Regresar</a></small></h1>
    <p>Implementa una función que tome una cadena de texto y devuelva un array asociativo que muestre la frecuencia de cada carácter en la cadena.</p>
    
    
    <?php //Formulario?>
    <form method="POST">
        <label for="text">Ingresa una cadena de texto:</label><br><br>
        <input type="text" name="text" id="text" placeholder="Ex: hola mundo" required>
        <button type="submit">Calcular</button>
    </form>

    <?php //Resultado?>
    <?php if (!empty($result)): ?>
        <ul>
            <?php foreach ($result as $character => $frequency): ?>
                <li>
                    <strong><?php echo htmlspecialchars($character); ?></strong> aparece 
                    <?php echo $frequency; ?> veces.
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>    
    
</body>
</html>