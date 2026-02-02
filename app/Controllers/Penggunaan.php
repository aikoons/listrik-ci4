<?php

namespace App\Controllers;

use App\Models\PenggunaanModel;
use App\Models\PelangganModel;

/**
 * Penggunaan Controller
 *
 * Controller untuk mengelola data penggunaan listrik pelanggan.
 * Modul ini menangani pencatatan meteran listrik (meter awal dan akhir),
 * perhitungan konsumsi kWh, validasi data, dan role-based access control
 * untuk Admin dan Pelanggan.
 *
 * @package    App\Controllers
 * @subpackage Penggunaan
 * @category   Controller
 * @author     PLN Development Team
 * @version    1.0.0
 * @since      2026-01-28
 * @license    MIT
 */
class Penggunaan extends BaseController
{
    /**
     * Instance PenggunaanModel untuk operasi database penggunaan
     * @var PenggunaanModel
     */
    protected $penggunaanModel;

    /**
     * Instance PelangganModel untuk operasi database pelanggan
     * @var PelangganModel
     */
    protected $pelangganModel;

    /**
     * Constructor - Inisialisasi model dependencies
     *
     * @return void
     */
    public function __construct()
    {
        $this->penggunaanModel = new PenggunaanModel();
        $this->pelangganModel = new PelangganModel();
    }

    /**
     * Menampilkan halaman daftar penggunaan listrik
     *
     * Method ini menerapkan role-based access control:
     * - Admin: Melihat semua data penggunaan semua pelanggan
     * - Pelanggan: Hanya melihat data penggunaan miliknya sendiri
     *
     * Algoritma:
     * 1. Ambil session data user
     * 2. Check apakah user adalah Admin
     * 3. Jika Admin: ambil semua data penggunaan
     * 4. Jika Pelanggan: ambil data penggunaan berdasarkan id_pelanggan dari session
     * 5. Kirim data ke view dengan flag is_admin
     *
     * @return string HTML view penggunaan/index
     */
    public function index()
    {
        $session = session();
        $isAdmin = $session->get('nama_level') === 'Admin';

        if ($isAdmin) {
            $penggunaan = $this->penggunaanModel->getAllWithPelanggan();
        } else {
            $penggunaan = $this->penggunaanModel->getByPelanggan($session->get('id_pelanggan'));
        }

        $data = [
            'title' => 'Data Penggunaan Listrik - PLN Pascabayar',
            'penggunaan' => $penggunaan,
            'is_admin' => $isAdmin
        ];
        return view('penggunaan/index', $data);
    }

    /**
     * Menampilkan form input penggunaan listrik
     *
     * Method ini menyiapkan form dengan pilihan pelanggan, bulan, dan tahun.
     * Tahun range: tahun lalu sampai tahun depan.
     *
     * Algoritma:
     * 1. Ambil semua data pelanggan untuk dropdown
     * 2. Buat array bulan Indonesia (1-12)
     * 3. Generate range tahun (current year - 1) sampai (current year + 1)
     * 4. Siapkan validation service
     * 5. Kirim data ke view form
     *
     * @return string HTML view penggunaan/create
     */
    public function create()
    {
        $data = [
            'title' => 'Input Penggunaan Listrik - PLN Pascabayar',
            'pelanggan' => $this->pelangganModel->findAll(),
            'bulan' => [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember'
            ],
            'tahun' => range(date('Y') - 1, date('Y') + 1),
            'validation' => \Config\Services::validation()
        ];
        return view('penggunaan/create', $data);
    }

    /**
     * Menyimpan data penggunaan listrik baru
     *
     * Method ini melakukan validasi custom business logic sebelum menyimpan:
     * 1. Cek duplikasi data (pelanggan + bulan + tahun)
     * 2. Validasi meter_akhir harus lebih besar dari meter_awal
     *
     * Setelah data tersimpan, sistem akan otomatis membuat tagihan via
     * database trigger.
     *
     * Algoritma:
     * 1. Ambil data POST: id_pelanggan, bulan, tahun, meter_awal, meter_akhir
     * 2. Check duplikasi dengan isAlreadyExists()
     * 3. Jika duplikat: redirect back dengan error
     * 4. Validasi meter_akhir > meter_awal
     * 5. Jika tidak valid: redirect back dengan error
     * 6. Insert data penggunaan
     * 7. Trigger database akan otomatis create tagihan
     * 8. Redirect ke index dengan success message
     *
     * @return \CodeIgniter\HTTP\RedirectResponse Redirect ke index atau back to form
     * @throws \Exception Jika terjadi error database saat insert
     */
    public function store()
    {
        $idPelanggan = $this->request->getPost('id_pelanggan');
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        if ($this->penggunaanModel->isAlreadyExists($idPelanggan, $bulan, $tahun)) {
            return redirect()->back()->withInput()->with('error', 'Data penggunaan untuk bulan dan tahun tersebut sudah ada!');
        }

        $meterAwal = $this->request->getPost('meter_awal');
        $meterAkhir = $this->request->getPost('meter_akhir');

        if ($meterAkhir <= $meterAwal) {
            return redirect()->back()->withInput()->with('error', 'Meter akhir harus lebih besar dari meter awal!');
        }

        $this->penggunaanModel->insert([
            'id_pelanggan' => $idPelanggan,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'meter_awal' => $meterAwal,
            'meter_akhir' => $meterAkhir
        ]);

        return redirect()->to('/penggunaan')->with('success', 'Data penggunaan berhasil ditambahkan! Tagihan otomatis dibuat.');
    }

