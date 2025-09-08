<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/trabalho_web/includes/functions.php';

// Lógica de processamento do formulário para cadastrar a classe
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nome_classe']) && isset($_POST['descricao'])) {
        $nome = $_POST['nome_classe'];
        $descricao = $_POST['descricao'];

        $conn = conectar();
        $stmt = $conn->prepare("INSERT INTO Classe (nome_classe, descricao) VALUES (?, ?)");

        if ($stmt->execute([$nome, $descricao])) {
            exibirMensagem("Classe cadastrada com sucesso!");
        } else {
            exibirMensagem("Erro ao cadastrar classe.", "error");
        }
    } else {
        exibirMensagem("Dados inválidos para o cadastro da classe.", "error");
    }
    // Redireciona para a página de listagem de raças
    header('Location: ' . BASE_URL . '/index.php?page=classe_listar');
    exit;
}
?>