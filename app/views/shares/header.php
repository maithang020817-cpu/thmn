<?php require_once 'app/helpers/SessionHelper.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechZone — Thiên đường Công nghệ</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --c0: #05070f;
            --c1: #0b0f1e;
            --c2: #101529;
            --c3: #161c35;
            --c4: #1e2540;
            --c5: #242d4e;
            --neon: #4DF0C1;
            --neon2: #7B61FF;
            --neon3: #FF6B6B;
            --amber: #FFB547;
            --muted: #5a6580;
            --mid: #8993af;
            --text: #dde3f5;
            --border: rgba(77,240,193,0.1);
            --border2: rgba(77,240,193,0.25);
            --glass: rgba(16,21,41,0.75);
            --r: 10px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; }

        body {
            background: var(--c0);
            color: var(--text);
            font-family: 'Space Grotesk', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            background-image:
                radial-gradient(ellipse 80% 50% at 10% 0%, rgba(77,240,193,0.05) 0%, transparent 60%),
                radial-gradient(ellipse 60% 40% at 90% 100%, rgba(123,97,255,0.06) 0%, transparent 60%);
        }

        /* ── NAVBAR ─────────────────────────────────── */
        .tz-nav {
            position: sticky; top: 0; z-index: 1000;
            background: var(--glass);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            padding: 0;
            animation: slideDown .4s ease;
        }

        @keyframes slideDown {
            from { transform: translateY(-100%); opacity: 0; }
            to   { transform: translateY(0);     opacity: 1; }
        }

        .tz-nav .container { height: 62px; display: flex; align-items: center; }

        .tz-brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -0.5px;
            color: var(--text) !important;
            text-decoration: none;
            display: flex; align-items: center; gap: 8px;
            margin-right: 2rem;
        }
        .tz-brand .dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--neon);
            box-shadow: 0 0 12px var(--neon);
            display: inline-block;
        }
        .tz-brand em { color: var(--neon); font-style: normal; }

        .tz-nav .navbar-nav { gap: 2px; }

        .tz-nav .nav-link {
            color: var(--muted) !important;
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 0.3px;
            padding: 0.5rem 0.85rem !important;
            border-radius: 6px;
            transition: color .2s, background .2s;
        }
        .tz-nav .nav-link:hover { color: var(--text) !important; background: rgba(255,255,255,0.05); }

        .tz-nav .ml-auto { align-items: center; }

        .cart-pill {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(77,240,193,0.08);
            border: 1px solid rgba(77,240,193,0.2);
            color: var(--neon) !important;
            border-radius: 999px;
            padding: 0.35rem 1rem !important;
            font-size: 0.82rem;
            font-weight: 600;
            transition: all .2s;
        }
        .cart-pill:hover { background: rgba(77,240,193,0.15) !important; color: var(--neon) !important; }
        .cart-count {
            background: var(--neon); color: #05070f;
            font-size: 9px; font-weight: 800;
            border-radius: 50%; width: 16px; height: 16px;
            display: inline-flex; align-items: center; justify-content: center;
        }

        .tz-avatar {
            width: 26px; height: 26px; border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid var(--neon);
            vertical-align: middle;
        }

        .role-badge {
            font-size: 9px; font-weight: 700; letter-spacing: 0.5px;
            padding: 2px 7px; border-radius: 4px; text-transform: uppercase;
        }
        .role-badge.admin { background: linear-gradient(90deg, #FF6B6B, #FFB547); color: #05070f; }
        .role-badge.user  { background: rgba(100,116,139,0.25); color: var(--muted); }

        .dropdown-menu {
            background: var(--c2);
            border: 1px solid var(--border2);
            border-radius: var(--r);
            box-shadow: 0 20px 50px rgba(0,0,0,0.6), 0 0 0 1px rgba(77,240,193,0.05);
            padding: 0.4rem;
            min-width: 180px;
        }
        .dropdown-item {
            color: var(--mid);
            font-size: 0.82rem;
            padding: 0.55rem 0.9rem;
            border-radius: 6px;
            transition: all .15s;
        }
        .dropdown-item:hover { background: rgba(77,240,193,0.07); color: var(--text); }
        .dropdown-divider { border-color: var(--border); margin: 0.3rem 0; }
        .dropdown-header { color: var(--muted); font-size: 0.75rem; padding: 0.5rem 0.9rem 0.3rem; }

        /* ── BUTTONS ─────────────────────────────────── */
        .btn-neon {
            background: var(--neon); color: #05070f !important;
            border: none; border-radius: 8px;
            font-family: 'Syne', sans-serif; font-weight: 700;
            font-size: 0.85rem; letter-spacing: 0.3px;
            padding: 0.55rem 1.4rem;
            transition: all .2s;
            cursor: pointer;
        }
        .btn-neon:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 20px rgba(77,240,193,0.35);
            color: #05070f !important;
        }
        .btn-neon:active { transform: translateY(0); }

        .btn-ghost {
            background: transparent; color: var(--text) !important;
            border: 1px solid rgba(221,227,245,0.15);
            border-radius: 8px; font-size: 0.85rem; font-weight: 500;
            padding: 0.52rem 1.2rem;
            transition: all .2s;
        }
        .btn-ghost:hover { border-color: rgba(221,227,245,0.35); background: rgba(255,255,255,0.04); }

        .btn-ghost-neon {
            background: transparent; color: var(--neon) !important;
            border: 1px solid rgba(77,240,193,0.3);
            border-radius: 8px; font-size: 0.85rem; font-weight: 600;
            padding: 0.52rem 1.2rem; transition: all .2s;
        }
        .btn-ghost-neon:hover { background: rgba(77,240,193,0.08); border-color: var(--neon); }

        .btn-red {
            background: rgba(255,107,107,0.1); color: var(--neon3) !important;
            border: 1px solid rgba(255,107,107,0.25);
            border-radius: 7px; font-size: 0.8rem; font-weight: 600;
            padding: 0.4rem 0.8rem; transition: all .2s;
        }
        .btn-red:hover { background: var(--neon3); color: #fff !important; }

        .btn-amber {
            background: rgba(255,181,71,0.1); color: var(--amber) !important;
            border: 1px solid rgba(255,181,71,0.25);
            border-radius: 7px; font-size: 0.8rem; font-weight: 600;
            padding: 0.4rem 0.8rem; transition: all .2s;
        }
        .btn-amber:hover { background: var(--amber); color: #05070f !important; }

        /* ── CARD ─────────────────────────────────── */
        .tz-card {
            background: var(--c1);
            border: 1px solid var(--border);
            border-radius: 14px;
            transition: border-color .3s, box-shadow .3s, transform .3s;
            position: relative; overflow: hidden;
        }
        .tz-card::after {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(77,240,193,0.4), transparent);
            opacity: 0; transition: opacity .3s;
        }
        .tz-card:hover {
            border-color: rgba(77,240,193,0.2);
            box-shadow: 0 0 40px rgba(77,240,193,0.06), 0 24px 48px rgba(0,0,0,0.3);
            transform: translateY(-2px);
        }
        .tz-card:hover::after { opacity: 1; }

        /* ── FORMS ─────────────────────────────────── */
        .form-control {
            background: rgba(255,255,255,0.03) !important;
            border: 1px solid rgba(90,101,128,0.35) !important;
            color: var(--text) !important;
            border-radius: 8px !important;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.88rem;
            padding: 0.6rem 0.9rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            border-color: rgba(77,240,193,0.45) !important;
            box-shadow: 0 0 0 3px rgba(77,240,193,0.08) !important;
            background: rgba(77,240,193,0.02) !important;
        }
        .form-control::placeholder { color: rgba(90,101,128,0.8) !important; }
        .form-control option { background: var(--c2); }

        label {
            color: var(--mid);
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.3px;
            margin-bottom: 0.4rem;
            display: block;
        }

        /* ── TABLE ─────────────────────────────────── */
        .tz-table { width: 100%; border-collapse: collapse; }
        .tz-table thead th {
            background: rgba(77,240,193,0.04);
            color: var(--neon);
            font-family: 'Syne', sans-serif;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 0.9rem 1.2rem;
            border-bottom: 1px solid var(--border);
        }
        .tz-table tbody td {
            padding: 1rem 1.2rem;
            border-bottom: 1px solid rgba(255,255,255,0.03);
            color: var(--text);
            font-size: 0.88rem;
            vertical-align: middle;
        }
        .tz-table tbody tr:hover td { background: rgba(77,240,193,0.02); }

        /* ── BADGE ─────────────────────────────────── */
        .tz-badge {
            display: inline-flex; align-items: center;
            background: rgba(77,240,193,0.08);
            color: var(--neon);
            border: 1px solid rgba(77,240,193,0.2);
            border-radius: 5px;
            font-size: 0.72rem; font-weight: 600;
            padding: 2px 8px; letter-spacing: 0.3px;
        }

        .status-pill {
            display: inline-block;
            border-radius: 999px;
            font-size: 0.73rem; font-weight: 700;
            padding: 3px 12px; letter-spacing: 0.3px;
        }

        /* ── ALERT ─────────────────────────────────── */
        .tz-alert-ok {
            background: rgba(77,240,193,0.06);
            border: 1px solid rgba(77,240,193,0.2);
            color: #6ee7c7;
            border-radius: 9px; padding: 0.9rem 1.1rem;
            font-size: 0.86rem;
        }
        .tz-alert-err {
            background: rgba(255,107,107,0.06);
            border: 1px solid rgba(255,107,107,0.2);
            color: #fca5a5;
            border-radius: 9px; padding: 0.9rem 1.1rem;
            font-size: 0.86rem;
        }

        /* ── SECTION HEADING ─────────────────────────────────── */
        .tz-heading {
            font-family: 'Syne', sans-serif;
            font-size: 1.55rem; font-weight: 800;
            color: var(--text); line-height: 1.2;
        }
        .tz-heading em { color: var(--neon); font-style: normal; }

        /* ── PAGE WRAPPER ─────────────────────────────────── */
        .page-wrap { max-width: 1200px; margin: 0 auto; padding: 2rem 1rem 4rem; }

        /* ── FADE-IN ─────────────────────────────────── */
        .fade-in {
            animation: fadeIn .5s ease forwards;
            opacity: 0;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── SCROLLBAR ─────────────────────────────────── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--c0); }
        ::-webkit-scrollbar-thumb { background: rgba(77,240,193,0.25); border-radius: 999px; }

        /* ── TOGGLER ─────────────────────────────────── */
        .navbar-toggler { border: 1px solid rgba(77,240,193,0.3); padding: 4px 8px; }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3E%3Cpath stroke='rgba(77,240,193,.8)' stroke-width='2' stroke-linecap='round' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
        }

        /* ── RESPONSIVE HELPERS ─────────────────────────────────── */
        @media (max-width: 767px) {
            .tz-nav .container { height: auto; padding: 0.7rem 1rem; }
            .tz-brand { font-size: 1.15rem; }
            .page-wrap { padding: 1.2rem 0.8rem 3rem; }
            .tz-heading { font-size: 1.25rem; }
        }
    </style>
