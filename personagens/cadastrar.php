<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/trabalho_web/includes/functions.php';

// Lógica de processamento do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validação de nível do lado do servidor
    if ($_POST['nivel'] > 20 || $_POST['nivel'] < 0) {
        exibirMensagem("O nível deve ser entre 0 e 20.", "error");
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    $imagem_nome = uploadImagem($_FILES['imagem']);
    if ($imagem_nome) {
        if (cadastrarPersonagem($_POST, $imagem_nome)) {
            exibirMensagem("Personagem cadastrado com sucesso!");
        } else {
            exibirMensagem("Erro ao cadastrar personagem no banco.", "error");
        }
    } else {
        exibirMensagem("Erro no upload da imagem.", "error");
    }
    header('Location: ../index.php');
    exit;
}

// Carrega as raças do banco de dados
$racas = listarRacass();

// Carrega as classes do banco de dados
$classes = listarClasses();
?>

<div class="formulario">
    <h2>Cadastrar Personagem</h2>
    <form action="cadastrar.php" method="post" enctype="multipart/form-data">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" required><br><br>

        <label for="nivel">Nível:</label>
        <input type="number" name="nivel" id="inputNivel" value="1" min="0" max="20" required><br><br>

        <label for="pv_max">Pontos de Vida (PV):</label>
        <input type="number" name="pv_max" min="0" required><br><br>

        <label for="pm_max">Pontos de Mana (PM):</label>
        <input type="number" name="pm_max" min="0" required><br><br>

        <label for="raca_id">Raça:</label>
        <select name="raca_id" required>
            <option value="">Selecione uma raça</option>
            <?php foreach ($racas as $r): ?>
                <option value="<?= $r['id_raca'] ?>"><?= $r['nome_raca'] ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="classe_id">Classe:</label>
        <select name="classe_id" required>
            <option value="">Selecione uma classe</option>
            <?php foreach ($classes as $c): ?>
                <option value="<?= $c['id_classe'] ?>"><?= $c['nome_classe'] ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <hr>
        <h3>Atributos</h3>
        <label for="forca">Força:</label>
        <input type="number" name="forca" value="10" min="1" max="20" required><br><br>

        <label for="destreza">Destreza:</label>
        <input type="number" name="destreza" value="10" min="1" max="20" required><br><br>

        <label for="constituicao">Constituição:</label>
        <input type="number" name="constituicao" value="10" min="1" max="20" required><br><br>

        <label for="inteligencia">Inteligência:</label>
        <input type="number" name="inteligencia" value="10" min="1" max="20" required><br><br>

        <label for="sabedoria">Sabedoria:</label>
        <input type="number" name="sabedoria" value="10" min="1" max="20" required><br><br>

        <label for="carisma">Carisma:</label>
        <input type="number" name="carisma" value="10" min="1" max="20" required><br><br>

        <label for="imagem">Foto do Personagem:</label>
        <input type="file" name="imagem" required><br><br>

        <button type="submit">Salvar Personagem</button>
    </form>
</div>