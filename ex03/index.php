<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Teste Conta</title>
</head>

<body>

    <?php
    require_once "Conta.php";

    // Criando objeto
    $conta = new Conta();
    $conta->saldo = 1500;

    // Exibindo saldo
    echo $conta->verSaldo();
    ?>

</body>

</html>