<?php namespace App\Models;
use CodeIgniter\Model;

class BansosModel extends Model {
    protected $table = 'bantuan_sosial';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_bantuan', 'jenis_bantuan', 'anggaran'];
}