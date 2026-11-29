<?php 
    if (isset($_GET['reiniciar'])) {
        setcookie('visitas', '', [
            'expires' => time() - 3600,
            'path'    => '/',
        ]);
        header('Location: contador_cookie.php');
        exit;
    }
    $visitas = (int) ($_COOKIE['visitas'] ?? 0) + 1;
    if ($visitas > 10 || $visitas < 1) {
        $visitas = 1;
    }
    setcookie('visitas', (string) $visitas, [
        'expires' => time() + 30 * 24 * 3600,
        'path'    => '/',
    ]);
    $titulo = 'Contador con cookie';
    include __DIR__ . '/../cabecera.php';
?>

<p>Esta es tu visita número</p>
<p><strong><?= $visitas ?> de 10</strong></p>

<nav>
    <a href="contador_cookie.php">Recargar</a>
    <a href="contador_cookie.php?reiniciar=1">Reiniciar</a>
</nav>

<?php include __DIR__ . '/../pie.php'; ?>