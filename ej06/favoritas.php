<?php 
    session_start();

    $ofertas = [1 => 'Desarrollador PHP/Laravel Google',2 => 'Despliegue de aplicaciones McDonals', 3 => 'Programador Java Backend Indra', 4 => 'IT Campus Córdoba',];

    $_SESSION['favoritas'] ??= [];

    if (isset($_GET['guardar'])) {
        $id = (int) $_GET['guardar'];
        if (isset($ofertas[$id]) && !in_array($id, $_SESSION['favoritas'], true)) {
            $_SESSION['favoritas'][] = $id;
        }
    } elseif (isset($_GET['quitar'])) {
        $id = (int) $_GET['quitar'];
        $_SESSION['favoritas'] = array_values(array_diff($_SESSION['favoritas'], [$id]));
    } elseif (isset($_GET['vaciar'])) {
        $_SESSION['favoritas'] = [];
    }

    $totalFavoritas = count($_SESSION['favoritas']);
    $titulo = 'Ofertas favoritas';
    include __DIR__ . '/../cabecera.php';
?>

<ul>
    <?php foreach ($ofertas as $id => $descripcion): ?>
        <?php $esFavorita = in_array($id, $_SESSION['favoritas'], true); ?>
        <li>
            <?php if ($esFavorita): ?>
                &#9733; <strong><?= htmlspecialchars($descripcion) ?></strong>
                — <a href="?quitar=<?= $id ?>">quitar</a>
            <?php else: ?>
                <?= htmlspecialchars($descripcion) ?>
                — <a href="?guardar=<?= $id ?>">guardar</a>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>

<p>
    Tienes <?= $totalFavoritas ?> <?= $totalFavoritas === 1 ? 'favorita' : 'favoritas' ?>.
    <?php if ($totalFavoritas > 0): ?>
        <a href="?vaciar=1">Vaciar</a>
    <?php endif; ?>
</p>

<?php include __DIR__ . '/../pie.php'; ?>