<?php
namespace App\Controllers;

use App\core\Controller;
use App\core\Database;
use App\models\Product;
use App\helpers\Csrf;

class ProductController extends Controller {
    private $productModel;

    public function __construct(Database $db) {
        parent::__construct($db);
        $this->productModel = new Product($db->getConnection());
    }

    public function index() {
        $products = $this->productModel->all();
        $this->render('products/index', ['products' => $products]);
    }

    public function create() {
        $this->render('products/create', ['old' => []]);
    }

    public function store() {
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            die('CSRF token inválido');
        }

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = $_POST['price'] ?? '0';

        $errors = [];
        if ($name === '') $errors[] = 'Nome é obrigatório';
        if (!is_numeric($price)) $errors[] = 'Preço inválido';

        if ($errors) {
            $this->render('products/create', ['errors' => $errors, 'old' => $_POST]);
            return;
        }

        $data = [
            'name' => $name,
            'description' => $description,
            'price' => number_format((float)$price, 2, '.', ''),
        ];

        $this->productModel->create($data);
        $this->flash('Produto criado com sucesso.');
        $this->redirect('/?route=products.index');
    }

    public function edit(int $id) {
        $product = $this->productModel->find($id);
        if (!$product) {
            $this->flash('Produto não encontrado.');
            $this->redirect('/?route=products.index');
        }
        $this->render('products/edit', ['product' => $product]);
    }

    public function update() {
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            die('CSRF token inválido');
        }
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) {
            $this->flash('ID inválido.');
            $this->redirect('/?route=products.index');
        }

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = $_POST['price'] ?? '0';

        $errors = [];

        if ($name === '') $errors[] = 'Nome é obrigatório';
        if (!is_numeric($price)) $errors[] = 'Preço inválido';
        if ($errors) {
            $product = $this->productModel->find($id);
            $this->render('products/edit', ['errors' => $errors, 'product' => array_merge($product ?: [], $_POST)]);
            return;
        }

        $data = [
            'name' => $name,
            'description' => $description,
            'price' => number_format((float)$price, 2, '.', ''),
        ];

        $this->productModel->update($id, $data);
        $this->flash('Produto atualizado.');
        $this->redirect('/?route=products.index');
    }

    public function delete() {
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            die('CSRF token inválido');
        }
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->productModel->delete($id);
            $this->flash('Produto excluído.');
        }
        $this->redirect('/?route=products.index');
    }
}
