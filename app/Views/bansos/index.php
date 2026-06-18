<?php /** @var array $bansos */ ?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Bansos</title>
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
                    <a class="nav-link" href="<?= base_url('/penduduk'); ?>">Penduduk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="<?= base_url('/bansos'); ?>">Bantuan Sosial</a>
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
            <h1 class="h3 mb-1">Data Bantuan Sosial</h1>
            <p class="text-muted mb-0">Kelola data bansos yang tersedia di desa.</p>
        </div>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="resetForm()">Tambah Data Bansos</button>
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
                            <th scope="col">Nama Bantuan</th>
                            <th scope="col">Jenis Bantuan</th>
                            <th scope="col">Anggaran</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($bansos) && is_array($bansos)): ?>
                            <?php $no = 1; foreach ($bansos as $item): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= esc($item['nama_bantuan'] ?? '') ?></td>
                                    <td><?= esc($item['jenis_bantuan'] ?? '-') ?></td>
                                    <td>Rp <?= number_format($item['anggaran'] ?? 0, 0, ',', '.'); ?></td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="editBansos(<?= htmlspecialchars(json_encode($item)); ?>)">Edit</button>
                                        <a href="<?= base_url('/bansos/delete/' . ($item['id'] ?? '')); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data bansos ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data bansos.</td>
                            </tr>
                        <?php endif ?>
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
                <h5 class="modal-title" id="modalFormTitle">Tambah Data Bansos</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formBansos" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_bantuan" class="form-label">Nama Bantuan</label>
                        <input type="text" class="form-control" id="nama_bantuan" name="nama_bantuan" required>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_bantuan" class="form-label">Jenis Bantuan</label>
                        <input type="text" class="form-control" id="jenis_bantuan" name="jenis_bantuan" required>
                    </div>
                    <div class="mb-3">
                        <label for="anggaran" class="form-label">Anggaran</label>
                        <input type="number" class="form-control" id="anggaran" name="anggaran" min="0" step="1000" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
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
        document.getElementById('formBansos').action = '<?= base_url('/bansos/save'); ?>';
        document.getElementById('formBansos').reset();
        document.getElementById('modalFormTitle').textContent = 'Tambah Data Bansos';
        document.getElementById('nama_bantuan').value = '';
        document.getElementById('jenis_bantuan').value = '';
        document.getElementById('anggaran').value = '';
    }

    function editBansos(data) {
        editingId = data.id;
        document.getElementById('formBansos').action = '<?= base_url('/bansos/update/'); ?>' + data.id;
        document.getElementById('nama_bantuan').value = data.nama_bantuan;
        document.getElementById('jenis_bantuan').value = data.jenis_bantuan;
        document.getElementById('anggaran').value = data.anggaran;
        document.getElementById('modalFormTitle').textContent = 'Edit Data Bansos';
    }
</script>
</body>
</html>