<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inovaçao 3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $nome = $_POST['nome'] ?? "";
        $dtnasc =  $_POST['dtnasc'] ?? "";
        $sexo =  $_POST['sexo'] ?? "";
        $tel =  $_POST['telefone'] ?? "";
        $endereco =  $_POST['endereco'] ?? "";
        $cpf =  $_POST['cpf'] ?? "";
        $email =  $_POST['email'] ?? "";
        $senha =  $_POST['senha'] ?? "";
        $plano =   $_POST['plano'] ?? "";
    ?>
    <main>
        <h1>Cadastro</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
        <label for="nome">Nome Completo</label>
        <input type="text" name="nome" id="idnome" placeholder="Digite Aqui Seu Nome Completo" required>
        <label for="dtnasc">Data de nascimento</label>
        <input type="date" name="dtnasc" id="iddtnasc" placeholder="Digite Aqui Sua Data de Nascimento" required>
        <label for="sexo">Sexo</label>
        <input type="radio" name="sexo" id="idmasc" value="Masculino"required>
        <label for="masc">Masculino</label>
        <input type="radio" name="sexo" id="idfem" value="Femenino"required>
        <label for="fem">Feminino</label>
        <label for="telefone">Telefone</label>
        <input type="number" name="telefone" id="idtelefone" placeholder="Digite Aqui Seu Telefone" required>
        <label for="endereco">Endereço</label>
        <input type="text" name="endereco" id="idendereco" placeholder="Digite Aqui Seu Endereço" required>
        <label for="cpf">CPF</label>
        <input type="text" name="cpf" id="idcpf" maxlength="14" placeholder="000.000.000-00" required>
        <label for="email">Email</label>
        <input type="email" name="email" id="idemail" placeholder="Digite Aqui Seu Email" required>
        <label for="senha">Senha</label>
        <input type="password" name="senha" id="idsenha" placeholder="Digite Aqui Sua Senha" required>
        <label for="plano">Escolha seu plano</label>
        <input type="radio" name="plano" id="básico" value="plano básico" required>
        <label for="básico">Plano Básico</label>
        <br>
        <input type="radio" name="plano" id="gold">
        <label for="gold">Plano Gold</label>
        <input type="submit" value="Cadastrar">
    </form>
    </main>
    <section>
        <h2>Resultado</h2>
        <?php 
            echo " <b>Nome:</b> $nome <br><br> <b>Data de nascimento:</b> $dtnasc <br><br> <b>Sexo:</b> $sexo <br><br> <b>Telefone:</b> $tel <br><br> <b>Endereço:</b> $endereco <br><br> <b>CPF:</b> $cpf <br><br> <b>Email:</b> $email <br><br> <b>Senha:</b> $senha <br><br> <b>Plano:</b> $plano ";
        ?>
    </section> 
</body>
</html>