<div class="formulario">
    <h2>Cadastrar Raça</h2>
    <form action="<?= BASE_URL ?>/racas/cadastrar_processar.php" method="post">
        <label for="nome_raca">Nome da Raça:</label>
        <input type="text" name="nome_raca" required><br><br>
        <label for="descricao">Descrição:</label>
        <textarea name="descricao"></textarea><br><br>
        <button type="submit">Salvar Raça</button>
    </form>
</div>