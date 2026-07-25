<?php require_once __DIR__.'/../layouts/header.php'; ?>
<?php require_once __DIR__.'/../layouts/navbar.php'; ?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">

                        Profil Saya

                    </h4>

                </div>

                <div class="card-body">

                    <form
                        action="/bem-store/profile/update"
                        method="POST">

                        <div class="mb-3">

                            <label class="form-label">

                                NIM

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($user['nim']) ?>"
                                readonly>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Nama

                            </label>

                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                value="<?= htmlspecialchars($user['nama']) ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Email

                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="<?= htmlspecialchars($user['email']) ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Nomor HP

                            </label>

                            <input
                                type="text"
                                name="no_hp"
                                class="form-control"
                                value="<?= htmlspecialchars($user['no_hp']) ?>">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Program Studi

                            </label>

                            <input
                                type="text"
                                name="prodi"
                                class="form-control"
                                value="<?= htmlspecialchars($user['prodi']) ?>">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Angkatan

                            </label>

                            <input
                                type="text"
                                name="angkatan"
                                class="form-control"
                                value="<?= htmlspecialchars($user['angkatan']) ?>">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Password Baru

                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control">

                            <small class="text-muted">

                                Kosongkan jika tidak ingin mengubah password.

                            </small>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a
                                href="/bem-store/dashboard"
                                class="btn btn-secondary">

                                Kembali

                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary">

                                Simpan Perubahan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__.'/../layouts/footer.php'; ?>