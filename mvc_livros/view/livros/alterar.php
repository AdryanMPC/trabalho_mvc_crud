<?php

include_once(__DIR__ . "/../../model/Livro.php");
include_once(__DIR__ . "/../../controller/LivroController.php");

$msgErro = "";
$livro = NULL;

$livroCont = new LivroController();

if(isset($_POST['titulo'])) {
    //Já clicou no gravar
    $id         = $_POST['id'];
    $titulo     = trim($_POST['titulo']) ? trim($_POST['titulo']) : NULL;
    $lancamento = is_numeric($_POST['lancamento']) ? $_POST['lancamento'] : NULL;
    $preco      = is_numeric($_POST['preco']) ? $_POST['preco'] : NULL;
    $disponivel = trim($_POST['disponivel']) ? trim($_POST['disponivel']) : NULL;
    $idAutor    = is_numeric($_POST['autor']) ? $_POST['autor'] : NULL;
    $idGenero   = is_numeric($_POST['genero']) ? $_POST['genero'] : NULL;
    $editora     = trim($_POST['editora']) ? trim($_POST['editora']) : NULL;

    $livro = new Livro();
    $livro->setId($id);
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

    $erros = $livroCont->alterar($livro);

    if(empty($erros)) {
        header("location: listar.php");
        exit;
    } else
        $msgErro = implode("<br>", $erros);

} else {
    //Apenas entrou na interface para realizar a alteração

    //1- Capturar o ID do livro a ser alterado
    $id = 0;
    if(isset($_GET["id"]))
        $id = $_GET["id"];

    //2- Validar se o ID foi recebido
    if(! $id) {
        echo "ID inválido!<br>";
        echo "<a href='listar.php'>Voltar</a>";
        exit;
    }

    //3- Carregar os dados do livro
    $livro = $livroCont->buscarPorId($id);

    if(! $livro) {
        echo "Nenhum livro encontrado para o ID!<br>";
        echo "<a href='listar.php'>Voltar</a>";
        exit;
    }

}

//Incluir o formulário
include_once(__DIR__ . "/form.php");
