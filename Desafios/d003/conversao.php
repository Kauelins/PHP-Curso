<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Conversor de moedas</h1>
        <?php
            $real = $_GET["dinheiro"];
            $dolar = $real / 5.88;
            echo "Seus R$" . number_format($real, 2) . "equivalem a" . number_format($dolar, 2);
            echo "<br> <br> A cotação é de 5,88"
        ?>
        <button onclick="javascript:window.location.href='index.html'">&#x2B05; Voltar</button>
    </main>  
</body>
</html>

<?php 
//$cotacao = 5.88;
//$real = $_GET["dinheiro"] ?? 0 ;
//$dolar = $real / $cotacao;
//$padrao = numfmt_create("pt-BR", NumberFormatter::CURRENCY);

//echo "<p>Seus " . numfmt_format_currency($padrao, $real, "BRL") . "
//equivale a " . numfmt_format_currency($padrao, $dolar, "USD") . "</p>";
?>            