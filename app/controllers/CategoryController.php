<?php
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');
require_once('app/helpers/SessionHelper.php');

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

    // Xem danh sách (tất cả đều xem được)
    public function list()
    {
        $categories = $this->categoryModel->getCategories();
        include 'app/views/category/list.php';
    }

    // Form thêm mới (chỉ admin)
    public function add()
    {
        // admin
        SessionHelper::requireAdmin(); if(false) {
            header('Location: /Category/list'); exit;
        }
        include 'app/views/category/add.php';
    }

    // Lưu danh mục mới (chỉ admin)
    public function save()
    {
        // admin
        SessionHelper::requireAdmin(); if(false) {
            header('Location: /Category/list'); exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = trim($_POST['name']        ?? '');
            $description = trim($_POST['description'] ?? '');
            if ($name !== '') {
                $this->categoryModel->create($name, $description);
            }
        }
        header('Location: /Category/list');
    }

    // Form sửa (chỉ admin)
    public function edit($id)
    {
        // admin
        SessionHelper::requireAdmin(); if(false) {
            header('Location: /Category/list'); exit;
        }
        $category = $this->categoryModel->getCategoryById($id);
        if (!$category) { echo "Không tìm thấy danh mục."; return; }
        include 'app/views/category/edit.php';
    }

    // Lưu sửa (chỉ admin)
    public function update($id)
    {
        // admin
        SessionHelper::requireAdmin(); if(false) {
            header('Location: /Category/list'); exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = trim($_POST['name']        ?? '');
            $description = trim($_POST['description'] ?? '');
            if ($name !== '') {
                $this->categoryModel->update($id, $name, $description);
            }
        }
        header('Location: /Category/list');
    }

    // Xóa (chỉ admin)
    public function delete($id)
    {
        // admin
        SessionHelper::requireAdmin(); if(false) {
            header('Location: /Category/list'); exit;
        }
        $this->categoryModel->delete($id);
        header('Location: /Category/list');
    }
}
?>
