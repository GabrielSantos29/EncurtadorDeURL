<?php 
    include "db.php";

    if(!empty($_GET['c'])){
        $code = $_GET['c'];
        $sql = "SELECT url_original FROM urls WHERE short_code = ?";
        $stmt = $conn -> prepare($sql);
        $stmt -> bind_param("s",$code);
        $stmt -> execute();

        $result = $stmt->get_result();

        if($result -> num_rows>0){
            $row = $result -> fetch_assoc();
            header("Location: ".$row['url_original']);
            exit;
        } else {
            echo"Erro: Página não encontrada";
        }
    }
?>