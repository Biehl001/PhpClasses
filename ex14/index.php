<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Carrinho de Compras</title>
</head>
<body>

<?php
require_once "Produto.php";
require_once "Carrinho.php";

// Criando produtos
$p1 = new Produto("Notebook", 3500);
$p2 = new Produto("Mouse", 100);
$p3 = new Produto("Teclado", 200);

// Criando carrinho
$carrinho = new Carrinho();

// Adicionando produtos
$carrinho->adicionarProduto($p1);
$carrinho->adicionarProduto($p2);
$carrinho->adicionarProduto($p3);

// Exibindo
echo "<h3>Produtos no carrinho:</h3>";
echo $carrinho->listarProdutos();

echo "<br><strong>Total: R$ " . $carrinho->calcularTotal() . "</strong>";
?>

</body>
</html>