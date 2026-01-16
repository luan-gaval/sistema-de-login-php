<?php
include('protect.php');
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Painel</title>
</head>

<body>
    <div class="container">
        <h1>Painel</h1>
        <p>Bem vindo ao Painel, <?php echo $_SESSION['nome'];?></p>
        <a href="logout.php" class="logout">Sair</a>
    </div>

</body>

</html>