<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Loja</title>
</head>
<body>

<?php
require_once "Produto.php";
require_once "Cliente.php";
require_once "Pedido.php";

// Criando cliente
$cliente = new Cliente("Arthur", "arthur@email.com", "99999-9999");

// Criando produtos
$p1 = new Produto("Notebook", 3500, "Notebook gamer");
$p2 = new Produto("Mouse", 100, "Mouse sem fio");
$p3 = new Produto("Teclado", 200, "Teclado mecânico");

// Criando pedido
$pedido = new Pedido($cliente, date("d/m/Y"));

// Adicionando produtos
$pedido->adicionarProduto($p1);
$pedido->adicionarProduto($p2);
$pedido->adicionarProduto($p3);

// Exibindo resumo
echo $pedido->resumo();

?>

</body>
</html>