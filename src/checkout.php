<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}


if (isset($_SESSION['carrinho'])) {
    $itens = $_SESSION['carrinho'];
    unset($_SESSION['carrinho']);
} else {
    header("Location: aluguel.php");
    exit;
}
$total = 0;
foreach($itens as $i) $total += $i['preco'];
$_SESSION['saldo'] -= $total; 

if ($_SESSION['saldo'] < $total) {
    echo "Saldo insufuciente";
    exit;
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="aluguel.css">
</head>
<body>
<header>
    <h1>Resumo do Aluguel</h1>
    <p>Bem-vindo, <?php echo $_SESSION['usuario']; ?> | Saldo restante: R$<?php echo $_SESSION['saldo']; ?> | <a href="logout.php">Sair</a></p>
</header>

<main>
    <div class="checkout-card">
        <h2>Itens Alugados</h2>
        <ul>
            <?php foreach($itens as $item): ?>
                <li><?php echo $item['nome']; ?> - R$<?php echo $item['preco']; ?></li>
            <?php endforeach; ?>
        </ul>
        <p><strong>Total gasto: R$<?php 
            $total = 0; foreach($itens as $i) $total += $i['preco']; echo $total;
        ?></strong></p>
        <p>Aluguel finalizado com sucesso!</p>
        <a href="aluguel.php"><button>Voltar ao catalogo</button></a>
    </div>
</main>
</body>
</html>
