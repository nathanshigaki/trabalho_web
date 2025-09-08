<?php
// Inclui o arquivo de funções
require_once 'includes/functions.php';

// Verifica a página a ser exibida, o padrão é 'home'
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Verifica se há mensagens na sessão para exibir
if (isset($_SESSION['mensagem'])) {
    $mensagem = $_SESSION['mensagem'];
    $tipo = $_SESSION['tipo_mensagem'];
    unset($_SESSION['mensagem']);
    unset($_SESSION['tipo_mensagem']);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tormenta20 - Gerenciamento de Personagens</title>
    <base href="<?= BASE_URL ?>/">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>Tormenta20 - Sistema de Personagens</h1>
            <h2>Gerenciamento e Visualização</h2>
        </header>
        <nav>
            <h3>MENU</h3>
            <a href="index.php?page=home">Página Inicial</a>
            <hr>
            <a href="index.php?page=personagem_cadastrar">Cadastrar Personagem</a>
            <a href="index.php?page=personagem_listar">Listar Personagens</a>
            <hr>
            <a href="index.php?page=raca_cadastrar">Cadastrar Raça</a>
            <a href="index.php?page=raca_listar">Listar Raças</a>
            <hr>
            <a href="index.php?page=classe_cadastrar">Cadastrar Classe</a>
            <a href="index.php?page=classe_listar">Listar Classes</a>
        </nav>
        <main>
            <?php
            if (isset($mensagem)) {
                echo "<p style='padding: 10px; border-radius: 5px; color: white; background-color: " . ($tipo == 'success' ? 'green' : 'red') . "'>$mensagem</p>";
            }

            switch ($page) {
                case 'personagem_cadastrar':
                    include 'personagens/cadastrar.php';
                    break;
                case 'personagem_listar':
                    include 'personagens/listar.php';
                    break;
                case 'raca_cadastrar':
                    include 'racas/cadastrar.php';
                    break;
                case 'raca_listar':
                    include 'racas/listar.php';
                    break;
                case 'classe_cadastrar':
                    include 'classes/cadastrar.php';
                    break;
                case 'classe_listar':
                    include 'classes/listar.php';
                    break;
                case 'home':
                default:
                    include 'home.php';
                    break;
            }
            ?>
        </main>
        <footer>
            <p>Trabalho desenvolvido como avaliação prática para a disciplina de Programação Web.</p>
        </footer>
    </div>
</body>

</html>