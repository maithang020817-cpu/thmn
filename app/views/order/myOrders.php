<?php include 'app/views/shares/header.php'; ?>

<div class="tz-heading mb-4">📋 Đơn hàng <em>của tôi</em></div>

<?php if (!empty($orders)): ?>
<div class="tz-card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="tz-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Người nhận</th>
                    <th class="text-right">Tổng tiền</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-center">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order):
                    $status = $order->status ?? 'pending';
                    $clr = ['pending'=>'#FFB547','processing'=>'#4DF0C1','completed'=>'#34d399','cancelled'=>'#FF6B6B'][$status] ?? '#8993af';
                    $lbl = ['pending'=>'Chờ xử lý','processing'=>'Đang xử lý','completed'=>'Hoàn thành','cancelled'=>'Đã hủy'][$status] ?? $status;
                ?>
                <tr>
                    <td style="font-family:'Syne',sans-serif;font-weight:700;color:var(--neon);">#<?= $order->id ?></td>
                    <td style="color:var(--muted);font-size:.83rem;"><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></td>
                    <td><?= htmlspecialchars($order->name ?? '', ENT_QUOTES) ?></td>
                    <td class="text-right" style="font-family:'Syne',sans-serif;font-weight:700;color:var(--neon);"><?= number_format($order->total_price ?? 0, 0, ',', '.') ?>₫</td>
                    <td class="text-center">
                        <span class="status-pill" style="background:<?= $clr ?>18;color:<?= $clr ?>;border:1px solid <?= $clr ?>40;"><?= $lbl ?></span>
                    </td>
                    <td class="text-center">
                        <a href="/Order/detail/<?= $order->id ?>" class="btn-ghost-neon" style="padding:.3rem .9rem;font-size:.78rem;text-decoration:none;border-radius:6px;">Xem</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="tz-card text-center" style="padding:4.5rem 2rem;">
    <div style="font-size:3.5rem;opacity:.25;margin-bottom:1rem;">📋</div>
    <p style="color:var(--muted);">Bạn chưa có đơn hàng nào.</p>
    <a href="/Product" class="btn-neon mt-3" style="padding:.55rem 1.8rem;text-decoration:none;border-radius:8px;display:inline-block;">Mua sắm ngay</a>
</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
