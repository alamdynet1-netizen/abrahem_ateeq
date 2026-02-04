<?php
$host = 'localhost';
$dbname = 'cyber_db';
$username = 'cyber_user';
$password = '123'; // الافتراضي في كالي غالباً فارغ أو 'root'

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
