<?php
require '../db.php';

$inbox = imap_open("{imap.server.com:993/imap/ssl}INBOX", "email@dominio.com", "senha");

$emails = imap_search($inbox, "UNSEEN");

if($emails) {
    foreach($emails as $e) {
        $header = imap_headerinfo($inbox, $e);

        $email = $header->from[0]->mailbox . '@' . $header->from[0]->host;
        $nome = $header->from[0]->personal ?? 'Cliente';

        $body = imap_fetchbody($inbox, $e, 1);

        $codigo = date('y') . '-' . str_pad(rand(1,9999),4,'0',STR_PAD_LEFT);

        $stmt = $pdo->prepare("INSERT INTO tickets (codigo,nome,email,assunto,mensagem,origem)
        VALUES (?,?,?,?,?,'email')");

        $stmt->execute([$codigo,$nome,$email,'EMAIL',$body]);
    }
}
?>
