<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Teste Pessoa</title>
</head>
<body>

<?php
require_once "Pessoa.php";

// Criando objeto
$pessoa = new Pessoa();
$pessoa->nome = "Arthur";

// Exibindo resultado
echo $pessoa->apresentar();
?>

</body>
</html>