<?php namespace App\Models;
use CodeIgniter\Model;

class PendudukModel extends Model {
    protected $table = 'penduduk';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nik', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat'];
}