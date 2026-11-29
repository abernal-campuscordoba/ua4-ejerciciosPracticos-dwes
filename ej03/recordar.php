<?php 
    $nombre = trim($_COOKIE['nombre'] ?? '');
    if (mb_strlen($nombre) > 30) {
        $nombre = '';
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['olvidar'])) {
            // Borramos la cookie con fecha pasada y el mismo path
            setcookie('nombre', '', [
                'expires'  => time() - 3600,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            $nombre = '';
        } else {
            $nuevoNombre = trim($_POST['nombre'] ?? '');
            if ($nuevoNombre !== '' && mb_strlen($nuevoNombre) <= 30) {
                setcookie('nombre', $nuevoNombre, [
                    'expires'  => time() + 7 * 24 * 3600, // 7 días
                    'path'     => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
                $nombre = $nuevoNombre;
            }
        }
    }
    $titulo = 'Recordar nombre';
    include __DIR__ . '/../cabecera.php';
?>

<?php if ($nombre !== ''): ?>
    <p class="ok">¡Hola de nuevo, <strong><?= htmlspecialchars($nombre) ?></strong>!</p>

    <form method="post" action="">
        <button type="submit" name="olvidar" value="1">Olvidar mi nombre</button>
    </form>
<?php else: ?>
    <p>No sé quién eres todavía.</p>

    <form method="post" action="">
        <label for="nombre">Tu nombre</label>
        <input type="text" name="nombre" id="nombre" maxlength="30" required>

        <button type="submit">Recordarme 7 días</button>
    </form>
<?php endif; ?>

<?php include __DIR__ . '/../pie.php'; ?>