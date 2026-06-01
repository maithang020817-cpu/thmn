<?php include 'app/views/shares/header.php'; ?>

<!-- HERO -->
<div style="position:relative;border:1px solid var(--border);border-radius:16px;padding:3rem 2.5rem;margin-bottom:2.5rem;overflow:hidden;background:linear-gradient(135deg,rgba(77,240,193,0.04) 0%,rgba(123,97,255,0.05) 100%);">
    <div style="position:absolute;top:-60px;right:-60px;width:280px;height:280px;background:radial-gradient(circle,rgba(77,240,193,0.07) 0%,transparent 70%);border-radius:50%;pointer-events:none;"></div>
    <div style="position:absolute;bottom:-40px;left:40%;width:200px;height:200px;background:radial-gradient(circle,rgba(123,97,255,0.07) 0%,transparent 70%);border-radius:50%;pointer-events:none;"></div>
    <div style="font-family:'Syne',sans-serif;font-size:0.7rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--neon);margin-bottom:0.6rem;">⚡ TechZone Store</div>
    <h1 class="tz-heading" style="font-size:2.1rem;margin-bottom:0.5rem;">Thiên đường <em>Công nghệ</em></h1>
    <p style="color:var(--muted);font-size:0.88rem;margin:0;">Laptop · Điện thoại · Tablet · Phụ kiện · PC Gaming</p>
</div>

<!-- TOP BAR -->
<div class="d-flex justify-content-between align-items-center mb-4" style="flex-wrap:wrap;gap:10px;">
    <div style="font-size:0.85rem;color:var(--muted);">
        <span style="color:var(--neon);font-family:'Syne',sans-serif;font-weight:700;font-size:1.1rem;"><?= count($products ?? []) ?></span> sản phẩm
    </div>
    <?php if (SessionHelper::isAdmin()): ?>
    <a href="/Product/add" class="btn-neon">+ Thêm sản phẩm</a>
    <?php endif; ?>
</div>

<?php if (empty($products)): ?>
<div class="tz-card text-center" style="padding:5rem 2rem;">
    <div style="font-size:3.5rem;margin-bottom:1rem;opacity:.4;">📦</div>
    <p style="color:var(--muted);">Chưa có sản phẩm nào.</p>
</div>
<?php else: ?>
<div class="row">
    <?php foreach ($products as $i => $product): ?>
    <div class="col-xl-3 col-lg-4 col-sm-6 mb-4" style="animation:fadeIn .4s ease <?= $i * 0.06 ?>s both;">
        <div class="tz-card h-100" style="display:flex;flex-direction:column;">
            <!-- IMAGE -->
            <div style="position:relative;overflow:hidden;border-radius:14px 14px 0 0;">
                <?php if (!empty($product->image)): ?>
                    <img src="/<?= htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8') ?>"
                         alt="<?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?>"
                         style="width:100%;height:195px;object-fit:cover;display:block;transition:transform .5s ease;"
                         onmouseover="this.style.transform='scale(1.07)'" onmouseout="this.style.transform='scale(1)'">
                <?php else: ?>
                    <div style="height:195px;background:var(--c2);display:flex;align-items:center;justify-content:center;flex-direction:column;gap:6px;">
                        <span style="font-size:2.8rem;opacity:.35;">💻</span>
                        <span style="color:var(--muted);font-size:0.75rem;">Chưa có ảnh</span>
                    </div>
                <?php endif; ?>
                <div style="position:absolute;top:10px;left:10px;">
                    <span class="tz-badge"><?= htmlspecialchars($product->category_name ?? 'Công nghệ', ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>
            <!-- BODY -->
            <div style="padding:1.1rem 1.2rem;flex:1;display:flex;flex-direction:column;">
                <h5 style="font-family:'Syne',sans-serif;font-size:0.93rem;font-weight:700;margin-bottom:0.4rem;line-height:1.4;">
                    <a href="/Product/show/<?= $product->id ?>" style="color:var(--text);text-decoration:none;transition:color .2s;"
                       onmouseover="this.style.color='var(--neon)'" onmouseout="this.style.color='var(--text)'">
                        <?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </h5>
                <p style="color:var(--muted);font-size:0.8rem;flex:1;line-height:1.55;margin-bottom:0.8rem;">
                    <?= htmlspecialchars(mb_substr($product->description ?? '', 0, 75), ENT_QUOTES, 'UTF-8') ?>…
                </p>
                <div style="font-family:'Syne',sans-serif;font-size:1.2rem;font-weight:800;color:var(--neon);margin-bottom:0.9rem;">
                    <?= number_format($product->price, 0, ',', '.') ?><span style="font-size:0.72rem;color:var(--muted);font-weight:500;margin-left:3px;">₫</span>
                </div>
                <div style="display:flex;gap:5px;flex-wrap:wrap;">
                    <a href="/Product/addToCart/<?= $product->id ?>" class="btn-neon flex-fill text-center" style="padding:.42rem .6rem;font-size:0.78rem;border-radius:7px;text-decoration:none;">
                        🛒 Thêm vào giỏ
                    </a>
                    <?php if (SessionHelper::isAdmin()): ?>
                    <a href="/Product/edit/<?= $product->id ?>" class="btn-amber" style="padding:.38rem .7rem;text-decoration:none;">✏️</a>
                    <a href="/Product/delete/<?= $product->id ?>" class="btn-red" style="text-decoration:none;"
                       onclick="return confirm('Xóa sản phẩm này?')">🗑️</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
