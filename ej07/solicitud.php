<?php
    session_start();

    $ofertas = [1 => 'Desarrollador PHP/Laravel Google',2 => 'Despliegue de aplicaciones McDonals', 3 => 'Programador Java Backend Indra', 4 => 'IT Campus Córdoba',];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idOferta = (int) ($_POST['oferta'] ?? 0);
        $mensaje = trim($_POST['mensaje'] ?? '');

        if (!isset($ofertas[$idOferta])) {
            $_SESSION['flash'] = ['error', 'La oferta seleccionada no es válida.'];
        } elseif ($mensaje === '' || mb_strlen($mensaje) > 200) {
            $_SESSION['flash'] = ['error', 'Escribe un mensaje de hasta 200 caracteres.'];
        } else {
            $_SESSION['flash'] = ['ok', "Solicitud enviada para «{$ofertas[$idOferta]}»."];
        }
        header('Location: solicitud.php', true, 303);
        exit;
    }
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    $titulo = 'Solicitar una oferta';
    include __DIR__ . '/../cabecera.php';
?>
<?php if ($flash): ?>
    <p class="<?= htmlspecialchars($flash[0]) ?>"><?= htmlspecialchars($flash[1]) ?></p>
<?php endif; ?>

<form method="post" action="">
    <label for="oferta">Oferta</label>
    <select name="oferta" id="oferta">
        <?php foreach ($ofertas as $id => $nombre): ?>
            <option value="<?= $id ?>"><?= htmlspecialchars($nombre) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="mensaje">Mensaje</label>
    <textarea name="mensaje" id="mensaje" rows="4" maxlength="200"></textarea>

    <button type="submit">Enviar solicitud</button>
</form>

<?php include __DIR__ . '/../pie.php'; ?>