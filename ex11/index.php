<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Teste Produto Desconto</title>
</head>
<body>

<?php
require_once "Produto.php";

// Criando produto
$produto = new Produto("Notebook", 3500);

// Antes do desconto
echo "Preço original: R$ " . $produto->getPreco() . "<br>";

// Aplicando desconto de 10%
$produto->aplicarDesconto(10);

// Depois do desconto
echo "Preço com desconto: R$ " . $produto->getPreco();
?>

</body>
</html>