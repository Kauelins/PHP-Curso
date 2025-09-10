<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Resultado</h1>
    </header>
    <main>
        <p>
        <?php 
            $numero = $_GET["numero"];
            $ant = $numero - 1;
            $suc = $numero + 1;
            echo " O número escolhido foi:<strong>$numero</strong>";
            echo "<br> O número antecessor de $numero é $ant";
            echo "<br> O número sucessor de $numero é $suc ";
        ?>
        </p>
        <button onclick="javascript:window.location.href='index.html'">&#x2B05; Voltar</button>
    </main>
</body>
</html>