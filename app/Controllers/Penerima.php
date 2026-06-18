<?php namespace App\Controllers;

use App\Models\PenerimaModel;
use App\Models\PendudukModel;
use App\Models\BansosModel;

class Penerima extends BaseController
{
    protected $penerimaModel;
    protected $pendudukModel;
    protected $bansosModel;

    public function __construct()
    {
        $this->penerimaModel = new PenerimaModel();
        $this->pendudukModel = new PendudukModel();
        $this->bansosModel   = new BansosModel();
    }

    // Tampilkan data relasi lengkap (Read)
    public function index()
    {
        $data['penerima'] = $this->penerimaModel->getPenerimaLengkap();
        
        // Mengambil data pendukung untuk dimasukkan ke dalam Dropdown pilihan Form
        $data['penduduk'] = $this->pendudukModel->findAll();
        $data['bansos']   = $this->bansosModel->findAll();

        return view('penerima/index', $data);
    }

    // Proses Simpan Hubungan Data (Create)
    public function save()
    {
        $this->penerimaModel->save([
            'id_penduduk'       => $this->request->getPost('id_penduduk'),
            'id_bantuan'        => $this->request->getPost('id_bantuan'),
            'tanggal_menerima'  => $this->request->getPost('tanggal_menerima'),
        ]);

        return redirect()->to('/penerima')->with('success', 'Penerima bantuan berhasil didaftarkan!');
    }

    // Proses Edit Hubungan Data (Update)
    public function update($id)
    {
        $this->penerimaModel->update($id, [
            'id_penduduk'       => $this->request->getPost('id_penduduk'),
            'id_bantuan'        => $this->request->getPost('id_bantuan'),
            'tanggal_menerima'  => $this->request->getPost('tanggal_menerima'),
        ]);

        return redirect()->to('/penerima')->with('success', 'Data penerima bantuan berhasil diperbarui!');
    }

    // Proses Hapus Hubungan Data (Delete)
    public function delete($id)
    {
        $this->penerimaModel->delete($id);
        return redirect()->to('/penerima')->with('success', 'Data penerima bantuan berhasil dihapus!');
    }
}