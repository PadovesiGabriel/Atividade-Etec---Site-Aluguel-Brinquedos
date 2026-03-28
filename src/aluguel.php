<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$brinquedos = [
    ["nome" => "Pula-Pula", "preco" => 150, "imagem" => "imagens/pula-pula.jpg"],
    ["nome" => "Castelo Inflável", "preco" => 200, "imagem" => "imagens/castelo.jpg"],
    ["nome" => "Tobogã", "preco" => 180, "imagem" => "imagens/toboga.jpg"]
];


if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$mensagem = '';

if (isset($_GET['alugar'])) {
    $indice = intval($_GET['alugar']);
    $item = $brinquedos[$indice];

    $totalCarrinho = 0;
    foreach ($_SESSION['carrinho'] as $c) {
        $totalCarrinho += $c['preco'];
    }

    if ($_SESSION['saldo'] >= $totalCarrinho + $item['preco']) {
        $_SESSION['carrinho'][] = $item;
    } else {
        $mensagem = "Saldo insuficiente para adicionar este brinquedo!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aluguel de Brinquedos</title>
<link rel="stylesheet" href="aluguel.css">
</head>
<body>
<header>
    <h1>Aluguel de Brinquedos</h1>
    <p>Bem-vindo, <?php echo $_SESSION['usuario']; ?> | Saldo: R$<?php echo $_SESSION['saldo']; ?> | <a href="logout.php">Sair</a></p>
</header>

<main>
    <?php if($mensagem != ''): ?>
        <p style="color:#ff4757; text-align:center; font-weight:bold;"><?php echo $mensagem; ?></p>
    <?php endif; ?>

    <div class="brinquedos-container" style="display:flex; flex-wrap:wrap; justify-content:center; gap:20px;">
        <?php foreach ($brinquedos as $index => $b): ?>
            <div class="brinquedo-card">
                <img src="<?php echo $b['imagem']; ?>" alt="<?php echo $b['nome']; ?>" class="foto-brinquedo">
                <h2><?php echo $b['nome']; ?></h2>
                <p>R$<?php echo $b['preco']; ?> / dia</p>
                <a href="aluguel.php?alugar=<?php echo $index; ?>">
                    <button>Alugar</button>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="checkout-card">
        <h2>Carrinho</h2>
        <?php if(empty($_SESSION['carrinho'])): ?>
            <p>Nenhum brinquedo adicionado.</p>
        <?php else: ?>
            <ul>
                <?php 
                $total = 0;
                foreach($_SESSION['carrinho'] as $item): 
                    $total += $item['preco'];
                ?>
                    <li><?php echo $item['nome']; ?> - R$<?php echo $item['preco']; ?></li>
                <?php endforeach; ?>
            </ul>
            <p><strong>Total: R$<?php echo $total; ?></strong></p>
            <form method="post" action="checkout.php">
                <button type="submit">Finalizar Aluguel</button>
            </form>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
