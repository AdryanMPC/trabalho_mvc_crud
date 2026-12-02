<?php

include_once(__DIR__ . "/../dao/LivroDAO.php");
include_once(__DIR__ . "/../model/Livro.php");
include_once(__DIR__ . "/../service/LivroService.php");


class LivroController {

    private LivroDAO $livroDAO;
    private LivroService $livroService;

    public function __construct() {
        $this->livroDAO = new LivroDAO();
        $this->livroService = new LivroService();
    }

    public function listar() {
        return $this->livroDAO->listar();
    }

    public function buscarPorId(int $id): ?Livro {
        return $this->livroDAO->buscarPorId($id);
    }

    public function inserir(Livro $livro) {
        //1- Validar os dados
        $erros = $this->livroService->validar($livro);

        if(empty($erros)) {
            //2- Persistir o objeto (salvar no banco de dados)
            $msgErro = $this->livroDAO->inserir($livro);
            if($msgErro)
                array_push($erros, $msgErro);
        }

        return $erros;
    }

    public function alterar(Livro $livro) {
        //1- Validar os dados
        $erros = $this->livroService->validar($livro);

        if(empty($erros)) {
            //2- Persistir o objeto (salvar no banco de dados)
            $msgErro = $this->livroDAO->alterar($livro);
            if($msgErro)
                array_push($erros, $msgErro);
        }

        return $erros;
    }

    public function excluir(int $idLivro) {
        return $this->livroDAO->excluir($idLivro);
    }


}
