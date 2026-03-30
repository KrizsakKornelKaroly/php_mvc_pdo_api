<?php require_once(__DIR__ . '/../../views/shared/header.php'); ?>

    <main>
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="card bg-dark border-danger">
                    <div class="card-header bg-danger bg-opacity-10 border-danger">
                        <h4 class="mb-0 text-danger">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>Felhasználó törlése
                        </h4>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">Biztosan törölni akarod az alábbi felhasználót?</p>
                        <table class="table table-dark table-bordered mb-4">
                            <tbody>
                                <tr>
                                    <th style="width:120px">ID</th>
                                    <td><?= $data['id'] ?></td>
                                </tr>
                                <tr>
                                    <th>Név</th>
                                    <td><?= $data['name'] ?></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><?= $data['email'] ?></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="d-flex gap-2">
                            <form action="http://localhost/php_mvc_pdo_api/public/users/destroy/<?= $data['id'] ?>" method="POST">
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash me-1"></i>Törlés megerősítése
                                </button>
                            </form>
                            <a class="btn btn-secondary" href="http://localhost/php_mvc_pdo_api/public/users">Mégse</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php require_once(__DIR__ . '/../../views/shared/footer.php'); ?>
