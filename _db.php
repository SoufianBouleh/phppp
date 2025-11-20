<?php

//PREFERIILMENTE IN UN CONFIG.PHP
$host = '127.0.0.1'; //oppure 
$dbname = 'sagra';
$username = 'sagra';
$password = 'sagra.123';
//...port, charset

$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password); //gli apici doppi fanno la sostituzione della variabile col dollare
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
