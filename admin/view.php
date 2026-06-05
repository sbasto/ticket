<?php
require '../db.php';

$stmt = $pdo->prepare("SELECT * FROM tickets WHERE id=?");
$stmt->execute([$_GET['id']]);
$t = $stmt->fetch();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
<h4>Ticket <?= $t['codigo'] ?></h4>

<p><b>Nome:</b> <?= $t['nome'] ?></p>
<p><b>Email:</b> <?= $t['email'] ?></p>
<p><b>Mensagem:</b> <?= $t['mensagem'] ?></p>

<form method="POST" action="reply.php?id=<?= $t['id'] ?>">
<textarea name="resposta" class="form-control"></textarea>

<select name="status" class="form-select mt-2">
<option>aberto</option>
<option>em andamento</option>
<option>resolvido</option>
</select>

<button class="btn btn-success mt-2">Responder</button>
</form>
</div>
