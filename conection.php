<?php
// Inicia o código PHP
$host = "localhost";
// Define o endereço do servidor do banco

$porta = "3309";
// Define a porta do MySQL
// A porta padrão é 3306, mas aqui estamos usando 3309

$banco = "formcontrol";
// Nome do banco de dados

$usuario = "root";
// Usuário do banco

$senha = "";
// Senha do banco

try {
    // Tenta realizar a conexão
    $pdo = new PDO("mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",$usuario,$senha);
    // Cria a conexão PDO com:
    // host -> servidor
    // port -> porta do MySQL
    // dbname -> nome do banco
    // charset -> padrão de caracteres UTF-8

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Configura o PDO para mostrar erros como exceções

    // echo "Conexão realizada com sucesso!";
    // Mensagem de sucesso (comentada)

} catch (PDOException $e) {
    // Captura erros da conexão
    die("Erro ao conectar com o banco de dados: " . $e->getMessage());
    // Mostra a mensagem de erro e encerra o programa
}
?>