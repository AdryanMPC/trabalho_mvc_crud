<?php

include_once(__DIR__ . "/../../controller/LivroController.php");

//1- Capturar o ID do livro a ser excluído
$id = 0;
if(isset($_GET["id"]))
    $id = $_GET["id"];

//2- Validar se o ID foi recebido
if(! $id) {
    echo "ID inválido!<br>";
    echo "<a href='listar.php'>Voltar</a>";
    exit;
}

//3- Excluir o livro
$livroCont = new LivroController();
$livroCont->excluir($id);

//4- Redirecionar para a listagem 
header("location: listar.php");


