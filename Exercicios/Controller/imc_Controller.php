<?php
require "../Model/imc_Model.php";
# criar a classe;
    //Definir OBJ
class imc_Controller {

    // criar função/METODO do controller para calcular imc
    public function CalculoIMC($peso, $altura) {

        
        // CONDIÇÃO para verificar [ VARIAVEIS_VIEW tem valor? ]
        if ( isset($peso) && isset($altura) ) {

            // DECLARAR array que recebe o resultado;
            $resultado = [];

            // CONDIÇÃO verificar quais são os valores das VARIAVEI_VIEW
            if ($peso > 0 && $altura > 0) {

                // CALULAR imc
                $imc = $peso / ($altura ** 2);

                // ARREDONDAR [ round(variavel, casas decimais) ]
                $resultado["imc"] = round($imc, 2);

                // SWITCH CASE para determinar em qual categoria o imc se encaixa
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

                        $resultado["faixa"] = "Baixo Peso ";
                        break;
                    
                    case ($imc >= 18.5 && $imc <=24.9):
                        $resultado["faixa"] = "Peso Normal";
                        break;

                    case ($imc >= 25 && $imc <= 29.9):
                        $resultado["faixa"] = "Sobrepeso";
                        break;
                    
                    case ($imc >= 30 && $imc <= 34.9):
                        $resultado["faixa"] = "Obesidade";
                        break;

                    case ($imc >= 35 && $imc <= 39.9):
                        $resultado["faixa"] = " Obesidade Grau I";
                        break;

                    case ($imc >= 40):
                        $resultado["faixa"] = "Obesidade Grau III";
                        break;

                    default:
                        $resultado ["faixa"] = "Algo Deu Errado, Tente Novamente!";
                        break;
                }

            } else {
                    $resultado["faixa"] = "O peso e a altura devem ser valores positivos.";
            }

        } else {
            $resultado["faixa"] = "O peso e a altura devem ser valores positivos.";
        }
        
        return $resultado;
    }    

    # enviar dados para MODEL
    public function enviar_Dados($peso, $altura){

        //instanciar o objeto
        $model = new imc_Model();
        
        //METODO do objeto -> PASSANDO os parametros para o metodo do objeto
        $resultadoModel = $model->processar_Dados($peso, $altura);

        //return resultado
        return $resultadoModel;
    }

    # pegar dados do Model
    public function pegar_Dados(){

        //instanciando o objeto
        $model = new imc_Model();

        //RETORNANDO RESULTADO DO METODO do objeto -> PEGANDO os resultados do metodo do objeto
        return $model->selecionar_Dados();
    }


}

?>      
        

# logica de sanitização;

# logica de calculo imc;

# logica de categorias do imc;
 
# retornar resultado;
// logs de erro
        // RETURN resultados