<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Teste Aluno</title>
</head>

<body>

    <?php
    require_once "Aluno.php";

    $aluno = new Aluno();

    // Usando setters
    $aluno->setNome("Arthur");
    $aluno->setNota(9.5);

    // Usando getters
    echo "Aluno: " . $aluno->getNome() . "<br>";
    echo "Nota: " . $aluno->getNota();
    ?>

</body>

</html>