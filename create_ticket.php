<?php
require 'db.php';

$codigo = gerarCodigoTicket($pdo);

$stmt = $pdo->prepare("INSERT INTO tickets (codigo, nome, email, whatsapp, assunto, mensagem, origem)
VALUES (?, ?, ?, ?, ?, ?, 'form')");

$stmt->execute([
$codigo,
$_POST['nome'],
$_POST['email'],
$_POST['whatsapp'],
$_POST['assunto'],
$_POST['mensagem']
]);

mail($_POST['email'], "Ticket $codigo", "Seu ticket foi criado: $codigo");

echo "Ticket criado: " . $codigo;
?>
