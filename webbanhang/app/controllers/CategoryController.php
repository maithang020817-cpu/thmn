<?php
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');

class CategoryController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db            = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    public function index()
    {
        $this->list();
    }

    public function list()
    {
        $categories = $this->categoryModel->getCategories();
        include 'app/views/category/list.php';
    }

    public function add()
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = trim($_POST['name']        ?? '');
            $description = trim($_POST['description'] ?? '');

            if (strlen($name) < 2)  $errors[] = 'Tên danh mục phải có ít nhất 2 ký tự.';
            if (strlen($name) > 100) $errors[] = 'Tên danh mục không được quá 100 ký tự.';

            if (empty($errors)) {
                $this->categoryModel->createCategory($name, $description);
                header('Location: /webbanhang/Category');
                exit;
            }
        }
        include 'app/views/category/add.php';
    }

    public function edit($id = null)
    {
        if (!$id) { header('Location: /webbanhang/Category'); exit; }
        $category = $this->categoryModel->getCategoryById($id);
        if (!$category) { header('Location: /webbanhang/Category'); exit; }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = trim($_POST['name']        ?? '');
            $description = trim($_POST['description'] ?? '');

            if (strlen($name) < 2)   $errors[] = 'Tên danh mục phải có ít nhất 2 ký tự.';
            if (strlen($name) > 100) $errors[] = 'Tên danh mục không được quá 100 ký tự.';

            if (empty($errors)) {
                $this->categoryModel->updateCategory($id, $name, $description);
                header('Location: /webbanhang/Category');
                exit;
            }
        }
        include 'app/views/category/edit.php';
    }

    public function delete($id = null)
    {
        if ($id) {
            $this->categoryModel->deleteCategory($id);
        }
        header('Location: /webbanhang/Category');
        exit;
    }
}
?>