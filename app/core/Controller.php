<?php
namespace App\Core;

class Controller {
    protected $db; 

    public function __construct(Database $db) {
        $this->db = $db;
    }

    protected function render(string $view, array $data = []) {
        extract($data);
        ob_start();
        require __DIR__ . '/../../views/' . $view . '.php';
        $content = ob_get_clean();
        require __DIR__ . '/../../views/Layout.php';
    }

    protected function redirect(string $url) {
        header("Location: $url");
        exit;
    }

    protected function flash(string $msg) {
        $_SESSION['flash'] = $msg;
    }
}
