<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Calcule seu IMC</h1>
    <form method="post">
        <P>Peso</P>
        <input type="text" name="peso" placeholder="Digite sua peso">
        <p>Altura</p>
        <input type="text" name="altura" placeholder="Digite sua altura">

        <div>
            <button type="submit">Enviar</button>
        </div>
    </form>
    <br><br>



    <?php


    if (isset($_POST["peso"]) && isset($_POST["altura"])) {

        $peso = $_POST["peso"];
        $altura = $_POST["altura"];

        $imc = round($peso / ($altura * $altura),2);

        $exibir_imc = "Seu IMC é: $imc , ";

        /*
        Menor que 18,5 kg/m²: Abaixo do peso (magreza).
        18,5 a 24,9 kg/m²: Peso normal (adequado ou saudável).
        25,0 a 29,9 kg/m²: Sobrepeso (excesso de peso / pré-obesidade).
        30,0 a 34,9 kg/m²: Obesidade grau I.
        35,0 a 39,9 kg/m²: Obesidade grau II.
        40,0 kg/m² ou mais: Obesidade grau III (grave)
        */

        switch ($imc) {
            case ($imc < 18.5):
                echo "$exibir_imc Baixo Peso ";
                break;
            
            case ($imc >= 18.5 && $imc <=24.9):
                echo"$exibir_imc Peso Normal";
                break;

            case ($imc >= 25 && $imc <= 29.9):
                echo "$exibir_imc Sobrepeso";
                break;
            
            case ($imc >= 30 && $imc <= 34.9):
                echo "$exibir_imc Obesidade";
                break;

            case ($imc >= 35 && $imc <= 39.9):
                echo "$exibir_imc Obesidade Grau I";
                break;

            case ($imc >= 40):
                echo "$exibir_imc Obesidade Grau III";
                break;

            default:
                echo "Algo Deu Errado, Tente Novamente!";
                break;
        }

    }

    ?>
</body>

</html>