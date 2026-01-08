<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="shortcut icon" href="./imagens/caricon.png" type="image/x-icon">
    <link rel="stylesheet" href="cars-page.css">
    <title>Tabela de Carros</title>
</head>

<body>
    <h1 id="main_title">Tabela de Carros - Aplicação CRUD com PHP</h1>
    <div class="container">
        <div class="box1">
            <h2>Todos os Carros</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Adicionar Carros</button>
        </div><br><br><br><br>

        <form class="d-flex mb-3" method="GET" action="">
            <input class="form-control me-2" type="search" name="search" placeholder="Pesquisar pela marca..." value="<?php if (isset($_GET['search'])) echo $_GET['search']; ?>">
            <button class="btn btn-secondary" type="submit">Buscar</button>
        </form>

        <table class="table table-hove table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Modelo</th>
                    <th>Marca</th>
                    <th>Ano</th>
                    <th>Preço</th>
                    <th>Descrição</th>
                    <th>Atualizar</th>
                    <th>Deletar</th>
                </tr>
            </thead>
            <tbody>
                <?php

                session_start();
                require_once 'config.php';

                if (isset($_GET['search'])) {
                    $search = $_GET['search'];
                    $query = "SELECT * FROM cars WHERE marca LIKE '%$search%'";
                } else {
                    $query = "SELECT * FROM cars";
                }
                $result = mysqli_query($conn, $query);
                if (!$result) {
                    die("query failed: " . mysqli_error($conn));
                } else {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>

                        <tr>
                            <td><?php echo $row['id'] ?></td>
                            <td><?php echo $row['modelo'] ?></td>
                            <td><?php echo $row['marca'] ?></td>
                            <td><?php echo $row['ano'] ?></td>
                            <td><?php echo $row['preco'] ?></td>
                            <td><?php echo $row['descricao'] ?></td>
                            <td><a href="update_page_car.php?id=<?php echo $row['id'] ?>" class="btn btn-success">Atualizar</a></td>
                            <td><a href="delete_page_car.php?id=<?php echo $row['id'] ?>" class="btn btn-danger">Deletar</a></td>
                        </tr>

                <?php
                    }
                }

                ?>
            </tbody>
        </table>

        <?php

        if (isset($_GET['message'])) {
            echo '<div class="alert alert-danger" role="alert">' . $_GET['message'] . '</div>';
        }

        ?>

        <?php

        if (isset($_GET['insert_msg'])) {
            echo '<div class="alert alert-success" role="alert">' . $_GET['insert_msg'] . '</div>';
        }

        ?>

        <?php

        if (isset($_GET['update_msg'])) {
            echo '<div class="alert alert-success" role="alert">' . $_GET['update_msg'] . '</div>';
        }

        ?>

        <?php

        if (isset($_GET['delete_msg'])) {
            echo '<div class="alert alert-danger" role="alert">' . $_GET['delete_msg'] . '</div>';
        }

        ?>

        <form action="insert_car.php" method="post">
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Adicionar Carro</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">

                            <div class="form-group">
                                <label for="modelo">Modelo</label>
                                <input type="text" name="modelo" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="marca">Marca</label>
                                <input type="text" name="marca" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="ano">Ano</label>
                                <input type="number" name="ano" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="preco">Preco</label>
                                <input type="number" name="preco" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="descricao">Descrição</label>
                                <input type="text" name="descricao" class="form-control">
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                            <input type="submit" class="btn btn-success" name="add_car" value="Salvar">
                        </div>

                    </div>
                </div>
            </div>
        </form>

        <div class="box">
            <button onclick="window.location.href='logout.php'">Sair</button>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>