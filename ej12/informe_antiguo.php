<?php
$visitas = ['enero' => 120, 'febrero' => 98, 'marzo' => 143];
echo '<h1>Informe de visitas</h1>';
foreach ($visitas as $mes => $total) {
    echo "<p>$mes: $total</p>";
}
