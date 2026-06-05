<?php
$host = "localhost";
$db   = "db";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(Exception $e) {
    die("DB Error: " . $e->getMessage());
}

function gerarCodigoTicket($pdo) {
    $ano = date('y');

    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM tickets WHERE codigo LIKE ?");
    $stmt->execute([$ano . '-%']);
    $total = $stmt->fetch()['total'] + 1;

    return $ano . '-' . str_pad($total, 4, '0', STR_PAD_LEFT);
}
?>
