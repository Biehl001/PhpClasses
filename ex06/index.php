<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Teste Lâmpada</title>
</head>
<body>

<?php
require_once "Lampada.php";

$lampada = new Lampada();

// Status inicial
echo "Status inicial: " . $lampada->status . "<br>";

// Ligar
$lampada->ligar();
echo "Após ligar: " . $lampada->status . "<br>";

// Desligar
$lampada->desligar();
echo "Após desligar: " . $lampada->status;
?>

</body>
</html>