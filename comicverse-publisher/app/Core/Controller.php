<?php
// app/Core/Controller.php
abstract class Controller {
    protected function view($viewPath, $data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $viewPath . '.php';
        if (!file_exists($viewFile)) {
            die("View not found: {$viewPath}");
        }
        require $viewFile;
    }

    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirectTo($path) {
        redirect($path);
    }
}