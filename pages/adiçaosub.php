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

$inteiro = filter_input(type: INPUT_POST, var_name: "nome", filter: FILTER_VALIDATE_INT);
$i = filter_input(type: INPUT_POST, var_name: "", filter: FILTER_VALIDATE_INT);
$oper = filter_input(type: INPUT_POST, var_name: "", filter: FILTER_VALIDATE_INT);
$resultado= "" ;


for ($i = 0; $i < count($inteiro); $i++) {

if ($oper = "Adição"){
$resultado.= "". $num + $i;
 $mensagem = $num . "+" . $i . "=" . $resultado

} else($oper = "Subtração"){
    $resultado.= "". $num - $i;
    $mensagem = $num . "-" . $i . "=" . $resultado
}
}       

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./../css/style.css">
    <title>Conta</title>
</head>

<body>

    <div id="resultado">
        <h1>Conta</h1>
        <?= $mensagem ?>
    </div>
</body>

</html>