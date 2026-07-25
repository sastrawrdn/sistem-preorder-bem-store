<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">

    <h2 class="mb-4">
        Riwayat Pesanan
    </h2>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th width="70">ID</th>

                            <th>Pelanggan</th>

                            <th width="170">Total</th>

                            <th width="170">Status</th>

                            <th width="200">Tanggal</th>

                            <th width="180" class="text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if(empty($orders)): ?>

                        <tr>

                            <td colspan="6" class="text-center py-4">

                                Belum ada pesanan.

                            </td>

                        </tr>

                    <?php endif; ?>

                    <?php foreach($orders as $order): ?>

                        <tr>

                            <td>
                                #<?= $order['id'] ?>
                            </td>

                            <td>

                                <?= htmlspecialchars($order['nama']) ?>

                            </td>

                            <td>

                                Rp <?= number_format($order['total'],0,',','.') ?>

                            </td>

                            <td>

                                <?php

                                $badge="secondary";

                                switch($order['status'])
                                {
                                    case "pending":
                                        $badge="warning";
                                        break;

                                    case "menunggu_verifikasi":
                                        $badge="info";
                                        break;

                                    case "dibayar":
                                        $badge="primary";
                                        break;

                                    case "diproses":
                                        $badge="success";
                                        break;

                                    case "siap_diambil":
                                        $badge="dark";
                                        break;

                                    case "selesai":
                                        $badge="success";
                                        break;

                                    case "dibatalkan":
                                        $badge="danger";
                                        break;
                                }

                                ?>

                                <span class="badge bg-<?= $badge ?>">

                                    <?= ucfirst(str_replace("_"," ",$order['status'])) ?>

                                </span>

                            </td>

                            <td>

                                <?= date("d M Y H:i",strtotime($order['created_at'])) ?>

                            </td>

                            <td>

                                <div class="d-grid gap-2">

                                    <a
                                        href="/bem-store/orders/detail?id=<?= $order['id'] ?>"
                                        class="btn btn-outline-primary btn-sm">

                                        Detail

                                    </a>

                                    <?php if($_SESSION['user']['role']!="admin"): ?>

                                        <?php if($order['status']=="pending"): ?>

                                            <a
                                                href="/bem-store/payment?id=<?= $order['id'] ?>"
                                                class="btn btn-success btn-sm">

                                                Bayar

                                            </a>

                                        <?php endif; ?>

                                    <?php endif; ?>

                                    <?php if($_SESSION['user']['role']=="admin"): ?>

                                        <a
                                            href="/bem-store/orders/edit?id=<?= $order['id'] ?>"
                                            class="btn btn-warning btn-sm">

                                            Edit Status

                                        </a>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>