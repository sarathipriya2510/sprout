<?php
$serverName = "localhost";
$database = "autoerp";
return [
    'class' => 'yii\db\Connection',
    'dsn' => "mysql:host=$serverName;dbname=$database",
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',


];


// return [
//     'class' => 'yii\db\Connection',
//     'dsn' => 'sqlsrv:Server=SOFTTONE-PC\SQLEXPRESS;Database=rms_v1',
//     'username' => '',
//     'password' => '',
//     'charset' => 'utf8',
// ];