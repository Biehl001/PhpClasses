<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Teste Produto</title>
</head>

<body>

    <?php
    require_once "Produto.php";

    // Criando objeto
    $produto = new Produto();
    $produto->nome = "Notebook";
    $produto->preco = 3500;

    // Exibindo
    echo $produto->exibir();
    ?>

</body>

</html>