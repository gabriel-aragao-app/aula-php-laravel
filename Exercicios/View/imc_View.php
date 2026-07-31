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
    #importar o controller
        //instanciar o objeto
        //verificar se os inputs tem valor
        //DECLARAR varivaes equivalentes ao input
        //DECLARAT/ATRIBUIR resultado do metodo do objeto a variavel
        //logs de erro
        //exibir resultado na tela












    require "../Controller/imc_Controller.php";

    $obj_imcControl = new imc_Controller();

    if (isset($_POST["peso"]) && isset($_POST["altura"])) {

        $peso = $_POST["peso"];
        $altura = $_POST["altura"];

        $resultado = $obj_imcControl->CalculoIMC($peso, $altura);

        echo "<br> IMC: " . $resultado["imc"] . "<br>";
        echo "Faixa: " . $resultado["faixa"] . "<br>";


    } else {
        echo "ERRRO";
    } 
    ?>
</body>

</html>