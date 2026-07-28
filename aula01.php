<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>aula01</title>
</head>
<body>
    <?php
        echo "<h1 style='color:blue'>Olá Mundo! <br> </h1>";
        echo "<input type='text' placeholder='Digite o valor' <br> ";
        echo "<button style='color:green;'>ENVIAR<button> <br><br>";

        $idade = 20;

        if ($idade < 16) {
            echo "Não Votante<br><br>";
        }else if ($idade >=16 && $idade < 18 || $idade >= 65) {
            echo "Não é Obrigado a votar<br><br>";
        }else if ($idade  >= 18 || $idade <= 65) {
            echo "Voto Obrigatório<br><br>";
        }else {
            echo "Não Identificado<br><br>";
        }

        echo "<br><br>FOR()<br>";
        for ($i=0;$i<=5;$i++) {
            echo "Numero: , $i<br><br>";
        }

        echo "<br><br>WHILE()<br>";
        $valor = 5;
        while ($valor >= 0) {
            echo "Valor: , $valor<br><br>";
            $valor--;
        }

        echo "<br><br>ARRAYS()<br>";
        $frutas = [];
        $frutas[0] = "Maçã";
        $frutas[1] = "Laranja";
        $frutas[2] = "Banana";

        echo "<br><br>PERCORRENDO ARRAY PELO INDICE 'array[]'<br>";
        for ($i=0; $i<3; $i++) {
            echo "Futa é: , $frutas[$i]<br><br>";
        }

        // dando vulgo(apelidos) para cada indice do array;
        $carros = [
            "c1" => "Dolphin",
            "c2" => "Song Pro",
            "c3" => "CrossFox"
        ];

        echo "<br><br>FOREACH()<br>";
        foreach ($carros as $chave => $valor) {
            echo "A chave: $chave, representa o carro:$valor<br>";
        }

    ?>
</body>
</html>