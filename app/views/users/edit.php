<?php require_once(__DIR__ . '/../../views/shared/header.php'); ?>

    <main>
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="card bg-dark border-secondary">
                    <div class="card-header">
                        <h4 class="mb-0">Felhasználó módosítása</h4>
                    </div>
                    <div class="card-body">
                        <form action="http://localhost/php_mvc_pdo_api/public/users/update/<?= $data['id'] ?>" method="POST">

                            <div class="mb-4">
                                <label for="name" class="form-label">Név</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?= $data['name'] ?>" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= $data['email'] ?>" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label">Jelszó</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <div class="mb-5">
                                <label for="passwordAgain" class="form-label">Jelszó újra</label>
                                <input type="password" class="form-control" id="passwordAgain" name="passwordAgain" required>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Módosítás</button>
                                <a href="http://localhost/php_mvc_pdo_api/public/users/" class="btn btn-secondary">Vissza</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php require_once(__DIR__ . '/../../views/shared/footer.php'); ?>
