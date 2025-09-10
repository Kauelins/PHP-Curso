<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Tipos primitivos em PHP</title>
</head>
<body>
    <h1>Testes de tipos primitivos</h1>
    <?php 
        //0x = hexadecimal 0b = binário 0= octal
        // $num = 010;
        // echo "o valor da variavel é $num";

        // $v = "Kauê";
        //  var_dump($v);

        // $num = (int) 3e2; // 3 x 10(2)
        // echo "O valor é $num"; 
        // var_dump($num);

        // $num = (int) "950";
        // var_dump($num);

        // $casado = true;
        // echo "O valor praa casaddo é: $casado";
        //var_dump($casado);

        $vet = [6, 2.5, "Maria", 3, false];
        var_dump($vet);

        class pessoa {
            private string $nome;
        }

        $p = new pessoa;
        var_dump($p);
    ?>
</body>
</html>