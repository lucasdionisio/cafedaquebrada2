<?php
// Conexão com o banco
$host = 'localhost';
$usuario = 'root';
$senha = '';
$banco = 'cafedequebrada';

$conn = new mysqli($host, $usuario, $senha, $banco);
$conn->set_charset("utf8mb4");

// Verifica conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Recebe os dados do formulário
$nome = $conn->real_escape_string($_POST['nome']);
$email = $conn->real_escape_string($_POST['email']);
$telefone = $conn->real_escape_string($_POST['telefone']); // Adicionado
$mensagem = $conn->real_escape_string($_POST['mensagem']);

// Insere no banco
$sql = "INSERT INTO contato (nome, email, telefone, mensagem) VALUES ('$nome', '$email', '$telefone', '$mensagem')";

if ($conn->query($sql) === TRUE) {
    // Sucesso
    echo "<script>
        alert('Mensagem enviada com sucesso! Obrigado pelo contato 😊');
        window.location.href = 'index.html';
    </script>";
} else {
    // Erro
    echo "<script>
        alert('Erro ao enviar mensagem. Tente novamente mais tarde.');
        window.location.href = 'contato.html';
    </script>";
}

$conn->close();
?>
