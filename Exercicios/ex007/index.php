<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $nome = $_GET['nome'] ?? "nome";
        $ano = $_GET['ano'] ?? 1900;
        $sexo = $_GET['sexo'] ?? "sexo";
        $idade = date("Y") - $ano;
    ?>
    <div>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            Nome: <input type="text" name="nome" id="nome">
            Ano de nascimento: <input type="number" name="ano" id="ano">
            <fieldset><legend>Sexo</legend>
            <input type="radio" name="sexo" id="masc" value="Homen" checked>
            <label for="masc">Masculino</label>
            <input type="radio" name="sexo" id="fem" value="Mulher">
            <label for="fem">Feminino</label>
            </fieldset>
            <input type="submit" value="Enviar">
        </form>
    </div>
    <section>
        <h2>Resultado</h2>
        <?="$nome é $sexo, e tem $idade anos."?>
    </section>
    
</body>
</html>