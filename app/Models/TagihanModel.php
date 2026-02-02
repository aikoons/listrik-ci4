<?php

namespace App\Models;

use CodeIgniter\Model;

class TagihanModel extends Model
{
    protected $table = 'tagihan';
    protected $primaryKey = 'id_tagihan';
    protected $allowedFields = ['id_penggunaan', 'id_pelanggan', 'total_kwh', 'tarif_per_kwh', 'jumlah_bayar', 'status', 'tanggal_jatuh_tempo', 'tanggal_bayar'];
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getAllWithDetails(): array
    {
        return $this->select('tagihan.*, pelanggan.no_pelanggan, pelanggan.nama, pelanggan.daya_listrik, penggunaan.bulan, penggunaan.tahun')
            ->join('pelanggan', 'pelanggan.id_pelanggan = tagihan.id_pelanggan')
            ->join('penggunaan', 'penggunaan.id_penggunaan = tagihan.id_penggunaan')
            ->orderBy('tagihan.created_at', 'DESC')
            ->findAll();
    }

    public function getByPelanggan(int $idPelanggan): array
    {
        return $this->select('tagihan.*, penggunaan.bulan, penggunaan.tahun')
            ->join('penggunaan', 'penggunaan.id_penggunaan = tagihan.id_penggunaan')
            ->where('tagihan.id_pelanggan', $idPelanggan)
            ->orderBy('penggunaan.tahun', 'DESC')
            ->orderBy('penggunaan.bulan', 'DESC')
            ->findAll();
    }

    public function getDetailById(int $id): ?array
    {
        return $this->select('tagihan.*, pelanggan.no_pelanggan, pelanggan.nama, pelanggan.alamat, pelanggan.daya_listrik, pelanggan.no_telepon, penggunaan.bulan, penggunaan.tahun, penggunaan.meter_awal, penggunaan.meter_akhir')
            ->join('pelanggan', 'pelanggan.id_pelanggan = tagihan.id_pelanggan')
            ->join('penggunaan', 'penggunaan.id_penggunaan = tagihan.id_penggunaan')
            ->where('tagihan.id_tagihan', $id)
            ->first();
    }

    public function bayar(int $id): bool
    {
        return $this->update($id, [
            'status' => 'LUNAS',
            'tanggal_bayar' => date('Y-m-d H:i:s')
        ]);
    }

    public function getUnpaid(): array
    {
        return $this->select('tagihan.*, pelanggan.no_pelanggan, pelanggan.nama, penggunaan.bulan, penggunaan.tahun')
            ->join('pelanggan', 'pelanggan.id_pelanggan = tagihan.id_pelanggan')
            ->join('penggunaan', 'penggunaan.id_penggunaan = tagihan.id_penggunaan')
            ->where('tagihan.status', 'BELUM_BAYAR')
            ->orderBy('tagihan.tanggal_jatuh_tempo', 'ASC')
            ->findAll();
    }

    public function getStatistics(): array
    {
        $totalTagihan = $this->countAll();
        $totalLunas = $this->where('status', 'LUNAS')->countAllResults();
        $totalBelumBayar = $this->where('status', 'BELUM_BAYAR')->countAllResults();

        $pendapatan = $this->where('status', 'LUNAS')->selectSum('jumlah_bayar')->first();
        $piutang = $this->where('status', 'BELUM_BAYAR')->selectSum('jumlah_bayar')->first();

        return [
            'total_tagihan' => $totalTagihan,
            'total_lunas' => $totalLunas,
            'total_belum_bayar' => $totalBelumBayar,
            'total_pendapatan' => $pendapatan['jumlah_bayar'] ?? 0,
            'total_piutang' => $piutang['jumlah_bayar'] ?? 0
        ];
    }

    public function getOverdue(): array
    {
        return $this->select('tagihan.*, pelanggan.no_pelanggan, pelanggan.nama')
            ->join('pelanggan', 'pelanggan.id_pelanggan = tagihan.id_pelanggan')
            ->where('tagihan.status', 'BELUM_BAYAR')
            ->where('tagihan.tanggal_jatuh_tempo <', date('Y-m-d'))
            ->orderBy('tagihan.tanggal_jatuh_tempo', 'ASC')
            ->findAll();
    }
}
