<?php

/*para rodar o php passo a passo
1)iniciar o apache
2)colocar a pasta dentro do xampp no htdocs
3) acessar o local host com o browmser acrescido da pasta do seu projeto 
*/


//echo $_POST;
//echo $_GET;

//mostra o conteudo da variavel
// var_dump($_POST);
// var_dump($_GET);

$nome = filter_input(type: INPUT_POST, var_name: "nome", filter: FILTER_VALIDATE_INT);
$renda = filter_input(type: INPUT_POST, var_name: "", filter: FILTER_VALIDATE_INT);
$imposto= "" ;

 $imposto =  $renda * 7.5/100;
            $mensagem = $nome . "A renda é" . $renda . " A pagar " . $imposto;
        

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./../css/style.css">
    <title>Imposto</title>
</head>

<body>

    <div id="resultado">
        <h1>Imposto</h1>
        <?= $mensagem ?>
    </div>
</body>

</html>