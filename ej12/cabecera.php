<?php
$usuario = usuarioActual();
$tema = ($_COOKIE['tema'] ?? 'claro') === 'oscuro' ? 'oscuro' : 'claro';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($titulo ?? 'Bolsa de prácticas') ?></title>
  <link rel="stylesheet" href="../estilo.css">
</head>
<body class="<?= $tema ?>">
<main>
<nav>
  <a href="index.php">Ofertas</a> ·
  <?php if ($usuario): ?>
    Hola, <strong><?= htmlspecialchars($usuario['nombre']) ?></strong> (<?= $usuario['rol'] ?>) ·
    <?php if ($usuario['rol'] === 'admin'): ?><a href="admin.php">Administración</a> · <?php endif; ?>
    <form class="en-linea" method="post" action="logout.php">
      <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>"><button>Salir</button>
    </form>
  <?php else: ?>
    <a href="login.php">Entrar</a>
  <?php endif; ?>
  · <a href="tema.php?tema=<?= $tema === 'oscuro' ? 'claro' : 'oscuro' ?>&volver=<?= urlencode(basename($_SERVER['SCRIPT_NAME']) . '?' . ($_SERVER['QUERY_STRING'] ?? '')) ?>">Tema <?= $tema === 'oscuro' ? 'claro' : 'oscuro' ?></a>
</nav>
<h1><?= htmlspecialchars($titulo ?? '') ?></h1>
<?php if ($aviso = tomarAviso()): ?>
  <p class="<?= $aviso[0] ?>"><?= htmlspecialchars($aviso[1]) ?></p>
<?php endif; ?>
