<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Penerima Bantuan</title>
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
                <li class="nav-item">                    <a class="nav-link" href="<?= base_url('/dashboard'); ?>">Dashboard</a>
                </li>
                <li class="nav-item">                    <a class="nav-link" href="<?= base_url('/penduduk'); ?>">Penduduk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/bansos'); ?>">Bantuan Sosial</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="<?= base_url('/penerima'); ?>">Penerima Bantuan</a>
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
            <h1 class="h3 mb-1">Alokasi Penerima Bantuan</h1>
            <p class="text-muted mb-0">Kelola data penerima bantuan sosial dengan tampilan yang konsisten.</p>
        </div>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="resetForm()">Tambah Penerima</button>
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
                            <th scope="col">Program Bansos</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Tanggal Terima</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($penerima)) : ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data penerima bantuan.</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($penerima as $p) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><code><?= esc($p['nik'] ?? '') ?></code></td>
                                    <td><?= esc($p['nama_penduduk'] ?? '') ?></td>
                                    <td><?= esc($p['nama_bantuan'] ?? '') ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($p['jenis_bantuan'] ?? '-') ?></span></td>
                                    <td><?= esc(date('d-m-Y', strtotime($p['tanggal_menerima'] ?? now()))); ?></td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="editPenerima(<?= htmlspecialchars(json_encode($p)); ?>)">Edit</button>
                                        <a href="<?= base_url('/penerima/delete/' . ($p['id'] ?? '')); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus penerima bantuan ini?')">Hapus</a>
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

<div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="modalFormLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalFormLabel">Tambah Penerima Bantuan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formPenerima" method="POST">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="id_penduduk" class="form-label">Pilih Penduduk</label>
                        <select id="id_penduduk" name="id_penduduk" class="form-select" required>
                            <option value="">-- Pilih Warga --</option>
                            <?php foreach ($penduduk as $pd) : ?>
                                <option value="<?= esc($pd['id'] ?? '') ?>"><?= esc($pd['nik'] ?? '') ?> - <?= esc($pd['nama'] ?? '') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="id_bantuan" class="form-label">Pilih Program Bansos</label>
                        <select id="id_bantuan" name="id_bantuan" class="form-select" required>
                            <option value="">-- Pilih Program --</option>
                            <?php foreach ($bansos as $bs) : ?>
                                <option value="<?= esc($bs['id'] ?? '') ?>"><?= esc($bs['nama_bantuan'] ?? '') ?> (<?= esc($bs['jenis_bantuan'] ?? '') ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_menerima" class="form-label">Tanggal Menerima</label>
                        <input type="date" id="tanggal_menerima" name="tanggal_menerima" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Simpan</button>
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
        document.getElementById('formPenerima').action = '<?= base_url('/penerima/save'); ?>';
        document.getElementById('formPenerima').reset();
        document.getElementById('modalFormLabel').textContent = 'Tambah Penerima Bantuan';
        document.getElementById('id_penduduk').value = '';
        document.getElementById('id_bantuan').value = '';
        document.getElementById('tanggal_menerima').value = '<?= date('Y-m-d'); ?>';
    }

    function editPenerima(data) {
        editingId = data.id;
        document.getElementById('formPenerima').action = '<?= base_url('/penerima/update/'); ?>' + data.id;
        document.getElementById('id_penduduk').value = data.id_penduduk;
        document.getElementById('id_bantuan').value = data.id_bantuan;
        document.getElementById('tanggal_menerima').value = data.tanggal_menerima;
        document.getElementById('modalFormLabel').textContent = 'Edit Penerima Bantuan';
    }
</script>
</body>
</html>