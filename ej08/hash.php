<?php
    $clave = $_POST['clave'] ?? '';
    $hayClave = $_SERVER['REQUEST_METHOD'] === 'POST' && $clave !== '';

    if ($hayClave) {
        $md5_1 = md5($clave);
        $md5_2 = md5($clave);
        $hash_1 = password_hash($clave, PASSWORD_DEFAULT);
        $hash_2 = password_hash($clave, PASSWORD_DEFAULT);
        $esCorrecta = password_verify($clave, $hash_1);
        $esIncorrecta = password_verify('otra-clave', $hash_1);
        $longitud = strlen($hash_1);
        $info = password_get_info($hash_1);
        $algoritmo = $info['algoName'];
        $coste = $info['options']['cost'] ?? 'N/A';
    }

    $titulo = 'introduzca una contraseña';
    include __DIR__ . '/../cabecera.php';
?>
<form method="post" action="">
    <label for="clave">Contraseña</label>
    <input type="text" name="clave" id="clave" value="<?= htmlspecialchars($clave) ?>" required>

    <button type="submit">Calcular</button>
</form>

<?php if ($hayClave): ?>
    <h2>Mal: md5</h2>
    <pre><?= htmlspecialchars($md5_1) ?></pre>
    <pre><?= htmlspecialchars($md5_2) ?></pre>
    <p>Siempre sale lo mismo: dos usuarios con la misma clave tendrían el mismo hash.</p>

    <h2>Bien: password_hash</h2>
    <pre><?= htmlspecialchars($hash_1) ?></pre>
    <pre><?= htmlspecialchars($hash_2) ?></pre>
    <p>Mismos datos, hashes distintos (la <strong>sal</strong> es aleatoria). Longitud: <?= $longitud ?> caracteres.</p>

    <h2>Verificación</h2>
    <ul>
        <li>La contraseña escrita contra el primer hash: <strong><?= $esCorrecta ? 'correcta' : 'incorrecta' ?></strong></li>
        <li>«otra-clave» contra el primer hash: <strong><?= $esIncorrecta ? 'correcta' : 'incorrecta' ?></strong></li>
        <li>Algoritmo y coste: <code><?= htmlspecialchars($algoritmo) ?> · <?= htmlspecialchars((string) $coste) ?></code></li>
    </ul>
<?php endif; ?>

<?php include __DIR__ . '/../pie.php'; ?>