<?php
require_once '../includes/functions.php';

// PARTE 1: Lógica para processar a exclusão (requisição POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excluir_id'])) {
    if (excluirPersonagem($_POST['excluir_id'])) {
        exibirMensagem("Personagem excluído com sucesso!");
    } else {
        exibirMensagem("Erro ao excluir o personagem.", "error");
    }
    // Redireciona para a mesma página para evitar re-envio do formulário
    header('Location: listar.php');
    exit;
}

// PARTE 2: Lógica para listar os personagens
// Pega os parâmetros de nível da URL, se existirem
$min_nivel = isset($_GET['min_nivel']) ? $_GET['min_nivel'] : null;
$max_nivel = isset($_GET['max_nivel']) ? $_GET['max_nivel'] : null;

$personagens = listarPersonagens($min_nivel, $max_nivel);

// Reutiliza o layout principal
$pagina = 'personagens/listar';
include '../index.php';
?>

<h2>Lista de Personagens</h2>
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Imagem</th>
            <th>Nome</th>
            <th>Nível</th>
            <th>Raça</th>
            <th>Classe</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($personagens as $p): ?>
        <tr>
            <td><?= $p['id_personagem'] ?></td>
            <td><img src="../uploads/imagens/<?= $p['imagem'] ?>" alt="<?= $p['nome'] ?>" width="50"></td>
            <td><?= $p['nome'] ?></td>
            <td><?= $p['nivel'] ?></td>
            <td><?= $p['nome_raca'] ?></td>
            <td><?= $p['nome_classe'] ?></td>
            <td>
                <a href="visualizar.php?id=<?= $p['id_personagem'] ?>">Visualizar</a> |
                <a href="editar.php?id=<?= $p['id_personagem'] ?>">Editar</a> |
                <form action="listar.php" method="post" style="display:inline;">
                    <input type="hidden" name="excluir_id" value="<?= $p['id_personagem'] ?>">
                    <button type="submit" onclick="return confirm('Tem certeza que deseja excluir?');">Excluir</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>