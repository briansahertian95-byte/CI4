<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Data Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm mt-5">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Sistem Data Desa</h4>
                        <small>Kelompok 6 - UAS PWF</small>
                    </div>
                    <div class="card-body">
                        
                        <?php if (session()->getFlashdata('fail')) : ?>
                            <div class="alert alert-danger text-center py-2">
                                <?= session()->getFlashdata('fail'); ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('/login/process'); ?>" method="POST">
                            <?= csrf_field(); ?> <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" id="username" class="form-control" required autocomplete="off">
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Masuk Aplikasi</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>