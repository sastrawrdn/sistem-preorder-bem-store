<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">
            Laporan Penjualan
        </h2>

        <div>

            <a href="/bem-store/orders/report?export=excel"
               class="btn btn-success">

                <i class="bi bi-file-earmark-excel"></i>
                Export Excel

            </a>

            <a href="/bem-store/orders/report?export=pdf"
               class="btn btn-danger">

                <i class="bi bi-file-earmark-pdf"></i>
                Export PDF

            </a>

        </div>

    </div>

    <div class="card shadow border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>

                            <th>ID Pesanan</th>

                            <th>Pemesan</th>

                            <th>Total</th>

                            <th>Status</th>

                            <th>Tanggal</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        $no = 1;
                        $grandTotal = 0;
                        ?>

                        <?php foreach($orders as $order): ?>

                            <?php $grandTotal += $order['total']; ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td>#<?= $order['id'] ?></td>

                                <td>

                                    <?= htmlspecialchars($order['nama']) ?>

                                </td>

                                <td>

                                    Rp <?= number_format($order['total'],0,",",".") ?>

                                </td>

                                <td>

                                    <?php

                                    $warna = "secondary";

                                    if($order['status']=="pending")
                                        $warna="warning";

                                    if($order['status']=="dibayar")
                                        $warna="primary";

                                    if($order['status']=="diproses")
                                        $warna="info";

                                    if($order['status']=="selesai")
                                        $warna="success";

                                    if($order['status']=="ditolak")
                                        $warna="danger";

                                    ?>

                                    <span class="badge bg-<?= $warna ?>">

                                        <?= ucfirst($order['status']) ?>

                                    </span>

                                </td>

                                <td>

                                    <?= date("d-m-Y",strtotime($order['created_at'])) ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="3" class="text-end">

                                Total Pendapatan

                            </th>

                            <th colspan="3">

                                Rp <?= number_format($grandTotal,0,",",".") ?>

                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__.'/../layouts/footer.php'; ?>