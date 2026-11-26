<?php
ob_start();
require('./sheep_core/config.php');
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja Virtual</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Link para o Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
</head>

<body>

    <?php

    $cart = new Ler();
    $cart->Leitura('carrinho');

    ?>

    <!-- Topo do Site -->

    <div class="header">
        <p class="logo">Loja Virtual</p>
        <div class="cart"> <i class="fa fa-shopping-cart"></i>
            <p><?= $cart->getContaLinhas() > 0 ? $cart->getContaLinhas() : 0 ?></p>
        </div>
    </div>

    <!-- Fim do Topo do Site -->

    <!-- Conteúdo Principal -->

    <div class="container">

        <!-- Linha Produto do Site -->

        <div class="linha-produtos">

            <?php
            $ler = new Ler();
            $ler->Leitura('produtos', "ORDER BY data DESC");
            if ($ler->getResultado()) {
                foreach ($ler->getResultado() as $produto) {
                    $produto = (object) $produto;
            ?>

                    <!-- Inicio Produto -->
                    <form action="filtros/criar.php" method="post">
                        <div class="corpoProduto">
                            <div class="imgProduto">
                                <img src="<?= HOME ?>/uploads/<?= $produto->capa ?>" alt="<?= $produto->nome ?>" class="produtoMiniatura">
                            </div>

                            <div class="titulo">
                                <p> <?= $produto->nome ?> </p>
                                <h2> R$ <?= $produto->valor ?> </h2>
                                <input type="hidden" name="id_produto" value="<?= $produto->id ?>">
                                <input type="hidden" name="valor" value="<?= $produto->valor ?>">
                                <button type="submit" class="button" name="addcarrinho">adicionar ao carrinho</button>
                            </div>
                        </div>
                    </form>
                    <!-- Fim do  Produto -->
            <?php
                }
            }
            ?>


        </div>
        <!-- Fim da Linha Produto do Site-->

        <!-- Barra Lateral do Site -->

        <div class="barraLateral">

            <div class="topoCarrinho">
                <p>Meu Carrinho</p>
            </div>

            <!-- Inicio Produto Carrinho -->

            <?php

            if ($cart->getContaLinhas() > 0) {
                foreach ($cart->getResultado() as $carts) {

                    $ler = new Ler();
                    $ler->Leitura('produtos', "WHERE id = :id ORDER BY data DESC", " id={$carts['id_produto']} ");
                    if ($ler->getResultado()) {
                        foreach ($ler->getResultado() as $produto) {
                            $produto = (object) $produto;

            ?>

                            <div class="item-carrinho">
                                <div class="linha-imagem">
                                    <img src="<?= HOME ?>/uploads/<?= $produto->capa ?>" alt="<?= $produto->nome ?>" class="img-carrinho">
                                </div>
                                <p><?= $produto->nome ?></p>
                                <h2> R$ <?= $produto->valor ?> </h2>
                                <form action="filtros/excluir.php" method="post">
                                    <input type="hidden" name="id_produto" value="<?= $produto->id ?>">
                                    <button type="submit" style="border: none; background: none;"> <i class="fa-solid fa-trash-can"></i> </button>
                                </form>
                            </div>

                            <!-- Fim Produto Carrinho -->
                <?php
                        }
                    }
                }
            } else {
                ?>
                <div class="item-carrinho-vazio">Seu carrinho está vazio!</div>
            <?php
            }
            ?>

            <?php

            $totalCarrinho = new Ler();
            $totalCarrinho->LeituraCompleta("SELECT SUM(valor) as total FROM carrinho");
            if ($totalCarrinho->getResultado()) {
                $totalCompras =  number_format($totalCarrinho->getResultado()[0]['total'], 2, ',', '.');
            } else {
                $totalCompras = 0;
            }

            ?>

            <!-- Inicio Rodape -->

            <div class="rodape">
                <h3>Total: </h3>
                <h2>R$ <?= $totalCompras ?></h2>
            </div>
            <!-- Fim Rodape -->

        </div>

        <!-- Fim da Barra Lateral do Site -->

    </div>

    <!-- Fim doConteúdo Principal -->

</body>

</html>