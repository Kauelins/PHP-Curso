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
        $min = 1518.00;
        $salario = $_GET['salario'] ?? $min;
        $total = intdiv($salario, $min);
        $diferenca = $salario % $min;
    ?>
    <main>
        <h1>Informe seu salário</h1>
        <form action="<?=$_SERVER[ 'PHP_SELF' ]?>" method="get">
        <label for="salario">Salário (R$)</label>
        <input type="number" name="salario" id="idsalario" value="<?=$salario?>" step="0.01">
        <p>Considerando o salário mínimo de R$<?=number_format($min, 2, ",", ".")?></p>
        <input type="submit" value="Calcular">
        </form>
    </main>

    <section>
        <h2>Resultado</h2>
        <?php 
            echo "Quem ganha <strong>" . number_format($salario, 2, ",", ".") . " </strong>" . "por mês, ganha um total de <strong>$total</strong> salários mínimos + R$<strong>" . number_format($diferenca, 2, ",", ".") . "</strong>.";
        ?>
    </section>
</body>
</html>