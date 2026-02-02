<?php

namespace App\Models;

use CodeIgniter\Model;

class TarifModel extends Model
{
    protected $table = 'tarif';
    protected $primaryKey = 'id_tarif';
    protected $allowedFields = ['daya_listrik', 'tarif_per_kwh'];
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getTarifByDaya(int $daya): ?array
    {
        return $this->where('daya_listrik', $daya)->first();
    }

    public function getAllTarif(): array
    {
        return $this->orderBy('daya_listrik', 'ASC')->findAll();
    }
}
