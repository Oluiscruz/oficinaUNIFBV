<?php
// index.php - Home

// Inclui o arquivo de conexão
require_once 'db.php';
// Inclui o cabeçalho com o menu
include 'header.php';

// Busca o último registro de 'sobre' (o maior ID)
try {
    $stmt = $pdo->query("SELECT titulo, descricao, foto_path FROM sobre ORDER BY id DESC LIMIT 1");
    $sobre_oficina = $stmt->fetch();
} catch (PDOException $e) {
    $error = "Erro ao buscar dados na Home: " . $e->getMessage();
    $sobre_oficina = null;
}
?>

<h2>Página Inicial</h2>

<?php if (isset($error)): ?>
    <p style="color: red; border: 1px solid red; padding: 10px;">Erro: <?php echo $error; ?></p>
<?php endif; ?>

<?php if ($sobre_oficina): ?>
    <h3><?php echo htmlspecialchars($sobre_oficina['titulo']); ?></h3>

    <img src="<?php echo htmlspecialchars($sobre_oficina['foto_path']); ?>"
        alt="<?php echo htmlspecialchars($sobre_oficina['titulo']); ?>" width="300" height="200" border="1">

    <p><?php echo nl2br(htmlspecialchars($sobre_oficina['descricao'])); ?></p>

    <p><a href="sobre.php">Leia mais e edite em Sobre a Oficina.</a></p>
<?php else: ?>
    <p>Nenhum conteúdo "Sobre a Oficina" encontrado. Por favor, <a href="sobre.php">cadastre um</a>.</p>
<?php endif; ?>

<?php
// Inclui o rodapé
include 'footer.php';
?>