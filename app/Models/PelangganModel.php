<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * PelangganModel - Model untuk tabel pelanggan
 *
 * Model ini menangani seluruh operasi database yang berkaitan dengan
 * data pelanggan listrik pascabayar. Termasuk operasi CRUD standar
 * dan custom queries seperti join dengan tarif, generate nomor pelanggan,
 * pencarian, dan statistik pengelompokan berdasarkan daya listrik.
 *
 * @package    App\Models
 * @subpackage Pelanggan
 * @category   Model
 * @author     PLN Development Team
 * @version    1.0.0
 * @since      2026-01-28
 * @license    MIT
 */
class PelangganModel extends Model
{
    /**
     * Nama tabel database
     * @var string
     */
    protected $table = 'pelanggan';

    /**
     * Primary key tabel
     * @var string
     */
    protected $primaryKey = 'id_pelanggan';

    /**
     * Field yang diizinkan untuk mass assignment
     * @var array
     */
    protected $allowedFields = ['no_pelanggan', 'nama', 'alamat', 'no_telepon', 'daya_listrik'];

    /**
     * Tipe return data (array atau object)
     * @var string
     */
    protected $returnType = 'array';

    /**
     * Menggunakan timestamps otomatis (created_at, updated_at)
     * @var bool
     */
    protected $useTimestamps = true;

    /**
     * Nama field untuk timestamp created
     * @var string
     */
    protected $createdField = 'created_at';

    /**
     * Nama field untuk timestamp updated
     * @var string
     */
    protected $updatedField = 'updated_at';

    /**
     * Mengambil semua data pelanggan dengan informasi tarif
     *
     * Method ini melakukan LEFT JOIN antara tabel pelanggan dan tarif
     * berdasarkan daya_listrik untuk mendapatkan informasi tarif per kWh
     * yang berlaku untuk setiap pelanggan. Data diurutkan berdasarkan nama.
     *
     * Algoritma:
     * 1. SELECT semua field dari tabel pelanggan
     * 2. LEFT JOIN dengan tabel tarif berdasarkan daya_listrik
     * 3. Tambahkan field tarif_per_kwh dari tabel tarif
     * 4. ORDER BY nama pelanggan secara ascending
     * 5. Return semua hasil sebagai array
     *
     * Query yang dihasilkan:
     * SELECT pelanggan.*, tarif.tarif_per_kwh
     * FROM pelanggan
     * LEFT JOIN tarif ON tarif.daya_listrik = pelanggan.daya_listrik
     * ORDER BY pelanggan.nama ASC
     *
     * @return array Array of arrays berisi data pelanggan dengan tarif
     */
    public function getAllWithTarif(): array
    {
        return $this->select('pelanggan.*, tarif.tarif_per_kwh')
            ->join('tarif', 'tarif.daya_listrik = pelanggan.daya_listrik', 'left')
            ->orderBy('pelanggan.nama', 'ASC')
            ->findAll();
    }

    /**
     * Generate nomor pelanggan otomatis
     *
     * Method ini menghasilkan nomor pelanggan baru secara otomatis dengan
     * format PLNxxx (contoh: PLN001, PLN002, dst). Nomor di-increment
     * berdasarkan pelanggan terakhir yang terdaftar di database.
     *
     * Algoritma:
     * 1. Ambil pelanggan terakhir berdasarkan ID (DESC)
     * 2. Jika ada pelanggan:
     *    - Extract 3 digit terakhir dari no_pelanggan
     *    - Convert ke integer
     *    - Increment nomor
     * 3. Jika tidak ada pelanggan (database kosong):
     *    - Set nomor = 1
     * 4. Format nomor dengan 'PLN' prefix dan zero-padding 3 digit
     * 5. Return nomor pelanggan baru
     *
     * Contoh output:
     * - Database kosong → "PLN001"
     * - Last: PLN005 → "PLN006"
     * - Last: PLN099 → "PLN100"
     *
     * @return string Nomor pelanggan baru dengan format PLNxxx
     */
    public function generateNoPelanggan(): string
    {
        $lastPelanggan = $this->orderBy('id_pelanggan', 'DESC')->first();
        if ($lastPelanggan) {
            $lastNumber = (int) substr($lastPelanggan['no_pelanggan'], 3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        return 'PLN' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Mencari pelanggan berdasarkan keyword
     *
     * Method ini melakukan pencarian pelanggan dengan LIKE query di
     * multiple fields: no_pelanggan, nama, dan alamat. Hasil diurutkan
     * berdasarkan nama pelanggan.
     *
     * Algoritma:
     * 1. Lakukan LIKE query di field 'no_pelanggan'
     * 2. OR LIKE query di field 'nama'
     * 3. OR LIKE query di field 'alamat'
     * 4. ORDER BY nama ASC
     * 5. Return semua hasil yang match
     *
     * Query yang dihasilkan:
     * SELECT * FROM pelanggan
     * WHERE no_pelanggan LIKE '%keyword%'
     *    OR nama LIKE '%keyword%'
     *    OR alamat LIKE '%keyword%'
     * ORDER BY nama ASC
     *
     * @param string $keyword Kata kunci pencarian
     * @return array Array of arrays berisi pelanggan yang match dengan keyword
     */
    public function search(string $keyword): array
    {
        return $this->like('no_pelanggan', $keyword)
            ->orLike('nama', $keyword)
            ->orLike('alamat', $keyword)
            ->orderBy('nama', 'ASC')
            ->findAll();
    }

    /**
     * Menghitung jumlah pelanggan berdasarkan daya listrik
     *
     * Method ini menghasilkan statistik pengelompokan pelanggan berdasarkan
     * daya listrik yang digunakan. Berguna untuk dashboard dan reporting.
     *
     * Algoritma:
     * 1. SELECT daya_listrik dan COUNT(*) as total
     * 2. GROUP BY daya_listrik
     * 3. Return hasil pengelompokan
     *
     * Query yang dihasilkan:
     * SELECT daya_listrik, COUNT(*) as total
     * FROM pelanggan
     * GROUP BY daya_listrik
     *
     * Contoh output:
     * [
     *   ['daya_listrik' => 900, 'total' => 15],
     *   ['daya_listrik' => 1300, 'total' => 23],
     *   ['daya_listrik' => 2200, 'total' => 12],
     * ]
     *
     * @return array Array of arrays berisi daya_listrik dan total pelanggan
     */
    public function countByDaya(): array
    {
        return $this->select('daya_listrik, COUNT(*) as total')
            ->groupBy('daya_listrik')
            ->findAll();
    }
}
