<?php
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_personagem'];
    $dados = $_POST;
    $imagem_nome = null;

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $imagem_nome = uploadImagem($_FILES['imagem']);
        if ($imagem_nome === false) {
            exibirMensagem("Erro ao fazer upload da imagem.", "error");
            header("Location: editar.php?id=$id");
            exit;
        }
    }

    if (atualizarPersonagem($id, $dados, $imagem_nome)) {
        exibirMensagem("Personagem atualizado com sucesso!");
    } else {
        exibirMensagem("Erro ao atualizar personagem.", "error");
    }
    
    header("Location: visualizar.php?id=$id");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $personagem = buscarPersonagem($_GET['id']);
    
    if (!$personagem) {
        exibirMensagem("Personagem não encontrado.", "error");
        header('Location: listar.php');
        exit;
    }
    
    $racas = listarRacass();
    $classes = listarClasses();

    $pagina = 'personagens/editar';
    include '../index.php';
} else {
    exibirMensagem("ID de personagem não fornecido.", "error");
    header('Location: listar.php');
    exit;
}
?>

<div class="formulario">
    <h2>Editar Personagem: <?= htmlspecialchars($personagem['nome']) ?></h2>
    <form action="editar.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_personagem" value="<?= htmlspecialchars($personagem['id_personagem']) ?>">
        
        <label for="nome">Nome:</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($personagem['nome']) ?>" required><br><br>
        
        <label for="nivel">Nível:</label>
        <input type="number" name="nivel" value="<?= htmlspecialchars($personagem['nivel']) ?>" min="0" max="20" required><br><br>
        
        <label for="pv_max">Pontos de Vida (PV):</label>
        <input type="number" name="pv_max" value="<?= htmlspecialchars($personagem['pv_max']) ?>" min="0" required><br><br>
        
        <label for="pm_max">Pontos de Mana (PM):</label>
        <input type="number" name="pm_max" value="<?= htmlspecialchars($personagem['pm_max']) ?>" min="0" required><br><br>

        <label for="raca_id">Raça:</label>
        <select name="raca_id" required>
            <?php foreach ($racas as $r): ?>
                <option value="<?= htmlspecialchars($r['id_raca']) ?>" <?= ($r['id_raca'] == $personagem['raca_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['nome_raca']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="classe_id">Classe:</label>
        <select name="classe_id" required>
            <?php foreach ($classes as $c): ?>
                <option value="<?= htmlspecialchars($c['id_classe']) ?>" <?= ($c['id_classe'] == $personagem['classe_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nome_classe']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <hr>
        <h3>Atributos</h3>
        <label for="forca">Força:</label>
        <input type="number" name="forca" value="<?= htmlspecialchars($personagem['forca']) ?>" min="1" max="20" required><br><br>

        <label for="destreza">Destreza:</label>
        <input type="number" name="destreza" value="<?= htmlspecialchars($personagem['destreza']) ?>" min="1" max="20" required><br><br>

        <label for="constituicao">Constituição:</label>
        <input type="number" name="constituicao" value="<?= htmlspecialchars($personagem['constituicao']) ?>" min="1" max="20" required><br><br>

        <label for="inteligencia">Inteligência:</label>
        <input type="number" name="inteligencia" value="<?= htmlspecialchars($personagem['inteligencia']) ?>" min="1" max="20" required><br><br>

        <label for="sabedoria">Sabedoria:</label>
        <input type="number" name="sabedoria" value="<?= htmlspecialchars($personagem['sabedoria']) ?>" min="1" max="20" required><br><br>

        <label for="carisma">Carisma:</label>
        <input type="number" name="carisma" value="<?= htmlspecialchars($personagem['carisma']) ?>" min="1" max="20" required><br><br>

        <label for="imagem">Foto do Personagem Atual:</label><br>
        <img src="../uploads/imagens/<?= htmlspecialchars($personagem['imagem']) ?>" alt="Imagem atual do personagem" width="150"><br><br>

        <label for="nova_imagem">Escolher nova foto:</label><br>
        <input type="file" name="imagem"><br><br>

        <button type="submit">Salvar Alterações</button>
    </form>
</div>