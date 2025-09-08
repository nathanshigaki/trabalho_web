<?php
require_once '../includes/functions.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $personagem = buscarPersonagem($id);

    if (!$personagem) {
        exibirMensagem("Personagem não encontrado.", "error");
        header('Location: listar.php');
        exit;
    }
} else {
    exibirMensagem("ID de personagem não fornecido.", "error");
    header('Location: listar.php');
    exit;
}

$pagina = 'personagens/visualizar';
include '../index.php';
?>

<div class="detalhes-personagem">
    <h2>Ficha de Personagem: <?= htmlspecialchars($personagem['nome']) ?></h2>

    <div style="text-align: center; margin-bottom: 20px;">
        <img src="../uploads/imagens/<?= htmlspecialchars($personagem['imagem']) ?>"
            alt="Imagem de <?= htmlspecialchars($personagem['nome']) ?>"
            style="max-width: 300px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    </div>

    <div class="info-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
        <div class="info-box">
            <h4>Informações Básicas</h4>
            <p><strong>Nome:</strong> <?= htmlspecialchars($personagem['nome']) ?></p>
            <p><strong>Nível:</strong> <?= htmlspecialchars($personagem['nivel']) ?></p>
            <p><strong>Raça:</strong> <?= htmlspecialchars($personagem['nome_raca']) ?></p>
            <p><strong>Classe:</strong> <?= htmlspecialchars($personagem['nome_classe']) ?></p>
            <p><strong>Pontos de Vida (PV):</strong> <?= htmlspecialchars($personagem['pv_max']) ?></p>
            <p><strong>Pontos de Mana (PM):</strong> <?= htmlspecialchars($personagem['pm_max']) ?></p>
        </div>
        <div class="info-box">
            <h4>Atributos</h4>
            <p><strong>Força:</strong> <?= htmlspecialchars($personagem['forca']) ?></p>
            <p><strong>Destreza:</strong> <?= htmlspecialchars($personagem['destreza']) ?></p>
            <p><strong>Constituição:</strong> <?= htmlspecialchars($personagem['constituicao']) ?></p>
            <p><strong>Inteligência:</strong> <?= htmlspecialchars($personagem['inteligencia']) ?></p>
            <p><strong>Sabedoria:</strong> <?= htmlspecialchars($personagem['sabedoria']) ?></p>
            <p><strong>Carisma:</strong> <?= htmlspecialchars($personagem['carisma']) ?></p>
        </div>
    </div>

    <div class="acoes" style="margin-top: 20px;">
        <h3>Ações</h3>
        <a href="editar.php?id=<?= htmlspecialchars($personagem['id_personagem']) ?>" class="btn-acao">
            Editar
        </a>
        <form action="excluir.php" method="post" style="display:inline;">
            <input type="hidden" name="excluir_id" value="<?= htmlspecialchars($personagem['id_personagem']) ?>">
            <button type="submit" class="btn-acao"
                onclick="return confirm('Tem certeza que deseja excluir este personagem?');">
                Excluir
            </button>
        </form>
    </div>
</div>