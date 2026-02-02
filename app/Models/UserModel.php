<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'id_user';
    protected $allowedFields = ['username', 'password', 'nama_lengkap', 'email', 'id_level', 'id_pelanggan'];
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Cek login credentials
     */
    public function checkLogin(string $username, string $password): ?array
    {
        $user = $this->select('user.*, level.nama_level')
            ->join('level', 'level.id_level = user.id_level')
            ->where('username', $username)
            ->first();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return null;
    }

    public function getUserWithLevel(int $id): ?array
    {
        return $this->select('user.*, level.nama_level')
            ->join('level', 'level.id_level = user.id_level')
            ->where('user.id_user', $id)
            ->first();
    }

    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }
}
