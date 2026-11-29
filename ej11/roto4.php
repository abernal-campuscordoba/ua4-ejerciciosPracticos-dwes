<?php
session_start();
$_SESSION['usuario'] = 'Ana';
session_destroy();
echo 'Sesión cerrada. Usuario en memoria: ' . ($_SESSION['usuario'] ?? 'ninguno');
