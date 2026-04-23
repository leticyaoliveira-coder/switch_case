<?php

$nome = $_POST['nome'];
$valor = $_POST['valor'];
$peso = $_POST['peso'];
$distancia = $_POST['distancia'];
$produto = $_POST['produto'];
$entrega = $_POST['entrega'];

$total = 0;
$detalhes = [];
$prazo = "";

/* FRETE GRÁTIS */
if ($valor > 500) {
    $total = 0;
    $detalhes[] = "Frete grátis (compra acima de R$500)";
    $prazo = "Prazo padrão";
} else {

    switch ($entrega) {

        case "economica":

            if ($peso <= 5) {
                $base = 10;
            } else {
                $base = 20;
            }

            $total += $base;
            $detalhes[] = "Base: R$ $base";

            if ($distancia > 100) {
                $total += 10;
                $detalhes[] = "Taxa distância: +R$10";
            }

            if ($distancia <= 50) {
                $prazo = "3 dias";
            } elseif ($distancia <= 200) {
                $prazo = "5 dias";
            } else {
                $prazo = "8 dias";
            }

        break;

        case "normal":

            if ($peso <= 5) {
                $base = 20;
            } elseif ($peso <= 10) {
                $base = 35;
            } else {
                $base = 50;
            }

            $total += $base;
            $detalhes[] = "Base: R$ $base";

            if ($distancia > 100) {
                $total += 15;
                $detalhes[] = "Taxa distância: +R$15";
            }

            if ($distancia <= 50) {
                $prazo = "2 dias";
            } elseif ($distancia <= 200) {
                $prazo = "4 dias";
            } else {
                $prazo = "6 dias";
            }

        break;

        case "expressa":

            $base = 50;
            $total += $base;
            $detalhes[] = "Base: R$50";

            if ($peso > 10) {
                $total += 20;
                $detalhes[] = "Peso extra: +R$20";
            }

            if ($distancia > 100) {
                $total += 20;
                $detalhes[] = "Taxa distância: +R$20";
            }

            if ($distancia <= 100) {
                $prazo = "1 dia";
            } else {
                $prazo = "2 dias";
            }

        break;

        case "retirada":
            $total = 0;
            $detalhes[] = "Retirada no local (sem custo)";
            $prazo = "Imediato";
        break;
    }

    /* KM EXTRA */
    if ($distancia > 200) {
        $extraKm = ($distancia - 200) * 1;
        $total += $extraKm;
        $detalhes[] = "Km extra: +R$ $extraKm";
    }

    /* PRODUTO FRÁGIL */
    if ($produto == "fragil") {
        $total += 15;
        $detalhes[] = "Produto frágil: +R$15";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Nota Fiscal</title>

<style>
body {
    font-family: Arial;
    background: #f0f0f0;
}

.nota {
    width: 500px;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 8px;
}

h2 {
    text-align: center;
}

.linha {
    border-bottom: 1px solid #ddd;
    padding: 5px 0;
}

.total {
    font-weight: bold;
    font-size: 18px;
    margin-top: 10px;
}
</style>

</head>
<body>

<div class="nota">
    <h2>Nota de Frete</h2>

    <p><strong>Cliente:</strong> <?php echo $nome; ?></p>
    <p><strong>Valor da compra:</strong> R$ <?php echo $valor; ?></p>

    <h3>Detalhamento</h3>

    <?php foreach ($detalhes as $item) { ?>
        <div class="linha"><?php echo $item; ?></div>
    <?php } ?>

    <p><strong>Prazo:</strong> <?php echo $prazo; ?></p>

    <div class="total">
        Total do frete: R$ <?php echo number_format($total, 2, ',', '.'); ?>
    </div>
</div>

</body>
</html>