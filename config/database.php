<?php
$host = 'localhost';      
$dbname = 'pdo_app';      
$username = 'root';       
$password = '';           
try {
   
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Koneksi ke database berhasil!";
} catch (PDOException $e) {
    
    echo "❌ Koneksi gagal: " . $e->getMessage();
}
