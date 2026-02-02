<?php

/**
 * LevelModel - Model untuk tabel level
 * 
 * @package    App\Models
 * @author     PLN System
 * @version    1.0.0
 */

namespace App\Models;

use CodeIgniter\Model;

class LevelModel extends Model
{
    /**
     * Nama tabel
     * @var string
     */
    protected $table = 'level';

    /**
     * Primary key
     * @var string
     */
    protected $primaryKey = 'id_level';

    /**
     * Kolom yang boleh diisi
     * @var array
     */
    protected $allowedFields = ['nama_level', 'deskripsi'];

    /**
     * Tipe return data
     * @var string
     */
    protected $returnType = 'array';

    /**
     * Aktifkan timestamps
     * @var bool
     */
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Ambil semua level
     * 
     * @return array
     */
    public function getAllLevels(): array
    {
        return $this->findAll();
    }
}
