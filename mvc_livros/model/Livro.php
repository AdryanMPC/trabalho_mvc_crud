<?php

include_once(__DIR__ . "/Autor.php");
include_once(__DIR__ . "/Genero.php");

class Livro {

    //Atributos
    private ?int $id;
    private ?string $titulo;
    private ?int $anoLancamento;
    private ?string $preco;
    private ?string $disponivel;
    private ?Autor $autor;
    private ?Genero $genero;
    private ?string $editora;

    //Métodos
    public function getDisponivelDesc() {
        if($this->disponivel == 'S')
            return "Sim";
        else if($this->disponivel == 'N')
            return "Não";

        return "Inválido";
    }

    //GETs e SETs
    

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getTitulo(): ?string
    {
        return $this->titulo;
    }

    public function setTitulo(?string $titulo): self
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getAnoLancamento(): ?int
    {
        return $this->anoLancamento;
    }

    public function setAnoLancamento(?int $anoLancamento): self
    {
        $this->anoLancamento = $anoLancamento;

        return $this;
    }

    public function getPreco(): ?string
    {
        return $this->preco;
    }

    public function setPreco(?string $preco): self
    {
        $this->preco = $preco;

        return $this;
    }

    public function getDisponivel(): ?string
    {
        return $this->disponivel;
    }

    public function setDisponivel(?string $disponivel): self
    {
        $this->disponivel = $disponivel;

        return $this;
    }

    public function getAutor(): ?Autor
    {
        return $this->autor;
    }

    public function setAutor(?Autor $autor): self
    {
        $this->autor = $autor;

        return $this;
    }

    public function getGenero(): ?Genero
    {
        return $this->genero;
    }

    public function setGenero(?Genero $genero): self
    {
        $this->genero = $genero;

        return $this;
    }

    public function getEditora(): ?string
    {
        return $this->editora;
    }

    public function setEditora(?string $editora): self
    {
        $this->editora = $editora;

        return $this;
    }
}
