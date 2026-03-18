<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Teste Produto</title>
</head>

<body>

    <?php
    require_once "Produto.php";

    $produto = new Produto();

    $produto->setNome("Notebook");

    // Teste com valor inválido
    $erro = $produto->setPreco(-100);

    if ($erro) {
        echo $erro;
    } else {
        echo "Produto: " . $produto->getNome() . "<br>";
        echo "Preço: R$ " . $produto->getPreco();
    }
    ?>

</body>

</html>