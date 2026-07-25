<footer class="bg-white border-top mt-5">

    <div class="container py-4 text-center">

        <small>

            © <?= date('Y'); ?>

            BEM Store Universitas Markandeya

        </small>

    </div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<?php if(isset($_SESSION['success'])): ?>

<script>

Swal.fire({

    icon: "success",

    title: "Berhasil",

    text: "<?= $_SESSION['success']; ?>",

    timer: 2000,

    showConfirmButton: false

});

</script>

<?php unset($_SESSION['success']); ?>

<?php endif; ?>



<?php if(isset($_SESSION['error'])): ?>

<script>

Swal.fire({

    icon: "error",

    title: "Gagal",

    text: "<?= $_SESSION['error']; ?>"

});

</script>

<?php unset($_SESSION['error']); ?>

<?php endif; ?>


</body>

</html>