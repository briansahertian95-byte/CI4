<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Penduduk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/penduduk'); ?>">Desa Digital</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/dashboard'); ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="<?= base_url('/penduduk'); ?>">Penduduk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/bansos'); ?>">Bantuan Sosial</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/penerima'); ?>">Penerima Bantuan</a>
                </li>
                <li class="nav-item ms-3">
                    <a class="btn btn-danger btn-sm" href="<?= base_url('/logout'); ?>">Keluar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">Data Penduduk</h1>
            <p class="text-muted mb-0">Kelola data penduduk desa dengan mudah.</p>
        </div>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="resetForm()">Tambah Penduduk</button>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">NIK</th>
                            <th scope="col">Nama Lengkap</th>
                            <th scope="col">L/P</th>
                            <th scope="col">Tempat, Tgl Lahir</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($penduduk)) : ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data penduduk.</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($penduduk as $p) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= esc($p['nik'] ?? '') ?></td>
                                    <td><?= esc($p['nama'] ?? '') ?></td>
                                    <td><?= esc($p['jenis_kelamin'] ?? '') ?></td>
                                    <td><?= esc($p['tempat_lahir'] ?? '') ?>, <?= esc($p['tanggal_lahir'] ?? '') ?></td>
                                    <td><?= esc($p['alamat'] ?? '') ?></td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="editPenduduk(<?= htmlspecialchars(json_encode($p)); ?>)">Edit</button>
                                        <a href="<?= base_url('/penduduk/delete/' . ($p['id'] ?? '')); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalForm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalFormTitle">Form Tambah Penduduk</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formPenduduk" method="POST">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nik" class="form-label">NIK</label>
                        <input type="text" class="form-control" id="nik" name="nik" maxlength="16" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir">
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir">
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let editingId = null;

    function resetForm() {
        editingId = null;
        document.getElementById('formPenduduk').action = '<?= base_url('/penduduk/save'); ?>';
        document.getElementById('formPenduduk').reset();
        document.getElementById('modalFormTitle').textContent = 'Form Tambah Penduduk';
        document.getElementById('nik').value = '';
        document.getElementById('nama').value = '';
        document.getElementById('jenis_kelamin').value = '';
        document.getElementById('tempat_lahir').value = '';
        document.getElementById('tanggal_lahir').value = '';
        document.getElementById('alamat').value = '';
    }

    function editPenduduk(data) {
        editingId = data.id;
        document.getElementById('formPenduduk').action = '<?= base_url('/penduduk/update/'); ?>' + data.id;
        document.getElementById('nik').value = data.nik;
        document.getElementById('nama').value = data.nama;
        document.getElementById('jenis_kelamin').value = data.jenis_kelamin;
        document.getElementById('tempat_lahir').value = data.tempat_lahir;
        document.getElementById('tanggal_lahir').value = data.tanggal_lahir;
        document.getElementById('alamat').value = data.alamat;
        document.getElementById('modalFormTitle').textContent = 'Form Edit Penduduk';
    }
</script>
</body>
</html>