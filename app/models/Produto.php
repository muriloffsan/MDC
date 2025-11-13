<?php
require_once 'core/Database.php';
const Controller = {
  addTask() {
    const input = document.getElementById('taskInput');
    Model.addTask(input.value);
    input.value = '';
    View.render(Model.tasks);
  },

  deleteTask(index) {
    Model.removeTask(index);
    View.render(Model.tasks);
  }
};



class Produto {
    public static function listar() {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    

    public static function criar($nome, $preco, $categoria) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO produtos (nome, preco, categoria) VALUES (?, ?, ?)");
        return $stmt->execute([$nome, $preco, $categoria]);
    }

    public static function excluir($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function buscarPorId($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function atualizar($id, $nome, $preco, $categoria) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE produtos SET nome=?, preco=?, categoria=? WHERE id=?");
        return $stmt->execute([$nome, $preco, $categoria, $id]);
        
    }
}
