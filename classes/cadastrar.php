<div class="formulario">
    <h2>Cadastrar Classe</h2>
    <form action="<?= BASE_URL ?>/classes/cadastrar_processar.php" method="post">
        <label for="nome_classe">Nome da Classe:</label>
        <input type="text" name="nome_classe" required><br><br>
        <label for="descricao">Descrição:</label>
        <textarea name="descricao"></textarea><br><br>
        <button type="submit">Salvar Classe</button>
    </form>
</div>