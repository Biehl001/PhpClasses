<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Teste Carro</title>
</head>
<body>

<?php
require_once "Carro.php";

// Criando objeto
$carro = new Carro();
$carro->marca = "Toyota";
$carro->velocidade = 50;

// Antes de acelerar
echo "Velocidade antes: " . $carro->velocidade . " km/h<br>";

// Acelerando
$carro->acelerar();

// Depois de acelerar
echo "Velocidade depois: " . $carro->velocidade . " km/h";
?>

</body>
</html>