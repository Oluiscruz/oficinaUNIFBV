<?php
// sobre.php - CRUD de "Sobre a Oficina"

require_once 'db.php';
include 'header.php';

$mensagem = '';
$upload_dir = 'uploads/'; // Pasta de upload
$acao = $_GET['acao'] ?? 'listar'; // Ação padrão

// --- FUNÇÕES DE PROCESSAMENTO ---

// Função para processar o upload
function processar_upload($file_array, $upload_dir)
{
    $nome_arquivo = '';

    if ($file_array['error'] === UPLOAD_ERR_OK) {
        $extensao = strtolower(pathinfo($file_array['name'], PATHINFO_EXTENSION));
        $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($extensao, $extensoes_permitidas)) {
            return ['erro' => "Extensão '{$extensao}' não permitida. Use: " . implode(', ', $extensoes_permitidas)];
        }

        // Gera um nome único para o arquivo
        $nome_arquivo = uniqid('foto_') . '.' . $extensao;
        $caminho_completo = $upload_dir . $nome_arquivo;

        // Move o arquivo temporário para o destino final
        if (move_uploaded_file($file_array['tmp_name'], $caminho_completo)) {
            return ['sucesso' => $caminho_completo];
        } else {
            return ['erro' => 'Erro ao mover o arquivo de upload. Verifique as permissões da pasta "uploads/".'];
        }
    } elseif ($file_array['error'] === UPLOAD_ERR_NO_FILE) {
        // Se for edição e o usuário não enviou novo arquivo, apenas retorna vazio
        return ['nenhum' => true];
    } else {
        return ['erro' => 'Erro no upload do arquivo. Código: ' . $file_array['error']];
    }
}

// Lógica de Processamento do Formulário (Criar/Editar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $id = $_POST['id'] ?? null;

    // Validação básica
    if (empty($titulo) || empty($descricao)) {
        $mensagem = "<p style='color: red;'>Erro: Título e Descrição são campos obrigatórios.</p>";
        // Se for erro, força voltar para a ação de 'criar' ou 'editar'
        $acao = $id ? 'editar' : 'criar';
    } else {
        try {
            $resultado_upload = processar_upload($_FILES['foto'] ?? [], $upload_dir);
            $foto_path = null;

            if (isset($resultado_upload['erro'])) {
                $mensagem = "<p style='color: red;'>Erro no Upload: " . htmlspecialchars($resultado_upload['erro']) . "</p>";
                $acao = $id ? 'editar' : 'criar';
            } elseif (isset($resultado_upload['sucesso'])) {
                $foto_path = $resultado_upload['sucesso'];
            }

            // Ação de CRIAÇÃO
            if ($id === null || $id === '') {
                // A foto é obrigatória na criação
                if ($foto_path === null) {
                    $mensagem = "<p style='color: red;'>Erro: A foto é obrigatória para um novo registro.</p>";
                    $acao = 'criar';
                } else {
                    $stmt = $pdo->prepare("INSERT INTO sobre (titulo, descricao, foto_path) VALUES (?, ?, ?)");
                    $stmt->execute([$titulo, $descricao, $foto_path]);
                    $mensagem = "<p style='color: green;'>Registro criado com sucesso!</p>";
                    $acao = 'listar'; // Volta para a listagem
                }

                // Ação de EDIÇÃO
            } else {
                $sql = "UPDATE sobre SET titulo = ?, descricao = ?";
                $params = [$titulo, $descricao, $id];

                if ($foto_path) {
                    // Se nova foto foi enviada, inclui no update
                    $sql .= ", foto_path = ?";
                    $params = [$titulo, $descricao, $foto_path, $id];

                    // Busca o caminho da foto antiga para exclusão (Opcional, mas recomendado)
                    $stmt_old = $pdo->prepare("SELECT foto_path FROM sobre WHERE id = ?");
                    $stmt_old->execute([$id]);
                    $old_path = $stmt_old->fetchColumn();
                    if ($old_path && file_exists($old_path) && $old_path !== $foto_path) {
                        unlink($old_path); // Exclui a foto antiga
                    }
                }

                $sql .= " WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);

                $mensagem = "<p style='color: green;'>Registro atualizado com sucesso!</p>";
                $acao = 'listar'; // Volta para a listagem
            }

        } catch (PDOException $e) {
            $mensagem = "<p style='color: red;'>Erro no Banco de Dados: " . $e->getMessage() . "</p>";
            // Se der erro, mantém a ação atual para reexibir o formulário
            $acao = $id ? 'editar' : 'criar';
        }
    }
}

// Lógica de Exclusão
if ($acao === 'excluir' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    try {
        // 1. Buscar o caminho da foto
        $stmt_path = $pdo->prepare("SELECT foto_path FROM sobre WHERE id = ?");
        $stmt_path->execute([$id]);
        $foto_para_excluir = $stmt_path->fetchColumn();

        // 2. Excluir o registro
        $stmt_del = $pdo->prepare("DELETE FROM sobre WHERE id = ?");
        $stmt_del->execute([$id]);

        // 3. Excluir o arquivo de foto, se existir
        if ($foto_para_excluir && file_exists($foto_para_excluir)) {
            unlink($foto_para_excluir);
        }

        $mensagem = "<p style='color: green;'>Registro e foto excluídos com sucesso!</p>";
        $acao = 'listar';

    } catch (PDOException $e) {
        $mensagem = "<p style='color: red;'>Erro ao excluir registro: " . $e->getMessage() . "</p>";
        $acao = 'listar';
    }
}

