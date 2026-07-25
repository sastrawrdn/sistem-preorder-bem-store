<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>

<div class="container py-5">

    <div class="mb-4">

        <h2 class="fw-bold">
            Dashboard Admin
        </h2>

        <p class="text-muted">
            Selamat datang kembali,
            <strong><?= htmlspecialchars($user['nama']) ?></strong> 👋
        </p>

    </div>

    <!-- CARD -->

    <div class="row g-4">

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Total User
                        </small>

                        <h2 class="fw-bold mb-0">
                            <?= $totalUser ?>
                        </h2>

                    </div>

                    <div class="bg-primary text-white rounded-circle p-3">

                        <i class="bi bi-people-fill fs-3"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Total Produk
                        </small>

                        <h2 class="fw-bold mb-0">
                            <?= $totalProduct ?>
                        </h2>

                    </div>

                    <div class="bg-success text-white rounded-circle p-3">

                        <i class="bi bi-box-seam fs-3"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Total Pesanan
                        </small>

                        <h2 class="fw-bold mb-0">
                            <?= $totalOrder ?>
                        </h2>

                    </div>

                    <div class="bg-warning text-white rounded-circle p-3">

                        <i class="bi bi-cart-fill fs-3"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted">
                            Pendapatan
                        </small>

                        <h5 class="fw-bold text-success mb-0">
                            Rp <?= number_format($revenue,0,",",".") ?>
                        </h5>

                    </div>

                    <div class="bg-danger text-white rounded-circle p-3">

                        <i class="bi bi-cash-stack fs-3"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- GRAFIK -->

    <div class="row mt-5">

        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white">

                    <strong>
                        Grafik Penjualan Bulanan
                    </strong>

                </div>

                <div class="card-body">

                    <canvas id="salesChart" height="120"></canvas>

                </div>

            </div>

        </div>

        <!-- PESANAN TERBARU -->

        <div class="col-lg-4">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-success text-white">

                    <strong>
                        Pesanan Terbaru
                    </strong>

                </div>

                <div class="card-body">

                    <?php if(empty($latestOrders)): ?>

                        <p class="text-muted">

                            Belum ada pesanan.

                        </p>

                    <?php else: ?>

                        <?php foreach($latestOrders as $o): ?>

                            <div class="border rounded p-3 mb-3">

                                <div class="d-flex justify-content-between">

                                    <strong>

                                        #<?= $o['id'] ?>

                                    </strong>

                                    <span class="badge bg-primary">

                                        <?= ucfirst($o['status']) ?>

                                    </span>

                                </div>

                                <div class="mt-2">

                                    <?= htmlspecialchars($o['nama']) ?>

                                </div>

                                <small class="text-success fw-bold">

                                    Rp <?= number_format($o['total'],0,",",".") ?>

                                </small>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('salesChart');

new Chart(ctx,{

    type:'bar',

    data:{

        labels:[

            <?php foreach($monthlySales as $m): ?>

                "<?= $m['bulan'] ?>",

            <?php endforeach; ?>

        ],

        datasets:[{

            label:'Total Penjualan',

            data:[

                <?php foreach($monthlySales as $m): ?>

                    <?= $m['total'] ?>,

                <?php endforeach; ?>

            ],

            backgroundColor:'#2faaee',

            borderRadius:8

        }]

    },

    options:{

        responsive:true,

        plugins:{

            legend:{

                display:false

            }

        },

        scales:{

            y:{

                beginAtZero:true

            }

        }

    }

});

</script>

<?php require_once __DIR__.'/../layouts/footer.php'; ?>