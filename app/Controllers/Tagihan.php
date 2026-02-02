<?php

/**
 * Tagihan Controller - View dan Manage Tagihan
 * 
 * @package    App\Controllers
 * @author     PLN System
 * @version    1.0.0
 */

namespace App\Controllers;

use App\Models\TagihanModel;
use App\Models\PelangganModel;

class Tagihan extends BaseController
{
    /**
     * Model instances
     */
    protected $tagihanModel;
    protected $pelangganModel;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->tagihanModel = new TagihanModel();
        $this->pelangganModel = new PelangganModel();
    }

    /**
     * Halaman list tagihan
     * 
     * @return string
     */
    public function index()
    {
        $session = session();
        $isAdmin = $session->get('nama_level') === 'Admin';

        if ($isAdmin) {
            $tagihan = $this->tagihanModel->getAllWithDetails();
        } else {
            $tagihan = $this->tagihanModel->getByPelanggan($session->get('id_pelanggan'));
        }

        $data = [
            'title' => 'Data Tagihan - PLN Pascabayar',
            'tagihan' => $tagihan,
            'is_admin' => $isAdmin
        ];

        return view('tagihan/index', $data);
    }

    /**
     * Halaman detail tagihan
     * 
     * @param int $id ID Tagihan
     * @return string
     */
    public function detail($id)
    {
        $tagihan = $this->tagihanModel->getDetailById($id);

        if (!$tagihan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tagihan tidak ditemukan');
        }

        // Check access untuk pelanggan
        $session = session();
        if ($session->get('nama_level') !== 'Admin') {
            if ($tagihan['id_pelanggan'] != $session->get('id_pelanggan')) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Akses ditolak');
            }
        }

        $data = [
            'title' => 'Detail Tagihan - PLN Pascabayar',
            'tagihan' => $tagihan
        ];

        return view('tagihan/detail', $data);
    }

    /**
     * Proses pembayaran tagihan
     * 
     * @param int $id ID Tagihan
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function bayar($id)
    {
        $tagihan = $this->tagihanModel->find($id);

        if (!$tagihan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tagihan tidak ditemukan');
        }

        // Validasi akses untuk pelanggan
        $session = session();
        if ($session->get('nama_level') !== 'Admin') {
            if ($tagihan['id_pelanggan'] != $session->get('id_pelanggan')) {
                return redirect()->to('/tagihan')->with('error', 'Anda tidak memiliki akses untuk membayar tagihan ini!');
            }
        }

        if ($tagihan['status'] === 'LUNAS') {
            return redirect()->back()->with('warning', 'Tagihan sudah lunas!');
        }

        $this->tagihanModel->bayar($id);

        return redirect()->to('/tagihan')->with('success', 'Pembayaran berhasil dicatat!');
    }

    /**
     * Halaman tagihan belum bayar
     * 
     * @return string
     */
    public function unpaid()
    {
        $data = [
            'title' => 'Tagihan Belum Bayar - PLN Pascabayar',
            'tagihan' => $this->tagihanModel->getUnpaid()
        ];

        return view('tagihan/unpaid', $data);
    }

    /**
     * Halaman tagihan jatuh tempo
     * 
     * @return string
     */
    public function overdue()
    {
        $data = [
            'title' => 'Tagihan Jatuh Tempo - PLN Pascabayar',
            'tagihan' => $this->tagihanModel->getOverdue()
        ];

        return view('tagihan/overdue', $data);
    }

    /**
     * Print tagihan (PDF ready)
     * 
     * @param int $id ID Tagihan
     * @return string
     */
    public function print($id)
    {
        $tagihan = $this->tagihanModel->getDetailById($id);

        if (!$tagihan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tagihan tidak ditemukan');
        }

        $data = [
            'title' => 'Cetak Tagihan - PLN Pascabayar',
            'tagihan' => $tagihan
        ];

        return view('tagihan/print', $data);
    }
}
