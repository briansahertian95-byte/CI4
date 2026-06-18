<?php namespace App\Models;
use CodeIgniter\Model;

class PenerimaModel extends Model {
    protected $table = 'penerima_bantuan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_penduduk', 'id_bantuan', 'tanggal_menerima'];
    
    public function getPenerimaLengkap()
    {
        return $this->select('penerima_bantuan.*, penduduk.nama as nama_penduduk, penduduk.nik, bantuan_sosial.nama_bantuan, bantuan_sosial.jenis_bantuan')
                    ->join('penduduk', 'penduduk.id = penerima_bantuan.id_penduduk')
                    ->join('bantuan_sosial', 'bantuan_sosial.id = penerima_bantuan.id_bantuan')
                    ->findAll();
    }
}