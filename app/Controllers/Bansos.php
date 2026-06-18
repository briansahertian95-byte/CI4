<?php namespace App\Controllers;

use App\Models\BansosModel;

class Bansos extends BaseController
{
    protected $bansosModel;

    public function __construct()
    {
        // Inisialisasi model bansos agar bisa digunakan di semua method
        $this->bansosModel = new BansosModel();
    }

    // 1. Tampilkan Halaman Utama Bansos (Read)
    public function index()
    {
        $data['bansos'] = $this->bansosModel->findAll();
        return view('bansos/index', $data);
    }

    // 2. Proses Tambah Data (Create)
    public function save()
    {
        $this->bansosModel->save([
            'nama_bantuan'  => $this->request->getPost('nama_bantuan'),
            'jenis_bantuan' => $this->request->getPost('jenis_bantuan'),
            'anggaran'      => $this->request->getPost('anggaran')
        ]);

        return redirect()->to('/bansos')->with('success', 'Data bansos baru berhasil ditambahkan!');
    }

    // 3. Proses Edit Data (Update)
    public function update($id)
    {
        $this->bansosModel->update($id, [
            'nama_bantuan'  => $this->request->getPost('nama_bantuan'),
            'jenis_bantuan' => $this->request->getPost('jenis_bantuan'),
            'anggaran'      => $this->request->getPost('anggaran')
        ]);

        return redirect()->to('/bansos')->with('success', 'Data bansos berhasil diperbarui!');
    }

    // 4. Proses Hapus Data (Delete)
    public function delete($id)
    {
        $this->bansosModel->delete($id);
        return redirect()->to('/bansos')->with('success', 'Data bansos berhasil dihapus!');
    }
}