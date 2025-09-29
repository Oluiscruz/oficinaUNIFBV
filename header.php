<?php
// Cabeçalho e estrutura inicial do HTML

ob_start();

function base_path()
{
    return '';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oficina de artes</title>
</head>

<body>
    <header>
        <h1>Oficina de artes</h1>
        <nav>
            <ul>
                <li><a href="<?php echo base_path();?>index.php">Home</a></li>
                <li><a href="<?php echo base_path();?>sobre.php">Sobre</a></li>
                <li><a href="<?php echo base_path();?>galeria.php">Fotos</a></li>
                <li><a href="<?php echo base_path();?>contato.php">Contato</a></li>
            </ul>
        </nav>
    </header>
</body>