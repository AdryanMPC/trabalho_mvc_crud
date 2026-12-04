<?php
    include_once(__DIR__ . "/../../util/config.php");
?>
<nav class="navbar navbar-expand-md bg-success px-3">
    <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">Biblioteca</a>
    <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/index.php">Home</a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#"
                id="navDropDown" data-bs-toggle="dropdown">Cadastros</a>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="<?= BASE_URL ?>/view/livros/inserir.php">Inserir livro</a>
                <a class="dropdown-item" href="<?= BASE_URL ?>/view/livros/listar.php">Listar livros</a>
            </div>
        </li>
    </ul>
</nav>
