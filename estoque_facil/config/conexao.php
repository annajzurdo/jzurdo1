<?php
// Conexão com o banco de dados
try{
    $conexao = new PDO(
        "mysql: host=127.0.0.1; dbname=db_estoque; charset=utf8mb4", "root", "");
}
// Caso ocorra algum erro na conexão, será exibida uma mensagem de erro
catch (PDOException $erro){
    die("Erro ao conectar o servidor");
}
