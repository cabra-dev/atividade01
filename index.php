<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link rel="stylesheet" href="login.css" type="text/css"> 
</head>
   <header class="topo">


        <h1>Hora do café </h1> <br>
        <p>Entre em contato: ☎ (83)98744-456</p>

    </header>

    <?php include "conexao.php"; ?>

<form action="salvar.php" method="post">
    Nome: <input type="text" name="nome" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    <button type="submit">Salvar</button>
</form>
   
</body>
</html>
 
