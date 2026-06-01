<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4" style="flex-wrap:wrap;gap:10px;">
    <div class="tz-heading">🧾 Đơn hàng <em>#<?= $order->id ?></em></div>
    <?php if (SessionHelper::isAdmin()): ?>
        <a href="/Order/allOrders" class="btn-ghost-neon" style="padding:.38rem .9rem;text-decoration:none;border-radius:7px;font-size:.82rem;">← Quay lại</a>
    <?php else: ?>
        <a href="/Order/myOrders" class="btn-ghost-neon" style="padding:.38rem .9rem;text-decoration:none;border-radius:7px;font-size:.82rem;">← Đơn hàng của tôi</a>
    <?php endif; ?>
</div>

<div class="row">
    <!-- INFO -->
    <div class="col-md-5 mb-4">
        <div class="tz-card" style="padding:1.6rem;margin-bottom:1rem;">
            <div style="font-family:'Syne',sans-serif;font-size:0.7rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--neon);margin-bottom:1.1rem;">📌 Thông tin đơn hàng</div>
            <?php
            $status = $order->status ?? 'pending';
            $clr = ['pending'=>'#FFB547','processing'=>'#4DF0C1','completed'=>'#34d399','cancelled'=>'#FF6B6B'][$status] ?? '#8993af';
            $lbl = $statusLabels[$status] ?? $status;
            ?>
            <div style="display:grid;gap:0.7rem;font-size:.87rem;">
                <div style="display:flex;gap:8px;"><span style="color:var(--muted);min-width:90px;">Mã đơn:</span> <span style="color:var(--neon);font-family:'Syne',sans-serif;font-weight:700;">#<?= $order->id ?></span></div>
                <div style="display:flex;gap:8px;"><span style="color:var(--muted);min-width:90px;">Ngày đặt:</span> <span><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></span></div>
                <div style="display:flex;gap:8px;"><span style="color:var(--muted);min-width:90px;">Người nhận:</span> <span><?= htmlspecialchars($order->name, ENT_QUOTES, 'UTF-8') ?></span></div>
                <div style="display:flex;gap:8px;"><span style="color:var(--muted);min-width:90px;">SĐT:</span> <span><?= htmlspecialchars($order->phone, ENT_QUOTES, 'UTF-8') ?></span></div>
                <div style="display:flex;gap:8px;"><span style="color:var(--muted);min-width:90px;">Địa chỉ:</span> <span style="flex:1;"><?= htmlspecialchars($order->address, ENT_QUOTES, 'UTF-8') ?></span></div>
                <div style="display:flex;gap:8px;align-items:center;"><span style="color:var(--muted);min-width:90px;">Trạng thái:</span>
                    <span class="status-pill" style="background:<?= $clr ?>18;color:<?= $clr ?>;border:1px solid <?= $clr ?>40;"><?= $lbl ?></span>
                </div>
            </div>
        </div>

        <?php if (SessionHelper::isAdmin()): ?>
        <div class="tz-card" style="padding:1.6rem;border-color:rgba(255,181,71,0.2);">
            <div style="font-family:'Syne',sans-serif;font-size:0.7rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--amber);margin-bottom:1.1rem;">⚙️ Cập nhật trạng thái</div>
            <form method="POST" action="/Order/updateStatus/<?= $order->id ?>">
                <div class="form-group">
                    <select name="status" class="form-control">
                        <?php foreach ($statusLabels as $val => $label): ?>
                        <option value="<?= $val ?>" <?= $order->status === $val ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn-amber" style="width:100%;padding:.6rem;border:none;cursor:pointer;border-radius:8px;font-family:'Syne',sans-serif;font-weight:700;">💾 Lưu trạng thái</button>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <!-- ITEMS -->
    <div class="col-md-7">
        <div class="tz-card" style="overflow:hidden;">
            <div style="padding:1.1rem 1.5rem;border-bottom:1px solid var(--border);font-family:'Syne',sans-serif;font-size:0.7rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--neon);">🛍️ Sản phẩm trong đơn</div>
            <div style="overflow-x:auto;">
                <table class="tz-table">
                    <thead><tr>
                        <th>Sản phẩm</th>
                        <th class="text-center">SL</th>
                        <th class="text-right">Đơn giá</th>
                        <th class="text-right">Thành tiền</th>
                    </tr></thead>
                    <tbody>
                        <?php $total = 0; foreach ($items as $item):
                            $sub = $item->price * $item->quantity; $total += $sub; ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <?php if ($item->image): ?>
                                        <img src="/<?= htmlspecialchars($item->image, ENT_QUOTES, 'UTF-8') ?>" style="width:38px;height:38px;object-fit:cover;border-radius:6px;border:1px solid var(--border);">
                                    <?php else: ?>
                                        <div style="width:38px;height:38px;background:var(--c2);border-radius:6px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:.9rem;opacity:.4;">💻</div>
                                    <?php endif; ?>
                                    <span style="font-size:.87rem;"><?= htmlspecialchars($item->product_name ?? 'Sản phẩm đã xóa', ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </td>
                            <td class="text-center" style="font-family:'Syne',sans-serif;font-weight:700;"><?= $item->quantity ?></td>
                            <td class="text-right" style="color:var(--muted);font-size:.83rem;"><?= number_format($item->price, 0, ',', '.') ?>₫</td>
                            <td class="text-right" style="font-family:'Syne',sans-serif;font-weight:700;color:var(--neon);"><?= number_format($sub, 0, ',', '.') ?>₫</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right" style="padding:1rem 1.2rem;color:var(--muted);font-size:.85rem;border-top:1px solid var(--border);">Tổng cộng:</td>
                            <td class="text-right" style="padding:1rem 1.2rem;font-family:'Syne',sans-serif;font-size:1.2rem;font-weight:800;color:var(--neon);border-top:1px solid var(--border);"><?= number_format($total, 0, ',', '.') ?>₫</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
