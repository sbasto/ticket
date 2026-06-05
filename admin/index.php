<?php require '../db.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
<h3>Tickets</h3>

<table class="table table-bordered">
<tr>
<th>Código</th><th>Nome</th><th>Assunto</th><th>Status</th><th>Ação</th>
</tr>

<?php
$stmt = $pdo->query("SELECT * FROM tickets ORDER BY id DESC");
while($t = $stmt->fetch()) {
    echo "<tr>
    <td>{$t['codigo']}</td>
    <td>{$t['nome']}</td>
    <td>{$t['assunto']}</td>
    <td>{$t['status']}</td>
    <td><a href='view.php?id={$t['id']}'>Abrir</a></td>
    </tr>";
}
?>

</table>
</div>
