<?php 

require_once 'config.php';

if(isset($_POST['add_car'])){
    $modelo = $_POST['modelo'];
    $marca = $_POST['marca'];
    $ano = $_POST['ano'];
    $preco = $_POST['preco'];
    $descricao = $_POST['descricao'];

    if($modelo == "" || empty($modelo)){
        header('Location: cars_page.php?message=Voce precisa colocar o modelo do carro!');
        exit();
    } else  {
        $query = "INSERT INTO cars (modelo, marca, ano, preco, descricao) VALUES ('$modelo', '$marca', $ano, $preco, '$descricao')";

        $result = mysqli_query($conn, $query);

        if(!$result){
            die("Query Failed".mysqli_error($conn));
        }else{
            header('Location:cars_page.php?insert_msg=Seus dados foram adicionados com sucesso');
        }
    }
}

?>