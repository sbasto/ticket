<?php require 'db.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
<h3>Fale Conosco</h3>

<form method="POST" action="create_ticket.php">
<input class="form-control mb-2" name="nome" placeholder="Nome" required>
<input class="form-control mb-2" name="email" placeholder="Email" required>
<input class="form-control mb-2" name="whatsapp" placeholder="WhatsApp">

<select class="form-select mb-2" name="assunto">
<option>AJUDA</option>
<option>SUGESTÃO</option>
<option>RECLAMAÇÃO</option>
</select>

<textarea class="form-control mb-2" name="mensagem" rows="5" required></textarea>

<button class="btn btn-primary w-100">Enviar</button>
</form>
</div>
