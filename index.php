<?php 
    include 'db.php';

    function gerarShortCode($tamanho = 6){
        return substr(
            str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"),0,$tamanho
        );
    }

    $urlCurta="";

    if($_SERVER["REQUEST_METHOD"]==='POST'){
        $url = trim($_POST['url']);
        
        if(!empty($url)){
            $shortCode = gerarShortCode();
            $sql = "INSERT INTO urls (url_original,short_code) VALUES (?,?)";
            $query = $conn-> prepare($sql);
            $query -> bind_param('ss',$url,$shortCode);
            $query -> execute();
        }

        $urlCurta = "http://localhost/DevProjects/EncurtadorDeURL/redirect.php?c=$shortCode";
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encurtador</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Encutador de Url</h1>
        <p>Links curtos são práticos para serem enviados por mensagens, impressos em panfletos ou falados em apresentações.</p>
    </header>
    <section>
        <form method="post">
            <label for="">Cole aqui a url que deseja encurtar:</label>
            <input type="text" id="url" name="url" placeholder="url aqui" required>
            <button type="submit">encurtar</button>
        </form>    
    </section>
    <?php 
        if(!empty($urlCurta)){
            echo"<p class='resposta'>Url encurtada: <a href=\"$urlCurta\" target=\"_blank\">$urlCurta</a></p>";
        }
    ?>
</body>
</html>