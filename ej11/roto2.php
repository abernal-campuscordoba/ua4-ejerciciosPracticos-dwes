<?php
setcookie('nombre', 'Ana', time() + 3600, '/');
echo 'Hola, ' . $_COOKIE['nombre'];
