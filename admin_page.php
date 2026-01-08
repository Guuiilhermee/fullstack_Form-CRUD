<?php

session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./imagens/adminicon.png" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
    <title>Página do Administrador</title>
</head>
<body style="background: #fff;">
    
    <div class="box">
        <h1>Bem-Vindo, <span><?= $_SESSION['name']; ?></span></h1>
        <p>Essa é a página do <span>Administrador</span></p>
        <button onclick="window.location.href='cars_page.php'" style="margin-bottom: 1rem; background-color: #5ab5ff;">Tabela de Carros</button>
        <button onclick="window.location.href='logout.php'" style="background-color: #ff2f2f">Sair</button>
    </div>

</body>
</html>