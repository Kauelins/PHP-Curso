<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $preço = $_GET['preco'] ?? 0; 
        $reaj = $_GET['reaj'] ?? 0; 
        $aumento = $preço * $reaj / 100; 
        $novo = $preço + $aumento; 
    ?>
    <main>
        <h1>Reajustador de preço</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="preco">Preço do produto (R$)</label>
            <input type="number" name="preco" id="idpreco" min="0.10" step="0.01" value="<?=$preço?>">
            <label for="reaj">Qual será o percentual de reajuste? (<strong><span id="p"><?=$reaj?></span>%</strong>)</label>
            <input type="range" name="reaj" id="idreaj" min="0" max="100" step="1" oninput="mudarValor()" value="<?=$reaj?>">
            <input type="submit" value="Reajustar">
        </form>
    </main>
    <section>
        <h2>Resultado do reajuste</h2>
        <p>O produto que custava R$ <?=number_format($preço, 2, ",", ".")?>, com <strong><?=$reaj?>% de aumento</strong>, vai passar a custar <strong>R$ <?=number_format($novo, 2, ",", ".")?></strong> a partir de agora.</p>
    </section>
    <script>
        function mudarValor() {
            var reaj = document.getElementById("idreaj");
            var p = document.getElementById("p");
            p.innerText = reaj.value;
        }
        mudarValor(); 
    </script>
</body>
</html>
