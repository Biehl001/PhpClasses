<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Teste Calculadora</title>
</head>
<body>

<?php
require_once "Calculadora.php";

$calc = new Calculadora();

// Exibindo resultado
echo "Resultado: " . $calc->somar(10, 5);
?>

</body>
</html>