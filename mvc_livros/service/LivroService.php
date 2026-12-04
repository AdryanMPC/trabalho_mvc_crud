<?php

include_once(__DIR__ . "/../model/Livro.php");

class LivroService {

    public function validar(Livro $livro) {
        $erros = array();

        if($livro->getTitulo() == NULL)
            array_push($erros, "Informe o título!");

        if(! $livro->getAnoLancamento())
            array_push($erros, "Informe o ano de lançamento!");
        else if($livro->getAnoLancamento() < 1 || $livro->getAnoLancamento() > 2100)
            array_push($erros, "O ano de lançamento deve estar entre 1 e 2100!");

        if($livro->getPreco() == NULL)
            array_push($erros, "Informe o preço!");
        else if($livro->getPreco() <= 0)
            array_push($erros, "O preço deve ser maior que zero!");

        if(! $livro->getDisponivel())
            array_push($erros, "Informe se o livro está disponível!");

        if(! $livro->getAutor()->getId())
            array_push($erros, "Informe o autor!");

        if(! $livro->getGenero()->getId())
            array_push($erros, "Informe o gênero!");

        if($livro->getEditora() == NULL)
            array_push($erros, "Informe a editora!");

        return $erros;
    }
}
