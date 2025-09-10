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
        $atual = date("Y");
        $nasc = $_GET["nasc"] ?? '2000';
        $ano = $_GET["ano"] ?? $atual ;
        $idade = $ano - $nasc;

    ?>
    <main>
        <h1>Calculando a sua idade</h1>
        <form action="<?=$_SERVER[ 'PHP_SELF' ]?>" method="get">
            <label for="ano">Em que ano voê nasceu?</label>
            <input type="number" name="nasc" id="idnasc" min="1900" max="<?=$atual?>">
            <label for="idade">Quer saber sua idade em que ano? (atualmente estamos em <strong><?=$atual?></strong>)</label>
            <input type="number" name="ano" id="idano" min="1900" max="<?=$atual?>">
            <input type="submit" value="Qual será minha idade?">
        </form>
    </main>
    <section>
        <h2>Resultado</h2>
        <?php 
            echo "Quem nasceu em $nasc vai ter <strong>$idade anos em $ano</strong>";
        ?>
    </section>
    
</body>
</html>