// --- VISUALIZAÇÃO DE CONTEÚDO ---
?>

<h2>Sobre a Oficina - CRUD</h2>

<?php echo $mensagem; // Exibe mensagens de sucesso/erro ?>

<?php if ($acao === 'listar'):
    // --- LISTAGEM ---
    try {
        $stmt = $pdo->query("SELECT id, titulo, foto_path, DATE_FORMAT(created_at, '%d/%m/%Y %H:%i') as data_cadastro FROM sobre ORDER BY id DESC");
        $registros = $stmt->fetchAll();
    } catch (PDOException $e) {
        $registros = [];
        $mensagem .= "<p style='color: red;'>Erro ao listar registros: " . $e->getMessage() . "</p>";
    }
    ?>

    <h3>Registros Cadastrados</h3>
    <p><a href="?acao=criar">Adicionar Novo Registro de Sobre a Oficina</a></p>

    <?php if (count($registros) > 0): ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Foto</th>
                    <th>Cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $reg): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reg['id']); ?></td>
                        <td><?php echo htmlspecialchars($reg['titulo']); ?></td>
                        <td><img src="<?php echo htmlspecialchars($reg['foto_path']); ?>" alt="Foto" width="50" height="35"></td>
                        <td><?php echo htmlspecialchars($reg['data_cadastro']); ?></td>
                        <td>
                            <a href="?acao=editar&id=<?php echo $reg['id']; ?>">Editar</a> |
                            <a href="?acao=excluir&id=<?php echo $reg['id']; ?>"
                                onclick="return confirm('Tem certeza que deseja excluir este registro e sua foto?');">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nenhum registro encontrado. Comece <a href="?acao=criar">adicionando um novo</a>!</p>
    <?php endif; ?>

<?php elseif ($acao === 'criar' || $acao === 'editar'):
    // --- FORMULÁRIO (CRIAR/EDITAR) ---
    $dados_registro = [
        'id' => '',
        'titulo' => '',
        'descricao' => '',
        'foto_path' => ''
    ];
    $is_edicao = false;

    // Se for edição, busca os dados
    if ($acao === 'editar' && isset($_GET['id'])) {
        $id_edicao = (int) $_GET['id'];
        try {
            $stmt = $pdo->prepare("SELECT id, titulo, descricao, foto_path FROM sobre WHERE id = ?");
            $stmt->execute([$id_edicao]);
            $dados = $stmt->fetch();

            if ($dados) {
                $dados_registro = $dados;
                $is_edicao = true;
            } else {
                $mensagem = "<p style='color: red;'>Registro não encontrado para edição.</p>";
                $acao = 'listar';
                // Garante que o restante do código não execute o formulário se o registro não existir
                if (isset($header_incluido)) {
                    include 'footer.php';
                }
                return;
            }

        } catch (PDOException $e) {
            $mensagem = "<p style='color: red;'>Erro ao buscar dados para edição: " . $e->getMessage() . "</p>";
            $acao = 'listar';
            if (isset($header_incluido)) {
                include 'footer.php';
            }
            return;
        }
    }

    // Se o formulário tiver erro de POST, preenche com os dados que o usuário enviou
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $mensagem) {
        $dados_registro['titulo'] = $_POST['titulo'] ?? '';
        $dados_registro['descricao'] = $_POST['descricao'] ?? '';
    }
    ?>

    <h3><?php echo $is_edicao ? 'Editar Registro' : 'Novo Registro'; ?></h3>
    <p><a href="sobre.php">Voltar para a Listagem</a></p>

    <form action="sobre.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($dados_registro['id']); ?>">

        <p>
            <label for="titulo">Título (Curto):</label><br>
            <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($dados_registro['titulo']); ?>"
                maxlength="150" size="50" required>
        </p>

        <p>
            <label for="descricao">Descrição (Texto Longo):</label><br>
            <textarea id="descricao" name="descricao" rows="10" cols="60"
                required><?php echo htmlspecialchars($dados_registro['descricao']); ?></textarea>
        </p>

        <p>
            <label for="foto">Foto (JPG, PNG, GIF, WEBP):</label><br>
            <input type="file" id="foto" name="foto" <?php echo $is_edicao ? '' : 'required'; ?>>

            <?php if ($is_edicao && $dados_registro['foto_path']): ?>
                <br>
                <small>Foto atual:</small><br>
                <img src="<?php echo htmlspecialchars($dados_registro['foto_path']); ?>" alt="Foto Atual" width="150"
                    height="100" border="1">
                <br>
                <small>Deixe em branco para manter a foto atual.</small>
            <?php endif; ?>
        </p>

        <p>
            <button type="submit"><?php echo $is_edicao ? 'Salvar Edição' : 'Cadastrar'; ?></button>
        </p>
    </form>
<?php endif; // Fim das ações do CRUD ?>

<?php
include 'footer.php';
?>