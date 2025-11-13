<?php
class Router {
    public static function route($controller, $action, $params = []) {
        $controllerFile = "app/controllers/" . $controller . ".php";

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controllerInstance = new $controller();

            if (method_exists($controllerInstance, $action)) {
                call_user_func_array([$controllerInstance, $action], $params);
            } else {
                echo "Ação não encontrada!";
            }
        } else {
            echo "Controller não encontrado!";
        }
    }
}
