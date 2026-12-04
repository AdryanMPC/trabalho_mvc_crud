<?php

include_once(__DIR__ . "/../../model/Livro.php");
include_once(__DIR__ . "/../../controller/LivroController.php");

$msgErro = "";
$livro = NULL;

//Capturar os dados do formulário
if(isset($_POST['titulo'])) {
    $titulo     = trim($_POST['titulo']) ? trim($_POST['titulo']) : NULL;
    $lancamento = is_numeric($_POST['lancamento']) ? $_POST['lancamento'] : NULL;
    $preco      = is_numeric($_POST['preco']) ? $_POST['preco'] : NULL;
    $disponivel = trim($_POST['disponivel']) ? trim($_POST['disponivel']) : NULL;
    $idAutor    = is_numeric($_POST['autor']) ? $_POST['autor'] : NULL;
    $idGenero   = is_numeric($_POST['genero']) ? $_POST['genero'] : NULL;
    $editora    = trim($_POST['editora']) ? trim($_POST['editora']) : NULL;

    $livro = new Livro();
    $livro->setId(0);
    $livro->setTitulo($titulo);
    $livro->setAnoLancamento($lancamento);
    $livro->setPreco($preco);
    $livro->setDisponivel($disponivel);
    $livro->setEditora($editora);

    $autor = new Autor();
    $autor->setId($idAutor);
    $livro->setAutor($autor);

    $genero = new Genero();
    $genero->setId($idGenero);
    $livro->setGenero($genero);

    $livroCont = new LivroController();
    $erros = $livroCont->inserir($livro);

    if(empty($erros)) {
        header("location: listar.php");
        exit;
    } else
        $msgErro = implode("<br>", $erros);
}


//Incluir o formulário
include_once(__DIR__ . "/form.php");


?>
