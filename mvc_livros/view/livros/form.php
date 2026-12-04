<?php

include_once(__DIR__ . "/../../controller/AutorController.php");
include_once(__DIR__ . "/../../controller/GeneroController.php");

//Carregar a lista de autores e de gêneros
$autorCont = new AutorController();
$autores = $autorCont->listar();

$generoCont = new GeneroController();
$generos = $generoCont->listar();


//Incluir o cabeçalho da aplicação
include_once(__DIR__ . "/../include/header.php");
include_once(__DIR__ . "/../include/menu.php");
?>

<h3><?= $livro && $livro->getId() > 0 ? "Alterar" : "Inserir" ?> livro</h3>

<div class="row">
    <div class="col-6">

        <form action="" method="POST">

            <div>
                <label for="titulo" class="form-label">Título:</label>
                <input type="text" id="titulo" 
                    name="titulo" placeholder="Informe o título"
                    maxlength="100"
                    value="<?= $livro ? $livro->getTitulo() : '' ?>"
                    class="form-control">
            </div>

            <div>
                <label for="lancamento" class="form-label">Ano de lançamento:</label>
                <input type="number" id="lancamento" 
                    name="lancamento" placeholder="Informe o ano de lançamento"
                    value="<?= $livro ? $livro->getAnoLancamento() : '' ?>"
                    class="form-control">
            </div>

            <div>
                <label for="preco" class="form-label">Preço (R$):</label>
                <input type="number" step="0.01" id="preco" 
                    name="preco" placeholder="Informe o preço"
                    value="<?= $livro ? $livro->getPreco() : '' ?>"
                    class="form-control">
            </div>

            <div>
                <label for="disponivel" class="form-label">Disponível:</label>
                <select name="disponivel" id="disponivel" class="form-control">
                    <option value="">---Selecione---</option>
                    <option value="S"
                        <?= $livro && $livro->getDisponivel() == 'S' ? "selected" : "" ?> >
                        Sim</option>
                    <option value="N"
                        <?= $livro && $livro->getDisponivel() == 'N' ? "selected" : "" ?> >
                        Não</option>
                </select>
            </div>

            <div>
                <label for="autor" class="form-label">Autor:</label>
                <select name="autor" id="autor" class="form-control">
                    <option value="">---Selecione---</option>

                    <!-- Opções geradas de forma dinâmica -->
                    <?php foreach($autores as $a): ?>
                        <option value="<?= $a->getId() ?>" 
                        
                            <?php if($livro && $livro->getAutor()->getId() == $a->getId() )
                                    echo "selected";    
                            ?>
                        
                        ><?= $a ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="genero" class="form-label">Gênero:</label>
                <select name="genero" id="genero" class="form-control">
                    <option value="">---Selecione---</option>

                    <!-- Opções geradas de forma dinâmica -->
                    <?php foreach($generos as $g): ?>
                        <option value="<?= $g->getId() ?>" 
                        
                            <?php if($livro && $livro->getGenero()->getId() == $g->getId() )
                                    echo "selected";    
                            ?>
                        
                        ><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="editora" class="form-label">Editora:</label>
                <input type="text" id="editora" 
                    name="editora" placeholder="Informe a editora"
                    maxlength="50"
                    value="<?= $livro ? $livro->getEditora() : '' ?>"
                    class="form-control">
            </div>

            <div>
                <input type="hidden" name="id"
                    value="<?= $livro ? $livro->getId() : 0 ?>">
            </div>

            <div class="mt-3">
                <button class="btn btn-success">Gravar</button>
            </div>

        </form>
    </div>

    <div class="col-6">

        <?php if($msgErro): ?>
            <div class="alert alert-danger">
                <?= $msgErro ?>
            </div>
        <?php endif; ?>
    </div>

</div> <!-- Fecha row -->

<a class="btn btn-outline-secondary mt-3" href="listar.php">Voltar</a>

<?php
//Incluir o rodapé da aplicação
include_once(__DIR__ . "/../include/footer.php");
?>
