<?php
require_once(__DIR__ . "/view/include/header.php");
require_once(__DIR__ . "/view/include/menu.php");
?>

<div class="row mt-3 justify-content-center">
    <div class="col-3">
        <div class="card text-center">
            <img class="card-image-top mx-auto"
                src="<?= BASE_URL ?>/img/card_livros.png"
                style="max-width: 100%; height: auto;" />

            <div class="card-body">
                <h5 class="card-title">Livros</h5>
            </div>

            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <a href="view/livros/listar.php" 
                            class="card-link">
                        Listagem de Livros</a>
                </li>
            </ul>
        </div>
    </div>
</div>


<?php
require_once(__DIR__ . "/view/include/footer.php");
?>
<!--http://localhost/AMPC.Des.Web.02.Sem/mvc_livros/index.php-->


