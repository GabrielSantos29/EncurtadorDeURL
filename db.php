<?php 
    $conn = new mysqli("localhost","root","admin","encurtadordb",3306);

    if($conn -> connect_error){
        die("ERRO NA CONEXÃO: ".$conn ->connect_error);
    }
?>