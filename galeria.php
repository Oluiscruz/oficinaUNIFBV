<?php
// galeria.php - Galeria de Fotos

require_once 'db.php';
include 'header.php';

// Busca todas as fotos e seus títulos
try {
    $stmt = $pdo->query("SELECT titulo, foto_path FROM sobre ORDER BY id DESC");
    $fotos = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Erro ao buscar fotos: " . $e->getMessage();
    $fotos = [];
}
?>

<h2>Galeria de Fotos</h2>

<?php if (isset($error)): ?>
    <p style="color: red; border: 1px solid red; padding: 10px;">Erro: <?php echo $error; ?></p>
<?php endif; ?>

<?php if (count($fotos) > 0): ?>
    <p>Clique nas miniaturas para ver os detalhes completos (aqui apenas exibimos a miniatura).</p>

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        <?php foreach ($fotos as $foto): ?>
            <figure style="border: 1px solid #ccc; padding: 5px; margin: 0;">
                <a href="<?php echo htmlspecialchars($foto['foto_path']); ?>" target="_blank">
                    <img src="<?php echo htmlspecialchars($foto['foto_path']); ?>"
                        alt="<?php echo htmlspecialchars($foto['titulo']); ?>" width="150" height="100" border="0">
                </a>
                <figcaption style="text-align: center; font-size: small;">
                    <?php echo htmlspecialchars($foto['titulo']); ?>
                </figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>A galeria está vazia. Adicione fotos em <a href="sobre.php">Sobre a Oficina</a>.</p>
<?php endif; ?>

<?php
include 'footer.php';
?>