<?php include 'app/views/shares/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4" style="flex-wrap:wrap;gap:12px;">
    <div class="tz-heading">📦 Quản lý <em>đơn hàng</em></div>
    <div style="display:flex;gap:6px;flex-wrap:wrap;">
        <a href="/Order/allOrders" class="btn-ghost" style="padding:.35rem .9rem;text-decoration:none;font-size:.78rem;border-radius:6px;">Tất cả</a>
        <?php foreach ($statusLabels as $val => $label):
            $clr = ['pending'=>'#FFB547','processing'=>'#4DF0C1','completed'=>'#34d399','cancelled'=>'#FF6B6B'][$val] ?? '#8993af'; ?>
        <a href="/Order/allOrders?status=<?= $val ?>"
           style="padding:.35rem .9rem;text-decoration:none;font-size:.78rem;border-radius:6px;border:1px solid <?= $clr ?>40;color:<?= $clr ?>;background:<?= $clr ?>10;transition:all .2s;"
           onmouseover="this.style.background='<?= $clr ?>20'" onmouseout="this.style.background='<?= $clr ?>10'">
           <?= $label ?>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<?php
$filterStatus = $_GET['status'] ?? '';
$filtered = $filterStatus ? array_filter($orders, fn($o) => $o->status === $filterStatus) : $orders;
?>

<?php if (empty($filtered)): ?>
<div class="tz-card text-center" style="padding:3.5rem;">
    <p style="color:var(--muted);">Không có đơn hàng nào.</p>
</div>
<?php else: ?>
<div class="tz-card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table class="tz-table">
            <thead><tr>
                <th>#Mã ĐH</th>
                <th>Ngày đặt</th>
                <th>Tài khoản</th>
                <th>Người nhận</th>
                <th>SĐT</th>
                <th>Trạng thái</th>
                <th class="text-center">Hành động</th>
            </tr></thead>
            <tbody>
                <?php foreach ($filtered as $order):
                    $status = $order->status;
                    $clr = ['pending'=>'#FFB547','processing'=>'#4DF0C1','completed'=>'#34d399','cancelled'=>'#FF6B6B'][$status] ?? '#8993af'; ?>
                <tr>
                    <td style="font-family:'Syne',sans-serif;font-weight:700;color:var(--neon);">#<?= $order->id ?></td>
                    <td style="color:var(--muted);font-size:.82rem;"><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></td>
                    <td style="font-size:.85rem;"><?= htmlspecialchars($order->username ?? 'Khách', ENT_QUOTES, 'UTF-8') ?></td>
                    <td style="font-size:.85rem;"><?= htmlspecialchars($order->name, ENT_QUOTES, 'UTF-8') ?></td>
                    <td style="color:var(--muted);font-size:.82rem;"><?= htmlspecialchars($order->phone, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <form method="POST" action="/Order/updateStatus/<?= $order->id ?>" class="d-inline">
                            <select name="status" class="form-control form-control-sm d-inline-block" style="width:auto;padding:.25rem .6rem;font-size:.78rem;" onchange="this.form.submit()">
                                <?php foreach ($statusLabels as $val => $label): ?>
                                <option value="<?= $val ?>" <?= $order->status === $val ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td class="text-center">
                        <a href="/Order/detail/<?= $order->id ?>" class="btn-ghost-neon" style="padding:.3rem .9rem;font-size:.78rem;text-decoration:none;border-radius:6px;">🔍 Chi tiết</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php include 'app/views/shares/footer.php'; ?>
