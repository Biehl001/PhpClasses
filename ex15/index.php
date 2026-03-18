<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Sistema de Login</title>
</head>

<body>

    <?php
    require_once "Usuario.php";

    // Usuário "cadastrado"
    $usuario = new Usuario("arthur@email.com", "123456");

    // Tentativa de login
    echo $usuario->login("arthur@email.com", "123456");

    // Teste erro:
// echo $usuario->login("arthur@email.com", "errado");
    
    ?>

</body>

</html>