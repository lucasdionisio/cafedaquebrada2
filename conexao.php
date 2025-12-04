<?php
$servidor = "localhost";
$usuario = "root"; // usuário padrão do XAMPP
$senha = ""; // senha padrão em branco
$banco = "db_cafe"; // ou "cafedequebrada", dependendo do nome que você criou

// Cria conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Define o charset para evitar problemas com acentuação
$conexao->set_charset("utf8mb4");

// Verifica conexão
if ($conexao->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conexao->connect_error);
}
?>