    /**
     * Menampilkan form edit penggunaan listrik
     *
     * @param int $id ID penggunaan yang akan diedit
     * @return string HTML view penggunaan/edit
     * @throws \CodeIgniter\Exceptions\PageNotFoundException Jika data tidak ditemukan
     */
    public function edit($id)
    {
        $penggunaan = $this->penggunaanModel->find($id);
        if (!$penggunaan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data penggunaan tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Penggunaan Listrik - PLN Pascabayar',
            'penggunaan' => $penggunaan,
            'pelanggan' => $this->pelangganModel->findAll(),
            'bulan' => [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember'
            ],
            'tahun' => range(date('Y') - 1, date('Y') + 1),
            'validation' => \Config\Services::validation()
        ];
        return view('penggunaan/edit', $data);
    }

    /**
     * Mengupdate data penggunaan listrik
     *
     * Validasi sama dengan store() dengan tambahan exclude current ID
     * saat check duplikasi.
     *
     * @param int $id ID penggunaan yang akan diupdate
     * @return \CodeIgniter\HTTP\RedirectResponse Redirect ke index atau back to form
     * @throws \CodeIgniter\Exceptions\PageNotFoundException Jika data tidak ditemukan
     */
    public function update($id)
    {
        $penggunaan = $this->penggunaanModel->find($id);
        if (!$penggunaan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data penggunaan tidak ditemukan');
        }

        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        if ($this->penggunaanModel->isAlreadyExists($penggunaan['id_pelanggan'], $bulan, $tahun, $id)) {
            return redirect()->back()->withInput()->with('error', 'Data penggunaan untuk bulan dan tahun tersebut sudah ada!');
        }

        $meterAwal = $this->request->getPost('meter_awal');
        $meterAkhir = $this->request->getPost('meter_akhir');

        if ($meterAkhir <= $meterAwal) {
            return redirect()->back()->withInput()->with('error', 'Meter akhir harus lebih besar dari meter awal!');
        }

        $this->penggunaanModel->update($id, [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'meter_awal' => $meterAwal,
            'meter_akhir' => $meterAkhir
        ]);

        return redirect()->to('/penggunaan')->with('success', 'Data penggunaan berhasil diperbarui!');
    }

    /**
     * Menghapus data penggunaan dari database
     *
     * @param int $id ID penggunaan yang akan dihapus
     * @return \CodeIgniter\HTTP\RedirectResponse Redirect ke index
     * @throws \CodeIgniter\Exceptions\PageNotFoundException Jika data tidak ditemukan
     * @throws \Exception Jika terjadi foreign key constraint violation
     */
    public function delete($id)
    {
        $penggunaan = $this->penggunaanModel->find($id);
        if (!$penggunaan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data penggunaan tidak ditemukan');
        }

        $this->penggunaanModel->delete($id);
        return redirect()->to('/penggunaan')->with('success', 'Data penggunaan berhasil dihapus!');
    }

    /**
     * AJAX - Mengambil meter akhir terakhir pelanggan
     *
     * Method ini digunakan untuk auto-fill meter_awal berdasarkan
     * meter_akhir dari bulan sebelumnya. Memudahkan input data.
     *
     * Algoritma:
     * 1. Ambil id_pelanggan dari query parameter
     * 2. Panggil getLastMeterAkhir() dari model
     * 3. Return JSON dengan field meter_awal
     *
     * @return \CodeIgniter\HTTP\ResponseInterface JSON response
     */
    public function getLastMeter()
    {
        $idPelanggan = $this->request->getGet('id_pelanggan');
        $lastMeter = $this->penggunaanModel->getLastMeterAkhir($idPelanggan);
        return $this->response->setJSON(['meter_awal' => $lastMeter]);
    }
}
