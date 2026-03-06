<?php
declare(strict_types=1);

require __DIR__ . '/classes.php';

if (!isset($_GET['number'])) {
    die('Nenurodytas skaičius.');
}

$number = (int)$_GET['number'];

$prog = new CollatzConjecture($number);
$prog->setNewLine('<br>');
$prog->calculate();
$prog->printOut();