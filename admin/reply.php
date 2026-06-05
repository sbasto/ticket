<?php
require '../db.php';

$stmt = $pdo->prepare("SELECT * FROM tickets WHERE id=?");
$stmt->execute([$_GET['id']]);
$t = $stmt->fetch();

$pdo->prepare("UPDATE tickets SET status=?, updated_at=NOW() WHERE id=?")
->execute([$_POST['status'], $_GET['id']]);

mail($t['email'], "Resposta Ticket {$t['codigo']}", $_POST['resposta']);

echo "Resposta enviada";
?>
