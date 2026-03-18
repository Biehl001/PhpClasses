<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Teste Pessoa</title>
</head>

<body>

    <?php
    require_once "Pessoa.php";

    // Criando objeto já com dados
    $pessoa = new Pessoa("Arthur", 20);

    echo "Nome: " . $pessoa->getNome() . "<br>";
    echo "Idade: " . $pessoa->getIdade();
    ?>

</body>

</html>