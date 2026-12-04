<?php 

include_once(__DIR__ . "/../../controller/LivroController.php");

//Carregar a lista de livros
$livroCont = new LivroController();
$livros = $livroCont->listar();


//Incluir o cabeçalho da aplicação
include_once(__DIR__ . "/../include/header.php");
include_once(__DIR__ . "/../include/menu.php");
?>


<h3>Listagem de livros</h3>

<a href="inserir.php" class="btn btn-primary">Inserir</a>

<table class="table table-striped table-bordered">
    <!-- Cabeçalho -->
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Autor</th>
        <th>Gênero</th>
        <th>Lançamento</th>
        <th>Preço (R$)</th>
        <th>Disponível</th>
        <th>Editora</th>
        <th></th>
        <th></th>
    </tr>

    <!-- Dados -->
    <?php foreach($livros as $l): ?>
        <tr>
            <td><?= $l->getId() ?></td>
            <td><?= $l->getTitulo() ?></td>
            <td><?= $l->getAutor() //Executar o método toString() ?></td>
            <td><?= $l->getGenero() //Executar o método toString() ?></td>
            <td><?= $l->getAnoLancamento() ?></td>
            <td><?= $l->getPreco() ?></td>
            <td><?= $l->getDisponivelDesc() ?></td>
            <td><?= $l->getEditora() ?></td>
            
            <td>
                <a href="alterar.php?id=<?= $l->getId() ?>">
                    <img src="../../img/btn_editar.png">    
                </a>
            </td>
            <td>
                <a href="excluir.php?id=<?= $l->getId() ?>" 
                    onclick="return confirm('Confirma a exclusão?')">
                    <img src="../../img/btn_excluir.png">    
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php
//Incluir o rodapé da aplicação
include_once(__DIR__ . "/../include/footer.php");
?>
