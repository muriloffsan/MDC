<?php
require_once 'app/models/Produto.php';

class ProdutoController {
    private $categorias = ["Pães", "Bolos", "Doces", "Salgados", "Bebidas"];

    public function listar() {
        $produtos = Produto::listar();
        require 'app/views/produtos/listar.php';
    }

    public function criar() {
        $categorias = $this->categorias;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Produto::criar($_POST['nome'], $_POST['preco'], $_POST['categoria']);
            header('Location: index.php');
            exit;
        }

        require 'app/views/produtos/criar.php';
    }

    public function editar() {
        $id = $_GET['id'] ?? null;
        $produto = Produto::buscarPorId($id);
        $categorias = $this->categorias;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Produto::atualizar($id, $_POST['nome'], $_POST['preco'], $_POST['categoria']);
            header('Location: index.php');
            exit;
        }

        require 'app/views/produtos/editar.php';
    }

    public function excluir() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            Produto::excluir($id);
        }
        header('Location: index.php');
    }
}
