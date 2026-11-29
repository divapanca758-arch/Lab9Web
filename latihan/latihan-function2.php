<?php
require_once __DIR__ . '/helpers.php';

$nilai = [90, 72, 58, 41, 20];
foreach ($nilai as $n) {
    echo 'Nilai ' . $n . ' = ' . tentukanStatusNilai($n) . '<br>';
}
echo '100 C = ' . konversiCelciusKeFahrenheit(100) . ' F<br>';
