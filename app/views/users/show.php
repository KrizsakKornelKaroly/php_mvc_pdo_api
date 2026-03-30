<?php require_once(__DIR__ . '/../../views/shared/header.php'); ?>

    <main>
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="card bg-dark border-secondary">
                    <div class="card-header">
                        <h4 class="mb-0">Felhasználó információ</h4>
                    </div>
                    <div class="card-body">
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
                            <a href="http://localhost/php_mvc_pdo_api/public/users/edit/<?= $data['id'] ?>" class="btn btn-warning">
                                <i class="bi bi-pencil me-1"></i>Szerkesztés
                            </a>
                            <a href="http://localhost/php_mvc_pdo_api/public/users/" class="btn btn-secondary">Vissza</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php require_once(__DIR__ . '/../../views/shared/footer.php'); ?>
