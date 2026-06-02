<?php
require_once __DIR__ . '/../vendor/autoload.php';

ORM::configure('mysql:host=127.0.0.1;dbname=hotel');
ORM::configure('username', 'root');
ORM::configure('password', '');
//nantinya dapat digunakan untuk melihat hasil query
ORM::configure('logging', true);

?>