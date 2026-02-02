<?php

/**
 * Dashboard Controller - Halaman utama dashboard
 * 
 * @package    App\Controllers
 * @author     PLN System
 * @version    1.0.0
 */

namespace App\Controllers;

use App\Models\PelangganModel;
use App\Models\PenggunaanModel;
use App\Models\TagihanModel;

class Dashboard extends BaseController
{
    /**
     * Model instances
     */
    protected $pelangganModel;
    protected $penggunaanModel;
    protected $tagihanModel;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
        $this->penggunaanModel = new PenggunaanModel();
        $this->tagihanModel = new TagihanModel();
    }

    /**
     * Halaman dashboard utama
     * 
     * @return string
     */
    public function index()
    {
        $session = session();
        $isAdmin = $session->get('nama_level') === 'Admin';

        if ($isAdmin) {
            // Data untuk admin - lihat semua
            $data = [
                'title' => 'Dashboard - PLN Pascabayar',
                'total_pelanggan' => $this->pelangganModel->countAll(),
                'total_penggunaan' => $this->penggunaanModel->countAll(),
                'statistics' => $this->tagihanModel->getStatistics(),
                'tagihan_belum_bayar' => $this->tagihanModel->getUnpaid(),
                'tagihan_overdue' => $this->tagihanModel->getOverdue(),
                'pelanggan_by_daya' => $this->pelangganModel->countByDaya(),
                'is_admin' => true
            ];
        } else {
            // Data untuk pelanggan - lihat milik sendiri saja
            $idPelanggan = $session->get('id_pelanggan');
            $tagihanPelanggan = $this->tagihanModel->getByPelanggan($idPelanggan);

            $totalBelumBayar = 0;
            $totalTagihan = 0;
            foreach ($tagihanPelanggan as $tagihan) {
                if ($tagihan['status'] === 'BELUM_BAYAR') {
                    $totalBelumBayar += $tagihan['jumlah_bayar'];
                }
                $totalTagihan++;
            }

            $data = [
                'title' => 'Dashboard - PLN Pascabayar',
                'pelanggan' => $this->pelangganModel->find($idPelanggan),
                'tagihan' => $tagihanPelanggan,
                'total_tagihan' => $totalTagihan,
                'total_belum_bayar' => $totalBelumBayar,
                'penggunaan' => $this->penggunaanModel->getByPelanggan($idPelanggan),
                'is_admin' => false
            ];
        }

        return view('dashboard/index', $data);
    }
}
