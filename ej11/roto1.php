<!DOCTYPE html>
<html><body>
<h1>Tema</h1>
<?php
setcookie('tema', 'oscuro', time() + 3600, '/');
echo 'Cookie enviada';
