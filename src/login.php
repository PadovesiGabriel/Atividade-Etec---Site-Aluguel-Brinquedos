<?php
session_start();
include 'usuarios.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $logado = false;
    foreach ($usuarios as $u) {
        if ($u['usuario'] == $usuario && $u['senha'] == $senha) {
            $logado = true;
            $_SESSION['usuario'] = $usuario;
            $_SESSION['saldo'] = $u['saldo'];
            $_SESSION['carrinho'] = [];
            header("Location: aluguel.php");
            exit;
        }
    }

    $erro = '';
    if (!$logado) {
        $erro = "Usuário ou senha inválidos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <?php if($erro != ''): ?>
            <p style="color:red;"><?php echo $erro; ?></p>
        <?php endif; ?>
        <form method="post">
            <label for="usuario">Usuário:</label>
            <input type="text" id="usuario" name="usuario" required>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>

            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>
