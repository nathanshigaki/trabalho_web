<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/trabalho_web/includes/functions.php';

// Lógica para excluir uma classe (se o formulário for submetido)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excluir_id'])) {
    $conn = conectar();
    $stmt = $conn->prepare("DELETE FROM Classe WHERE id_classe = ?");

    if ($stmt->execute([$_POST['excluir_id']])) {
        exibirMensagem("Classe excluída com sucesso!");
    } else {
        exibirMensagem("Erro ao excluir classe.", "error");
    }
    header('Location: ' . BASE_URL . '/index.php?page=classe_listar');
    exit;
}

// Lógica para buscar todas as classes
$conn = conectar();
$classes = $conn->query("SELECT * FROM Classe ORDER BY nome_classe ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="listagem">
    <h2>Listar Classes</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome da Classe</th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($classes) > 0): ?>
                <?php foreach ($classes as $classe): ?>
                    <tr>
                        <td><?= htmlspecialchars($classe['id_classe']) ?></td>
                        <td><?= htmlspecialchars($classe['nome_classe']) ?></td>
                        <td><?= htmlspecialchars($classe['descricao']) ?></td>
                        <td>
                            <form action="listar.php" method="post"
                                onsubmit="return confirm('Tem certeza que deseja excluir esta classe?');">
                                <input type="hidden" name="excluir_id" value="<?= htmlspecialchars($classe['id_classe']) ?>">
                                <button type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Nenhuma classe encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>