<?php
$_SESSION['visitas'] = ($_SESSION['visitas'] ?? 0) + 1;
echo 'Visita número ' . $_SESSION['visitas'];
