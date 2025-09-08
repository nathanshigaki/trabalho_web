<?php
// Usa o caminho absoluto a partir da raiz do servidor
require_once $_SERVER['DOCUMENT_ROOT'] . '/trabalho_web/includes/functions.php';

// Lógica para excluir uma raça (se o formulário for submetido)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excluir_id'])) {
    $conn = conectar();
    $stmt = $conn->prepare("DELETE FROM Raça WHERE id_raca = ?");

    if ($stmt->execute([$_POST['excluir_id']])) {
        exibirMensagem("Raça excluída com sucesso!");
    } else {
        exibirMensagem("Erro ao excluir raça.", "error");
    }
    // Redireciona para a página de listagem de raças
    header('Location: ' . BASE_URL . '/index.php?page=raca_listar');
    exit;
}

// Lógica para buscar todas as raças
$conn = conectar();
$racas = $conn->query("SELECT * FROM Raça ORDER BY nome_raca ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="listagem">
    <h2>Listar Raças</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome da Raça</th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($racas) > 0): ?>
                <?php foreach ($racas as $raca): ?>
                    <tr>
                        <td><?= htmlspecialchars($raca['id_raca']) ?></td>
                        <td><?= htmlspecialchars($raca['nome_raca']) ?></td>
                        <td><?= htmlspecialchars($raca['descricao']) ?></td>
                        <td>
                            <form action="listar.php" method="post"
                                onsubmit="return confirm('Tem certeza que deseja excluir esta raça?');">
                                <input type="hidden" name="excluir_id" value="<?= htmlspecialchars($raca['id_raca']) ?>">
                                <button type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Nenhuma raça encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>