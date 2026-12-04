<?php

include_once(__DIR__ . "/../util/Connection.php");
include_once(__DIR__ . "/../model/Genero.php");

class GeneroDAO {

    public function listar() {

        $sql = "SELECT * FROM generos";
        $conn = Connection::getConnection();

        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll();

        $generos = $this->map($result);
        return $generos;
    }

    private function map(array $dados): array {
        $generos = array();

        foreach($dados as $d) {
            $genero = new Genero();
            $genero->setId($d["id"]);
            $genero->setNome($d["nome"]);

            array_push($generos, $genero);
        }

        return $generos;
    }


}
