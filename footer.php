<?php
// footer.php - Estrutura de rodapé

// Fecha as tags abertas no header.php
?>
    </main>

    <footer>
        <hr>
        <p>&copy; <?php echo date("Y"); ?> Luis Alberto Cruz Batista. Todos os direitos reservados.</p>
        <p>Desenvolvimento para fins didáticos (PHP + HTML Puro).</p>
    </footer>

</body>
</html>
<?php
// Encerra e limpa o buffer de saída
ob_end_flush();
?>