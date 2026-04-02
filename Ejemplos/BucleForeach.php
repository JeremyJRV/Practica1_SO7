<?php
$moneda = [
    "España" => "Euro",
    "Reino Unido" => "Libra",
    "USA" => "Dólar"
];

foreach ($moneda as $clave => $valor) {
    echo "Pais: $clave Moneda: $valor<br>";
}
?>