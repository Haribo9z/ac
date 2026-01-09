<?php
// Remplacez par vos vraies infos affichées sur OVH
$host = 'aurumcladmin.mysql.db'; // Exemple: mysql51-44.perso
$db   = 'aurumcladmin';
$user = 'aurumcladmin';
$pass = 'Fulgence250193';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Erreur de connexion au Lab : " . $e->getMessage());
}
?>