<?php
$host= 'sql305.infinityfree.com';
$db= 'if0_40255137_programacion';
$user= 'if0_40255137';
$password= 'kevinrico2303';

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error conectando la base de datos: ". $e->getMessage();
}
?>