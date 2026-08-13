<?php
// Passo 1: Conectar
$servername = "localhost"; // Nome do servidor
$username = "root"; // Nome de usuário
$password = ""; // Senha para quem for utilizar o phpmyadmin do xamp nao tem senha
$dbname = "aula2905"; // Nome do banco de dados

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Passo 2: Receber dados do formulário com segurança (evita erros se o campo estiver vazio)
$nome       = $_POST['nome'] ?? '';
$sobrenome  = $_POST['sobrenome'] ?? '';
$endereco   = $_POST['endereco'] ?? '';
$telefone   = $_POST['telefone'] ?? '';
$comentario = $_POST['comentario'] ?? '';

// Passo 3: Inserir dados de forma segura usando Prepared Statements
// Nota: Removeu-se a coluna 'codigo' pois ela deve ser AUTO_INCREMENT no MySQL
$sql = "INSERT INTO cadastro (nome, sobrenome, endereco, telefone, comentario)
 VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if ($stmt) {
    // Vincula os parâmetros ("sssss" indica que são 5 variáveis do tipo string)
   $stmt->bind_param("sssss", $nome, $sobrenome, $endereco, $telefone, 
   $comentario);
        // Executa a consulta com os dados protegidos
    if ($stmt->execute()) {
        echo "Dados inseridos com sucesso!";
    } else {
        echo "Erro ao inserir dados: " . $stmt->error;
    }
    // Fecha a declaração preparada
    $stmt->close();
} else {
    echo "Erro na preparação da consulta: " . $conn->error;
}
// Passo 4: Fechar conexão
$conn->close();
?>