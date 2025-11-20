<?php include "conexao.php"; ?>

<form action="salvar.php" method="post">
    Nome: <input type="text" name="nome" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    <button type="submit">Salvar</button>
</form>

<hr>

<h3>Usuários cadastrados:</h3>

<?php
$result = $conn->query("SELECT * FROM usuarios");

while ($u = $result->fetch_assoc()) {
    echo $u['id']." - ".$u['nome']." - ".$u['email']."<br>";
}
?>
