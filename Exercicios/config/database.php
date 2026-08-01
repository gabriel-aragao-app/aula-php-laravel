<?php
//configurações do banco
$hostname = "localhost";
$username = "root";
$password = "root";
$dbname =  "imc_Banco";
$port = 3306;

//criando conexão
$con = mysqli_connect($hostname, $username, $password, $dbname, $port)
        or  // se a conexão morrer
            die("<html>
                    <script language='JavaScript'>
                        alert('Não foi possivel conectar ao banco de dados! Por favor, tente novamente.');
                    </script>
            </html>");

//Verifica tem falha na conexão
if (!$con) {
    // se a conexão morrer
    die("Falha na conexão: " . mysqli_connect_error());
}

?>