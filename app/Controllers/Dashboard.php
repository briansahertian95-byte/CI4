<?php namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // 1. Hitung Total Ringkasan Data
        $data['total_penduduk'] = $db->table('penduduk')->countAllResults();
        $data['total_bansos'] = $db->table('bantuan_sosial')->countAllResults();
        $data['total_penerima'] = $db->table('penerima_bantuan')->countAllResults();

        // 2. Data untuk Pie Chart (Jenis Kelamin)
        $data['pria'] = $db->table('penduduk')->where('jenis_kelamin', 'L')->countAllResults();
        $data['wanita'] = $db->table('penduduk')->where('jenis_kelamin', 'P')->countAllResults();

        // 3. Data untuk Bar Chart (Jumlah Penerima per Program Bansos)
        $queryBansos = $db->table('penerima_bantuan')
            ->select('bantuan_sosial.nama_bantuan, COUNT(penerima_bantuan.id) as jumlah')
            ->join('bantuan_sosial', 'bantuan_sosial.id = penerima_bantuan.id_bantuan')
            ->groupBy('penerima_bantuan.id_bantuan')
            ->get()
            ->getResultArray();

        // Pisahkan nama bansos dan jumlahnya untuk Chart.js
        $nama_bansos = [];
        $jumlah_penerima = [];

        foreach ($queryBansos as $row) {
            $nama_bansos[] = $row['nama_bantuan'];
            $jumlah_penerima[] = $row['jumlah'];
        }

        $data['chart_bantuan_label'] = json_encode($nama_bansos);
        $data['chart_bantuan_data'] = json_encode($jumlah_penerima);

        return view('dashboard/index', $data);
    }
}