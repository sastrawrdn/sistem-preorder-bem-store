<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow-sm">

                <div class="card-body p-4">


                    <h3 class="text-center mb-4">

                        Register BEM Store

                    </h3>


                    <?php if(isset($error)): ?>

                        <div class="alert alert-danger">

                            <?= $error ?>

                        </div>

                    <?php endif; ?>



                    <form method="POST" action="/bem-store/register">


                        <div class="mb-3">

                            <label class="form-label">
                                NIM
                            </label>

                            <input
                                type="text"
                                name="nim"
                                class="form-control"
                                required>

                        </div>



                        <div class="mb-3">

                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="nama"
                                class="form-control"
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
                                required>

                        </div>



                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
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
                                required>

                        </div>



                        <div class="mb-3">

                            <label class="form-label">
                                Program Studi
                            </label>

                            <input
                                type="text"
                                name="prodi"
                                class="form-control"
                                required>

                        </div>



                        <div class="mb-3">

                            <label class="form-label">
                                Angkatan
                            </label>

                            <input
                                type="text"
                                name="angkatan"
                                class="form-control"
                                required>

                        </div>



                        <div class="mb-3">

                            <label class="form-label">
                                Role
                            </label>


                            <select
                                name="role"
                                class="form-control"
                                required>


                                <option value="mahasiswa">
                                    Mahasiswa
                                </option>


                                <option value="admin">
                                    Admin
                                </option>


                            </select>


                        </div>




                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            Daftar

                        </button>



                    </form>



                    <div class="text-center mt-3">

                        Sudah punya akun?

                        <a href="/bem-store/login">

                            Login

                        </a>

                    </div>


                </div>

            </div>

        </div>

    </div>

</div>


<?php require_once __DIR__ . '/../layouts/footer.php'; ?>