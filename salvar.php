<?php
include "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];

// Verificar se já existe
$r = $conn->query("SELECT * FROM usuarios WHERE email='$email'");

if ($r->num_rows > 0) {
    die("E-mail já cadastrado! <a href='index.php'>Voltar</a>");
}

// Inserir
$sql = "INSERT INTO usuarios (nome, email) VALUES ('$nome', '$email')";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Erro ao salvar!";
}
header("Location: pagina_destino.php");
exit;
?>

