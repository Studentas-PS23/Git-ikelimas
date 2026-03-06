<?php
declare(strict_types=1);

require __DIR__ . '/classes.php';

if (!isset($_GET['number'])) {
    die('Nenurodytas skaičius.');
}

$number = (int)$_GET['number'];

$obj = new CollatzConjecture($number);
$obj->setNewLine('<br>');
$obj->calculate();
$obj->printOut();