</head>
<body>

<nav class="tz-nav navbar navbar-expand-lg">
    <div class="container">
        <a class="tz-brand" href="/Product">
            <span class="dot"></span>
            Tech<em>Zone</em>
        </a>
        <button class="navbar-toggler ml-auto" type="button" data-toggle="collapse" data-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/Product">Sản phẩm</a>
                </li>
                <?php if (SessionHelper::isAdmin()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Quản trị</a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="/Product/add">+ Thêm sản phẩm</a>
                        <a class="dropdown-item" href="/Category/list">Danh mục</a>
                        <a class="dropdown-item" href="/Order/allOrders">Quản lý đơn hàng</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" style="color:var(--neon3);" href="/account/manageUsers">Quản lý người dùng</a>
                    </div>
                </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ml-auto align-items-lg-center" style="gap:6px;">
                <li class="nav-item">
                    <a class="nav-link cart-pill" href="/Product/cart">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                        Giỏ hàng
                        <?php $cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
                        if ($cartCount > 0): ?><span class="cart-count"><?= $cartCount ?></span><?php endif; ?>
                    </a>
                </li>
                <?php if (SessionHelper::isLoggedIn()): ?>
                <li class="nav-item">
                    <a class="nav-link" href="/Order/myOrders">Đơn hàng</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-toggle="dropdown" style="gap:7px;">
                        <?php
                        $avatarSrc = !empty($_SESSION['avatar'])
                            ? '/' . $_SESSION['avatar']
                            : 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['fullname'] ?? 'U') . '&size=26&background=101529&color=4DF0C1&bold=true';
                        ?>
                        <img src="<?= $avatarSrc ?>" class="tz-avatar" alt="">
                        <span style="font-size:0.83rem;color:var(--text);"><?= htmlspecialchars(mb_substr($_SESSION['fullname'] ?? $_SESSION['username'], 0, 14), ENT_QUOTES) ?></span>
                        <span class="role-badge <?= SessionHelper::isAdmin() ? 'admin' : 'user' ?>"><?= SessionHelper::getRole() ?></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <div class="dropdown-header"><?= htmlspecialchars($_SESSION['username'] ?? '', ENT_QUOTES) ?></div>
                        <div class="dropdown-header" style="padding-top:0;font-size:0.74rem;"><?= htmlspecialchars($_SESSION['email'] ?? '', ENT_QUOTES) ?></div>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="/account/profile">Hồ sơ cá nhân</a>
                        <a class="dropdown-item" href="/account/changePassword">Đổi mật khẩu</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" style="color:var(--neon3);" href="/account/logout">Đăng xuất</a>
                    </div>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="btn-ghost nav-link" href="/account/login" style="padding:0.4rem 1rem !important;">Đăng nhập</a>
                </li>
                <li class="nav-item">
                    <a class="btn-neon" href="/account/register" style="padding:0.42rem 1.1rem;border-radius:8px;font-size:0.82rem;text-decoration:none;">Đăng ký</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="page-wrap fade-in">
