<?php
    $nombre = trim($_GET['nombre'] ?? '');
    if ($nombre === '') {
        $nombre = 'visitante';
    }

    $pagina = (int) ($_GET['pagina'] ?? 1);
    if ($pagina < 1 || $pagina > 5) {
        $pagina = 1;
    }
    
    $titulo = 'Bolsa de prácticas';
    include __DIR__ . '/../cabecera.php';
?>

<p>Hola, <?= htmlspecialchars($nombre) ?>.</p>
<p>Estás en la página <?= $pagina ?> de 5.</p>

<nav>
    <?php if ($pagina > 1): ?>
        <a href="?nombre=<?= urlencode($nombre) ?>&pagina=<?= $pagina - 1 ?>">&laquo; Anterior</a>
    <?php endif; ?>

    <?php if ($pagina < 5): ?>
        <a href="?nombre=<?= urlencode($nombre) ?>&pagina=<?= $pagina + 1 ?>">Siguiente &raquo;</a>
    <?php endif; ?>
</nav>

<?php 
    include __DIR__ . '/../pie.php';
?>