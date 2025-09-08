<?php
require_once '../includes/functions.php';

// Verifica se a requisição foi feita via POST (segurança)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verifica se o ID do personagem foi enviado
    if (isset($_POST['excluir_id'])) {
        $id = $_POST['excluir_id'];

        // Chama a função que exclui o personagem do banco de dados e a imagem do servidor
        if (excluirPersonagem($id)) {
            exibirMensagem("Personagem excluído com sucesso!");
        } else {
            exibirMensagem("Erro ao excluir o personagem. Ele pode não existir.", "error");
        }
    } else {
        exibirMensagem("ID de personagem não fornecido para exclusão.", "error");
    }
} else {
    exibirMensagem("Acesso inválido.", "error");
}

// Redireciona de volta para a página de listagem
header('Location: listar.php');
exit;
?>