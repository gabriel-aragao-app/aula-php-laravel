<?php
#importando as configurações de conexão do banco de dados
require "../config/database.php";

#criando class
        //objeto imc_model
class imc_Model {

    //metodo publico INSERT NO BANCO
    public function processar_Dados($peso, $altura) {
        global $con;

        $sql = "INSERT INTO imc (peso, altura) VALUES ('$peso', '$altura')";

        if ($con->query($sql) === TRUE) {
            $data = array('status' => 'Inserido com sucesso');

        }else {
            $data = array('status' => 'erro', 'mensagem' => $con->error);
        }

        return $data;
    }

    public function selecionar_Dados( ) {
        global $con;

        $dados = [];

        $query = "SELECT * FROM imc";
        $resultadoBanco = mysqli_query($con, $query);

       

        // CONDIÇÃO: só será feita a consulta de dados se o banco tiver apartir de 1 linha na tabela;
        if( mysqli_num_rows($resultadoBanco) > 0) {
            //repete a consulta
            while($row = mysqli_fetch_array($resultadoBanco)){

                $dados[] = array(
                    'id' => $row['id'],
                    'peso' => $row['peso'],
                    'altura' => $row['altura']
                );
            }
        }

        mysqli_close($con);

        return $dados;

    }
}

?>