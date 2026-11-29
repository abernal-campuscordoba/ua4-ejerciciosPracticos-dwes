<?php
    $carta = ['paella' => 12.50,'gazpacho' => 5.50,'flamenquín' => 9.00,];

    $plato = $_POST['plato'] ?? '';
    $cantidad = (int) ($_POST['cantidad'] ?? 0);
    $pedidoValido = isset($carta[$plato]) && $cantidad >= 1 && $cantidad <= 10;

    if ($pedidoValido) {
        $total = $carta[$plato] * $cantidad;
    }

    $titulo = 'Restaurante · pedido con POST';
    include __DIR__ . '/../cabecera.php';
?>

<form method="post" action="">
    <label for="plato">Plato</label>
    <select name="plato" id="plato">
        <?php foreach ($carta as $nombre => $precio): ?>
            <option value="<?= htmlspecialchars($nombre) ?>" <?= $plato === $nombre ? 'selected' : '' ?>>
                <?= htmlspecialchars(ucfirst($nombre)) ?> (<?= number_format($precio, 2, ',', '.') ?> €)
            </option>
        <?php endforeach; ?>
    </select>

    <label for="cantidad">Cantidad</label>
    <input type="number" name="cantidad" id="cantidad" min="1" max="10" value="<?= $pedidoValido ? $cantidad : 1 ?>">

    <button type="submit">Pedir</button>
</form>

<?php if ($pedidoValido): ?>
    <p class="ok">
        Pedido: <?= $cantidad ?> &times; <?= htmlspecialchars(ucfirst($plato)) ?> = 
        <strong><?= number_format($total, 2, ',', '.') ?> €</strong>
    </p>
<?php endif; ?>

<p>La petición ha llegado a:</p>
<pre><?= htmlspecialchars($_SERVER['REQUEST_URI']) ?></pre>

<?php include __DIR__ . '/../pie.php'; ?>