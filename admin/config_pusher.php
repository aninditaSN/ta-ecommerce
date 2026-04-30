<?php
require __DIR__ . '/../vendor/autoload.php';
use Pusher\Pusher;

$options = [
    'cluster' => 'ap1',
    'useTLS' => true
];

$pusher = new Pusher(
    '314c29646af2ff0fde75',
    '6890ee00bec3e396f1c2',
    '2067623',
    $options
);
