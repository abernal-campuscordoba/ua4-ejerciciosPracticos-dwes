<?php 
    session_start();

    if (isset($_GET['reiniciar'])) {
        unset($_SESSION['visitas']);
        header('Location: contador_sesion.php');
        exit;
    }

    $visitas = ($_SESSION['visitas'] ?? 0) + 1;
    if ($visitas > 10) {
        $visitas = 1;
    }
    $_SESSION['visitas'] = $visitas;
    $idCorto = substr(session_id(), 0, 8);
    $titulo = 'Contador con sesión';
    include __DIR__ . '/../cabecera.php';
?>
<p>Esta es tu visita número</p>
<p><strong><?= $visitas ?> de 10</strong></p>

<p>Identificador de sesión: <code><?= htmlspecialchars($idCorto) ?>...</code></p>

<nav>
    <a href="contador_sesion.php">Recargar</a>
    <a href="contador_sesion.php?reiniciar=1">Reiniciar</a>
</nav>

<?php include __DIR__ . '/../pie.php'; ?>