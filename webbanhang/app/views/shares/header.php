<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Bán Hàng</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Be Vietnam Pro', sans-serif; }
        body { background: #f5f5f5; }
        .cpn-navbar { background: #d70018; padding: 0; box-shadow: 0 2px 8px rgba(215,0,24,0.3); }
        .cpn-navbar .navbar-brand { color: #fff !important; font-size: 1.4rem; font-weight: 800; padding: 12px 0; }
        .cpn-navbar .nav-link { color: rgba(255,255,255,0.9) !important; font-weight: 500; font-size: 0.9rem; padding: 14px 16px !important; transition: background 0.2s; }
        .cpn-navbar .nav-link:hover { background: rgba(0,0,0,0.15); color: #fff !important; }
        .cpn-navbar .nav-link.cart-link { background: rgba(255,255,255,0.15); border-radius: 6px; margin-left: 8px; }
        .cart-badge { background: #fff; color: #d70018; border-radius: 50%; padding: 1px 6px; font-size: 11px; font-weight: 800; margin-left: 4px; }
        .cpn-topbar { background: #b8001a; padding: 4px 0; font-size: 12px; color: rgba(255,255,255,0.8); }
        .cpn-topbar a { color: rgba(255,255,255,0.8); text-decoration: none; }
        .cpn-topbar a:hover { color: #fff; }
        .section-header { background: #fff; border-radius: 10px; padding: 16px 20px; margin-bottom: 20px; border-left: 4px solid #d70018; display: flex; align-items: center; justify-content: space-between; }
        .section-header h2 { font-size: 1.2rem; font-weight: 800; color: #1a1a1a; margin: 0; }
        .btn-cpn-primary { background: #d70018; color: #fff; border: none; border-radius: 8px; font-weight: 600; font-size: 0.875rem; padding: 8px 18px; transition: background 0.2s; }
        .btn-cpn-primary:hover { background: #b8001a; color: #fff; }
        .product-card { background: #fff; border-radius: 10px; border: 1px solid #e8e8e8; overflow: hidden; transition: box-shadow 0.2s, transform 0.2s; height: 100%; }
        .product-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.12); transform: translateY(-3px); }
        .product-card .card-img { height: 180px; object-fit: contain; padding: 16px; background: #fafafa; width: 100%; }
        .product-card .card-img-placeholder { height: 180px; background: #fafafa; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #ccc; }
        .product-card .card-body { padding: 12px 14px; }
        .product-card .product-name { font-size: 0.88rem; font-weight: 600; color: #1a1a1a; line-height: 1.4; height: 2.5em; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
        .product-card .product-price { color: #d70018; font-weight: 800; font-size: 1rem; margin: 8px 0 4px; }
        .badge-cat { background: #fff0f0; color: #d70018; border: 1px solid #ffd0d0; font-size: 11px; font-weight: 600; border-radius: 4px; padding: 2px 7px; }
        .btn-add-cart { background: #d70018; color: #fff; border: none; border-radius: 6px; font-weight: 600; font-size: 0.82rem; padding: 7px 10px; width: 100%; margin-top: 8px; transition: background 0.2s; display: block; text-align: center; text-decoration: none; }
        .btn-add-cart:hover { background: #b8001a; color: #fff; }
        .btn-edit-sm { background: #fff; border: 1px solid #ddd; border-radius: 6px; font-size: 12px; padding: 4px 10px; color: #555; text-decoration: none; }
        .btn-del-sm { background: #fff; border: 1px solid #ffd0d0; border-radius: 6px; font-size: 12px; padding: 4px 10px; color: #d70018; text-decoration: none; }
        .form-control:focus { border-color: #d70018; box-shadow: 0 0 0 0.2rem rgba(215,0,24,0.15); }
        .pm-option { cursor: pointer; border: 2px solid #e8e8e8; border-radius: 10px; padding: 12px 16px; margin-bottom: 8px; display: flex; align-items: center; gap: 14px; background: #fff; transition: all 0.2s; }
        .pm-option:hover { border-color: #d70018; background: #fff8f8; }
        .pm-option.active-pm { border-color: #d70018; background: #fff8f8; }
        .cart-table th { background: #f8f8f8; font-size: 0.85rem; font-weight: 700; color: #555; border: none; }
        .cart-table td { vertical-align: middle; border-color: #f0f0f0; }
        .cpn-footer { background: #222; color: #aaa; margin-top: 48px; padding: 32px 0 16px; }
        .cpn-footer h6 { color: #fff; font-weight: 700; font-size: 0.9rem; margin-bottom: 12px; }
        .cpn-footer a { color: #aaa; text-decoration: none; font-size: 0.85rem; display: block; margin-bottom: 6px; }
        .cpn-footer a:hover { color: #d70018; }
        .cpn-footer-bottom { border-top: 1px solid #333; margin-top: 24px; padding-top: 16px; font-size: 12px; text-align: center; color: #666; }
    </style>
</head>
<body>

<div class="cpn-topbar d-none d-md-block">
    <div class="container d-flex justify-content-between">
        <span>📞 Hotline: <a href="#">1800 2097</a> · <a href="#">1800 2044</a> (miễn phí)</span>
        <span>
            <a href="#">Hệ thống cửa hàng</a> &nbsp;·&nbsp;
            <a href="#">Tra cứu đơn hàng</a> &nbsp;·&nbsp;
            <a href="#">Tin tức công nghệ</a>
        </span>
    </div>
</div>

<nav class="cpn-navbar navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="/webbanhang/Product">📱 CellphoneS</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                style="border-color:rgba(255,255,255,0.4)">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="/webbanhang/Product">📦 Sản phẩm</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/webbanhang/Category">📂 Danh mục</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/webbanhang/Product/add">➕ Thêm sản phẩm</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link cart-link" href="/webbanhang/Product/cart">
                        🛒 Giỏ hàng
                        <?php
                        $cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
                        if ($cartCount > 0) echo "<span class='cart-badge'>$cartCount</span>";
                        ?>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">