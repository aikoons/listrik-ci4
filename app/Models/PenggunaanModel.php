<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaanModel extends Model
{
    protected $table = 'penggunaan';
    protected $primaryKey = 'id_penggunaan';
    protected $allowedFields = ['id_pelanggan', 'bulan', 'tahun', 'meter_awal', 'meter_akhir'];
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getAllWithPelanggan(): array
    {
        return $this->select('penggunaan.*, pelanggan.no_pelanggan, pelanggan.nama, pelanggan.daya_listrik')
            ->join('pelanggan', 'pelanggan.id_pelanggan = penggunaan.id_pelanggan')
            ->orderBy('penggunaan.tahun', 'DESC')
            ->orderBy('penggunaan.bulan', 'DESC')
            ->findAll();
    }

    public function getByPelanggan(int $idPelanggan): array
    {
        return $this->where('id_pelanggan', $idPelanggan)
            ->orderBy('tahun', 'DESC')
            ->orderBy('bulan', 'DESC')
            ->findAll();
    }

    public function isAlreadyExists(int $idPelanggan, int $bulan, int $tahun, ?int $excludeId = null): bool
    {
        $builder = $this->where('id_pelanggan', $idPelanggan)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun);

        if ($excludeId) {
            $builder->where('id_penggunaan !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    public function getLastMeterAkhir(int $idPelanggan): int
    {
        $result = $this->where('id_pelanggan', $idPelanggan)
            ->orderBy('tahun', 'DESC')
            ->orderBy('bulan', 'DESC')
            ->first();

        return $result ? (int) $result['meter_akhir'] : 0;
    }
}
