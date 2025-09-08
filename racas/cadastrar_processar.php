<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/trabalho_web/includes/functions.php';

// Lógica de processamento do formulário para cadastrar a raça
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nome_raca']) && isset($_POST['descricao'])) {
        $nome = $_POST['nome_raca'];
        $descricao = $_POST['descricao'];

        $conn = conectar();
        $stmt = $conn->prepare("INSERT INTO Raça (nome_raca, descricao) VALUES (?, ?)");

        if ($stmt->execute([$nome, $descricao])) {
            exibirMensagem("Raça cadastrada com sucesso!");
        } else {
            exibirMensagem("Erro ao cadastrar raça.", "error");
        }
    } else {
        exibirMensagem("Dados inválidos para o cadastro da raça.", "error");
    }
    // Redireciona para a página de listagem de raças
    header('Location: ' . BASE_URL . '/index.php?page=raca_listar');
    exit;
}
?>