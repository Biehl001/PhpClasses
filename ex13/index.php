<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Alunos</title>
</head>
<body>

<?php
require_once "Aluno.php";

// Criando aluno
$aluno = new Aluno("Arthur", 8, 6);

echo "Aluno: " . $aluno->getNome() . "<br>";
echo "Média: " . $aluno->media() . "<br>";
echo "Situação: " . $aluno->situacao();
?>

</body>
</html>