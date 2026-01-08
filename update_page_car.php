<?php
session_start();
require_once 'config.php';


if (!isset($_GET['id'])) {
    die("ID do carro não informado!");
}

$id = $_GET['id'];

$query = "SELECT * FROM cars WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);


if (isset($_POST['update_car'])) {

    $modelo = $_POST['modelo'];
    $marca = $_POST['marca'];
    $ano = $_POST['ano'];
    $preco = $_POST['preco'];
    $descricao = $_POST['descricao'];

    $updateQuery = "UPDATE cars SET 
                        modelo = '$modelo',
                        marca = '$marca',
                        ano = $ano,
                        preco = $preco,
                        descricao = '$descricao'
                    WHERE id = $id";

    $updateResult = mysqli_query($conn, $updateQuery);

    if (!$updateResult) {
        die("Query failed: " . mysqli_error($conn));
    }

    header('Location: cars_page.php?update_msg=' . urlencode("Carro atualizado com sucesso!"));
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="./imagens/caricon.png" type="image/x-icon">
    <link rel="stylesheet" href="cars-page.css">
    <title>Editar Carro</title>
</head>

<body>
    <h1 id="main_title">Editar Carro - Aplicação CRUD com PHP</h1>
    <div class="container">

        <form action="update_page_car.php?id=<?php echo $id; ?>" method="post">

            <div class="mb-3">
                <label class="form-label">Modelo</label>
                <input type="text" name="modelo" class="form-control" value="<?php echo $row['modelo']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Marca</label>
                <input type="text" name="marca" class="form-control" value="<?php echo $row['marca']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ano</label>
                <input type="number" name="ano" class="form-control" value="<?php echo $row['ano']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Preço</label>
                <input type="number" name="preco" step="0.01" class="form-control" value="<?php echo $row['preco']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <input type="text" name="descricao" class="form-control" value="<?php echo $row['descricao']; ?>">
            </div>

            <button type="submit" name="update_car" class="btn btn-success">Atualizar</button>
        </form>
        <button onclick="window.location.href='cars_page.php'" type="submit" class="btn btn-secondary">Sair</button>
    </div>
</body>
</html>
