<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Teste Aprovação</title>
</head>

<body>

    <?php
    require_once "Aluno.php";

    $aluno = new Aluno();

    $aluno->setNome("Arthur");
    $aluno->setNota(6.5);

    echo "Aluno: " . $aluno->getNome() . "<br>";
    echo "Nota: " . $aluno->getNota() . "<br>";
    echo "Situação: " . $aluno->verificarAprovacao();
    ?>

</body>

</html>