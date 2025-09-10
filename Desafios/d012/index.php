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
        $total = $_GET['seg'] ?? 0;
    ?>
    <main>
        <h1>Calculador de tempo</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="seg">Qual é o total de segundos?</label>
            <input type="number" name="seg" id="seg" min="1" step="1" required value="<?=$total?>">
            <input type="submit" value="Calcular">
        </form>
    </main>
    <?php 
        $sobra = $total;
        $semana = (int)($sobra / 604_800);
        $sobra = $sobra %604_800;
        $dia = (int)($sobra / 86_400);
        $sobra = $sobra % 86_400;
        $hora = (int)($sobra / 3_600);
        $sobra = $sobra % 3_600;
        $minuto = (int)($sobra / 60);
        $sobra = $sobra % 60;
        $segundo = $sobra;
    ?>
    <section>
        <h2>Totalizando tudo</h2>
        <p>Analisando o valor que você digitou, <strong><?=number_format($total, 2, ",", ".")?>segundos</strong> equivalem a um total de:</p>
        <ul>
            <p><li><?=$semana?> Semanas</li></p>
            <p><li><?=$dia?> Dias</li></p>
            <p><li><?=$hora?> Horas</li></p>
            <p><li><?=$minuto?> Minutos</li></p>
            <p><li><?=$segundo?> Segundos</li></p>
        </ul>
    </section>
    
</body>
</html>