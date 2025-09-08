<?php
require_once 'config.php';

session_start();

function conectar()
{
    global $conn;
    return $conn;
}

function exibirMensagem($mensagem, $tipo = 'success')
{
    $_SESSION['mensagem'] = $mensagem;
    $_SESSION['tipo_mensagem'] = $tipo;
}

function listarClasses()
{
    $conn = conectar();
    $stmt = $conn->query("SELECT * FROM Classe ORDER BY nome_classe ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function cadastrarRaca($nome, $descricao)
{
    $conn = conectar();
    $stmt = $conn->prepare("INSERT INTO Raça (nome_raca, descricao) VALUES (?, ?)");
    return $stmt->execute([$nome, $descricao]);
}

function listarRacass()
{
    $conn = conectar();
    $stmt = $conn->query("SELECT * FROM Raça ORDER BY nome_raca ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function excluirRaca($id)
{
    $conn = conectar();
    $stmt = $conn->prepare("DELETE FROM Raça WHERE id_raca = ?");
    return $stmt->execute([$id]);
}

function uploadImagem($arquivo)
{
    $diretorio = __DIR__ . '/../uploads/imagens/';
    if (!is_dir($diretorio)) {
        mkdir($diretorio, 0777, true);
    }
    $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
    $nome_unico = uniqid() . '.' . $extensao;
    $caminho_salvo = $diretorio . $nome_unico;

    if (move_uploaded_file($arquivo['tmp_name'], $caminho_salvo)) {
        return $nome_unico;
    }
    return false;
}

function cadastrarPersonagem($dados, $imagem_nome)
{
    $conn = conectar();
    $stmt = $conn->prepare("INSERT INTO Personagem (nome, nivel, pv_max, pm_max, imagem, raca_id, classe_id, forca, destreza, constituicao, inteligencia, sabedoria, carisma) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([
        $dados['nome'],
        $dados['nivel'],
        $dados['pv_max'],
        $dados['pm_max'],
        $imagem_nome,
        $dados['raca_id'],
        $dados['classe_id'],
        $dados['forca'],
        $dados['destreza'],
        $dados['constituicao'],
        $dados['inteligencia'],
        $dados['sabedoria'],
        $dados['carisma']
    ]);
}


function listarPersonagens($min_nivel = null, $max_nivel = null)
{
    $conn = conectar();
    $sql = "SELECT p.*, r.nome_raca, c.nome_classe FROM Personagem p JOIN Raça r ON p.raca_id = r.id_raca JOIN Classe c ON p.classe_id = c.id_classe";

    if ($min_nivel !== null && $max_nivel !== null) {
        $sql .= " WHERE p.nivel BETWEEN ? AND ?";
    }

    $sql .= " ORDER BY p.nome ASC";

    $stmt = $conn->prepare($sql);

    if ($min_nivel !== null && $max_nivel !== null) {
        $stmt->execute([$min_nivel, $max_nivel]);
    } else {
        $stmt->execute();
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarPersonagem($id)
{
    $conn = conectar();
    $stmt = $conn->prepare("SELECT p.*, r.nome_raca, c.nome_classe FROM Personagem p JOIN Raça r ON p.raca_id = r.id_raca JOIN Classe c ON p.classe_id = c.id_classe WHERE p.id_personagem = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarPersonagem($id, $dados, $imagem_nome = null)
{
    $conn = conectar();
    if ($imagem_nome) {
        $stmt = $conn->prepare("UPDATE Personagem SET nome = ?, nivel = ?, pv_max = ?, pm_max = ?, imagem = ?, raca_id = ?, classe_id = ?, forca = ?, destreza = ?, constituicao = ?, inteligencia = ?, sabedoria = ?, carisma = ? WHERE id_personagem = ?");
        return $stmt->execute([
            $dados['nome'],
            $dados['nivel'],
            $dados['pv_max'],
            $dados['pm_max'],
            $imagem_nome,
            $dados['raca_id'],
            $dados['classe_id'],
            $dados['forca'],
            $dados['destreza'],
            $dados['constituicao'],
            $dados['inteligencia'],
            $dados['sabedoria'],
            $dados['carisma'],
            $id
        ]);
    } else {
        $stmt = $conn->prepare("UPDATE Personagem SET nome = ?, nivel = ?, pv_max = ?, pm_max = ?, raca_id = ?, classe_id = ?, forca = ?, destreza = ?, constituicao = ?, inteligencia = ?, sabedoria = ?, carisma = ? WHERE id_personagem = ?");
        return $stmt->execute([
            $dados['nome'],
            $dados['nivel'],
            $dados['pv_max'],
            $dados['pm_max'],
            $dados['raca_id'],
            $dados['classe_id'],
            $dados['forca'],
            $dados['destreza'],
            $dados['constituicao'],
            $dados['inteligencia'],
            $dados['sabedoria'],
            $dados['carisma'],
            $id
        ]);
    }
}

function excluirPersonagem($id)
{
    $conn = conectar();
    $personagem = buscarPersonagem($id);
    if ($personagem) {
        // Excluir a imagem do diretório
        $caminho_imagem = __DIR__ . '/../uploads/imagens/' . $personagem['imagem'];
        if (file_exists($caminho_imagem)) {
            unlink($caminho_imagem);
        }
        $stmt = $conn->prepare("DELETE FROM Personagem WHERE id_personagem = ?");
        return $stmt->execute([$id]);
    }
    return false;
}
?>