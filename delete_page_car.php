<?php include('config.php')?>

<?php 

if(isset($_GET['id'])){
    $id = $_GET['id'];


    $select = "SELECT * FROM cars WHERE id = $id";
    $resultSelect = mysqli_query($conn, $select);
    $car = mysqli_fetch_assoc($resultSelect);

    $modelo = urlencode($car['modelo']);
    $marca  = urlencode($car['marca']);


    $query = "DELETE FROM cars WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if(!$result){
        die("Query Failed: " . mysqli_error($conn));
    } else {
        header("Location: cars_page.php?delete_msg=Carro deletado: $marca $modelo");
        exit();
    }
}





?>