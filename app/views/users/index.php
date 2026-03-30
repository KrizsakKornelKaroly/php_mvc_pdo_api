<?php require_once(__DIR__ . '/../../views/shared/header.php'); ?>

    <main>
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="mb-0">Felhasználók listája</h2>
            <a href="http://localhost/php_mvc_pdo_api/public/users/create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Új felhasználó
            </a>
        </div>

        <div class="card bg-dark border-secondary">
            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-dark table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Név</th>
                            <th>Email</th>
                            <th class="text-end">Műveletek</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><?= $user['name'] ?></td>
                                <td><?= $user['email'] ?></td>
                                <td class="text-end">
                                    <a href="http://localhost/php_mvc_pdo_api/public/users/show/<?= $user['id'] ?>" class="btn btn-sm btn-outline-info me-1"><i class="bi bi-eye"></i></a>
                                    <a href="http://localhost/php_mvc_pdo_api/public/users/edit/<?= $user['id'] ?>" class="btn btn-sm btn-outline-warning me-1"><i class="bi bi-pencil"></i></a>
                                    <a href="http://localhost/php_mvc_pdo_api/public/users/delete/<?= $user['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </main>

<?php require_once(__DIR__ . '/../../views/shared/footer.php'); ?>