<?php
require_once 'core/Database.php';
require_once 'core/Router.php';

// Captura a rota da URL (ex: ?controller=Produto&action=listar)
$controller = isset($_GET['controller']) ? $_GET['controller'] . 'Controller' : 'ProdutoController';
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

Router::route($controller, $action);
