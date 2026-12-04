<?php

include_once(__DIR__ . "/../util/Connection.php");
include_once(__DIR__ . "/../model/Livro.php");

class LivroDAO {

    public function listar() {

        $sql = "SELECT l.*, 
                    a.nome nome_autor, g.nome nome_genero
                FROM livros l
                JOIN autores a ON (a.id = l.id_autor)
                JOIN generos g ON (g.id = l.id_genero)";
        $conn = Connection::getConnection();

        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll();

        //Converter os dados para objetos -> classe Livro
        $livros = $this->map($result);

        return $livros;
    }

    public function buscarPorId(int $id) {
        
        $sql = "SELECT l.*, 
                    a.nome nome_autor, g.nome nome_genero
                FROM livros l
                JOIN autores a ON (a.id = l.id_autor)
                JOIN generos g ON (g.id = l.id_genero)
                WHERE l.id = ?";
        $conn = Connection::getConnection();

        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetchAll();

        //Criar o objeto Livro
        $livros = $this->map($result);

        if(count($livros) == 1)
            return $livros[0];
        elseif(count($livros) == 0)
            return null;

        die("LivroDAO.buscarPorId - Erro: mais de um livro".
                " encontrado para o ID " . $id);
    }

    public function inserir(Livro $livro) {
        $sql = "INSERT INTO livros (titulo, ano_lancamento, preco, disponivel, id_autor, id_genero, editora)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $conn = Connection::getConnection();
            $stmt = $conn->prepare($sql);
            $stmt->execute(array($livro->getTitulo(),
                                $livro->getAnoLancamento(),
                                $livro->getPreco(),
                                $livro->getDisponivel(),
                                $livro->getAutor()->getId(),
                                $livro->getGenero()->getId(),
                                $livro->getEditora()));
        } catch(PDOException $e) {
            return "Erro ao inserir o livro! " . $e->getMessage();
        }

        return "";
    }

    public function alterar(Livro $livro) {
        $conn = Connection::getConnection();

        $sql = "UPDATE livros 
                SET titulo = ?, ano_lancamento = ?, preco = ?, 
                    disponivel = ?, id_autor = ?, id_genero = ?,
                    editora = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        try {
            $stmt->execute([$livro->getTitulo(), $livro->getAnoLancamento(), 
                            $livro->getPreco(), $livro->getDisponivel(), 
                            $livro->getAutor()->getId(), $livro->getGenero()->getId(),
                             $livro->getEditora(), $livro->getId()]);
        } catch (PDOException $e) {
            return "Erro ao alterar o livro! " . $e->getMessage();
        }

        return "";
    }

    public function excluir(int $idLivro) {
        $sql = "DELETE FROM livros WHERE id = ?";
        
        try {
            $conn = Connection::getConnection();
            $stmt = $conn->prepare($sql);
            $stmt->execute(array($idLivro));
        } catch(PDOException $e) {
            return "Erro ao excluir o livro! " . $e->getMessage();
        }

        return "";
    }

    public function map(array $dados) {
        $livros = array();

        foreach($dados as $d) {
            $livro = new Livro();
            $livro->setId($d["id"]);
            $livro->setTitulo($d["titulo"]);
            $livro->setAnoLancamento($d["ano_lancamento"]);
            $livro->setPreco($d["preco"]);
            $livro->setDisponivel($d["disponivel"]);
            $livro->setEditora($d["editora"]);
            
            $autor = new Autor();
            $autor->setId($d["id_autor"]);
            $autor->setNome($d["nome_autor"]);
            $livro->setAutor($autor);

            $genero = new Genero();
            $genero->setId($d["id_genero"]);
            $genero->setNome($d["nome_genero"]);
            $livro->setGenero($genero);

            array_push($livros, $livro);
        }

        return $livros;
    }

}
