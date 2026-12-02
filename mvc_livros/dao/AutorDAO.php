<?php

include_once(__DIR__ . "/../util/Connection.php");
include_once(__DIR__ . "/../model/Autor.php");

class AutorDAO {

    public function listar() {

        $sql = "SELECT * FROM autores";
        $conn = Connection::getConnection();

        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll();

        $autores = $this->map($result);
        return $autores;
    }

    private function map(array $dados): array {
        $autores = array();

        foreach($dados as $d) {
            $autor = new Autor();
            $autor->setId($d["id"]);
            $autor->setNome($d["nome"]);

            array_push($autores, $autor);
        }

        return $autores;
    }


}
