<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Teste Conta Bancária</title>
</head>
<body>

<?php
require_once "ContaBancaria.php";

// Criando conta
$conta = new ContaBancaria("Arthur", 1000);

echo "Titular: " . $conta->getTitular() . "<br>";
echo "Saldo inicial: R$ " . $conta->getSaldo() . "<br><br>";

// Depositar
$erro = $conta->depositar(500);
if ($erro) {
    echo $erro . "<br>";
}

// Sacar
$erro = $conta->sacar(2000); // teste erro
if ($erro) {
    echo $erro . "<br>";
} else {
    echo "Saque realizado!<br>";
}

echo "<br>Saldo final: R$ " . $conta->getSaldo();
?>

</body>
</html>