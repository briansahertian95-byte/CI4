<?php namespace App\Controllers;

use App\Models\PendudukModel;

class Penduduk extends BaseController
{
    protected $pendudukModel;
    public function __construct() {
        $this->pendudukModel = new PendudukModel();
    }

    // Read Data
    public function index() {
        $data['penduduk'] = $this->pendudukModel->findAll();
        return view('penduduk/index', $data);
    }

    // Create Data Process
    public function save() {
        $this->pendudukModel->save([
            'nik' => $this->request->getPost('nik'),
            'nama' => $this->request->getPost('nama'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'tempat_lahir' => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'alamat' => $this->request->getPost('alamat'),
        ]);
        return redirect()->to('/penduduk')->with('success', 'Data penduduk berhasil ditambahkan.');
    }

    // Update Data Process
    public function update($id) {
        $this->pendudukModel->update($id, [
            'nik' => $this->request->getPost('nik'),
            'nama' => $this->request->getPost('nama'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'tempat_lahir' => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'alamat' => $this->request->getPost('alamat'),
        ]);
        return redirect()->to('/penduduk')->with('success', 'Data penduduk berhasil diperbarui.');
    }

    // Delete Data
    public function delete($id) {
        $this->pendudukModel->delete($id);
        return redirect()->to('/penduduk')->with('success', 'Data penduduk berhasil dihapus.');
    }
}