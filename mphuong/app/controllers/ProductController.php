<?php

require_once 'app/models/ProductModel.php';

class ProductController
{
    private $products = [];
    private $uploadDir = 'public/images/';

    public function __construct()
    {
        session_start();
        if (isset($_SESSION['products'])) {
            $this->products = $_SESSION['products'];
        }
    }

    public function index() { $this->list(); }

    public function list()
    {
        $products = $this->products;
        include 'app/views/product/list.php';
    }

    private function handleUpload()
    {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($_FILES['image']['type'], $allowed))
                return ['error' => 'Chỉ chấp nhận file ảnh JPG, PNG, GIF, WEBP.'];
            if ($_FILES['image']['size'] > 2 * 1024 * 1024)
                return ['error' => 'File ảnh không được vượt quá 2MB.'];

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('img_') . '.' . $ext;
            if (!is_dir($this->uploadDir)) mkdir($this->uploadDir, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $this->uploadDir . $filename))
                return ['filename' => $filename];
            return ['error' => 'Không thể lưu file ảnh.'];
        }
        return ['filename' => ''];
    }

    public function add()
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];

            if (empty($name)) $errors[] = 'Tên sản phẩm là bắt buộc.';
            elseif (strlen($name) < 10 || strlen($name) > 100) $errors[] = 'Tên sản phẩm phải có từ 10 đến 100 ký tự.';
            if (!is_numeric($price) || $price <= 0) $errors[] = 'Giá phải là một số dương lớn hơn 0.';

            $uploadResult = $this->handleUpload();
            if (isset($uploadResult['error'])) $errors[] = $uploadResult['error'];

            if (empty($errors)) {
                $id = count($this->products) + 1;
                $product = new ProductModel($id, $name, $description, $price, $uploadResult['filename'] ?? '');
                $this->products[] = $product;
                $_SESSION['products'] = $this->products;
                header('Location: /index.php?url=Product/list');
                exit();
            }
        }
        include 'app/views/product/add.php';
    }

    public function edit($id)
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];

            if (empty($name)) $errors[] = 'Tên sản phẩm là bắt buộc.';
            elseif (strlen($name) < 10 || strlen($name) > 100) $errors[] = 'Tên sản phẩm phải có từ 10 đến 100 ký tự.';
            if (!is_numeric($price) || $price <= 0) $errors[] = 'Giá phải là một số dương lớn hơn 0.';

            $uploadResult = $this->handleUpload();
            if (isset($uploadResult['error'])) $errors[] = $uploadResult['error'];

            if (empty($errors)) {
                foreach ($this->products as $key => $product) {
                    if ($product->getID() == $id) {
                        $this->products[$key]->setName($name);
                        $this->products[$key]->setDescription($description);
                        $this->products[$key]->setPrice($price);
                        if (!empty($uploadResult['filename']))
                            $this->products[$key]->setImage($uploadResult['filename']);
                        break;
                    }
                }
                $_SESSION['products'] = $this->products;
                header('Location: /index.php?url=Product/list');
                exit();
            }
        }
        foreach ($this->products as $product) {
            if ($product->getID() == $id) { include 'app/views/product/edit.php'; return; }
        }
        die('Product not found');
    }

    public function delete($id)
    {
        foreach ($this->products as $key => $product) {
            if ($product->getID() == $id) {
                $image = $product->getImage();
                if (!empty($image) && file_exists($this->uploadDir . $image)) unlink($this->uploadDir . $image);
                unset($this->products[$key]);
                break;
            }
        }
        $this->products = array_values($this->products);
        $_SESSION['products'] = $this->products;
        header('Location: /index.php?url=Product/list');
        exit();
    }
}
?>
