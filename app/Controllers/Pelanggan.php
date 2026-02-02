<?php

namespace App\Controllers;

use App\Models\PelangganModel;
use App\Models\TarifModel;

/**
 * Pelanggan Controller
 *
 * Controller untuk mengelola data pelanggan listrik pascabayar PLN.
 * Modul ini menangani seluruh operasi CRUD (Create, Read, Update, Delete)
 * untuk manajemen data pelanggan termasuk validasi, pencarian, dan integrasi
 * dengan data tarif listrik.
 *
 * @package    App\Controllers
 * @subpackage Pelanggan
 * @category   Controller
 * @author     PLN Development Team
 * @version    1.0.0
 * @since      2026-01-28
 * @license    MIT
 */
class Pelanggan extends BaseController
{
    /**
     * Instance dari PelangganModel untuk operasi database pelanggan
     *
     * @var PelangganModel
     */
    protected $pelangganModel;

    /**
     * Instance dari TarifModel untuk operasi database tarif
     *
     * @var TarifModel
     */
    protected $tarifModel;

    /**
     * Constructor - Inisialisasi model dependencies
     *
     * Menginstansiasi PelangganModel dan TarifModel yang akan digunakan
     * untuk operasi database selama lifecycle controller.
     *
     * @return void
     */
    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
        $this->tarifModel = new TarifModel();
    }

    /**
     * Menampilkan halaman daftar semua pelanggan
     *
     * Method ini mengambil seluruh data pelanggan dengan join ke tabel tarif
     * untuk menampilkan informasi lengkap pelanggan beserta tarif per kWh.
     * Data kemudian dikirim ke view untuk ditampilkan dalam format tabel.
     *
     * Algoritma:
     * 1. Panggil method getAllWithTarif() dari model
     * 2. Model akan melakukan LEFT JOIN dengan tabel tarif
     * 3. Data diurutkan berdasarkan nama pelanggan (ASC)
     * 4. Kirim data ke view pelanggan/index
     *
     * @return string HTML view pelanggan/index
     */
    public function index()
    {
        $data = [
            'title' => 'Data Pelanggan - PLN Pascabayar',
            'pelanggan' => $this->pelangganModel->getAllWithTarif()
        ];
        return view('pelanggan/index', $data);
    }

    /**
     * Menampilkan form tambah pelanggan baru
     *
     * Method ini menyiapkan data yang diperlukan untuk form input pelanggan,
     * termasuk daftar tarif, nomor pelanggan auto-generated, dan instance
     * validation service untuk error handling.
     *
     * Algoritma:
     * 1. Ambil semua data tarif dari database
     * 2. Generate nomor pelanggan otomatis (format: PLNxxx)
     * 3. Siapkan validation service
     * 4. Kirim data ke view form
     *
     * @return string HTML view pelanggan/create
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Pelanggan - PLN Pascabayar',
            'tarif' => $this->tarifModel->getAllTarif(),
            'no_pelanggan' => $this->pelangganModel->generateNoPelanggan(),
            'validation' => \Config\Services::validation()
        ];
        return view('pelanggan/create', $data);
    }

    /**
     * Menyimpan data pelanggan baru ke database
     *
     * Method ini memvalidasi input dari form, kemudian menyimpan data
     * pelanggan baru ke database. Jika validasi gagal, user akan
     * di-redirect kembali ke form dengan pesan error.
     *
     * Algoritma:
     * 1. Definisikan validation rules
     *    - no_pelanggan: required, unique
     *    - nama: required, min 3 char, max 100 char
     *    - alamat: required
     *    - daya_listrik: required, must be in predefined list
     * 2. Validasi input
     * 3. Jika gagal: redirect back dengan input dan errors
     * 4. Jika sukses: insert data ke database
     * 5. Redirect ke index dengan success message
     *
     * @return \CodeIgniter\HTTP\RedirectResponse Redirect ke halaman index atau back to form
     * @throws \Exception Jika terjadi error database saat insert
     */
    public function store()
    {
        $rules = [
            'no_pelanggan' => 'required|is_unique[pelanggan.no_pelanggan]',
            'nama' => 'required|min_length[3]|max_length[100]',
            'alamat' => 'required',
            'daya_listrik' => 'required|in_list[900,1300,2200,3500,5500]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->pelangganModel->insert([
            'no_pelanggan' => $this->request->getPost('no_pelanggan'),
            'nama' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'daya_listrik' => $this->request->getPost('daya_listrik')
        ]);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail data pelanggan
     *
     * Method ini mengambil data pelanggan berdasarkan ID dan menampilkan
     * informasi lengkap termasuk tarif yang berlaku untuk daya listrik pelanggan.
     *
     * Algoritma:
     * 1. Cari pelanggan berdasarkan ID
     * 2. Jika tidak ditemukan: throw PageNotFoundException
     * 3. Ambil data tarif sesuai daya listrik pelanggan
     * 4. Kirim data ke view detail
     *
     * @param int $id ID pelanggan yang akan ditampilkan
     * @return string HTML view pelanggan/view
     * @throws \CodeIgniter\Exceptions\PageNotFoundException Jika pelanggan tidak ditemukan
     */
    public function view($id)
    {
        $pelanggan = $this->pelangganModel->find($id);
        if (!$pelanggan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pelanggan tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Pelanggan - PLN Pascabayar',
            'pelanggan' => $pelanggan,
            'tarif' => $this->tarifModel->getTarifByDaya($pelanggan['daya_listrik'])
        ];
        return view('pelanggan/view', $data);
    }

    /**
     * Menampilkan form edit pelanggan
     *
     * Method ini menyiapkan form edit dengan data pelanggan yang sudah ada
     * dan daftar tarif untuk pilihan daya listrik.
     *
     * Algoritma:
     * 1. Cari pelanggan berdasarkan ID
     * 2. Jika tidak ditemukan: throw PageNotFoundException
     * 3. Ambil semua data tarif
     * 4. Siapkan validation service
     * 5. Kirim data ke view edit form
     *
     * @param int $id ID pelanggan yang akan diedit
     * @return string HTML view pelanggan/edit
     * @throws \CodeIgniter\Exceptions\PageNotFoundException Jika pelanggan tidak ditemukan
     */
    public function edit($id)
    {
        $pelanggan = $this->pelangganModel->find($id);
        if (!$pelanggan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pelanggan tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Pelanggan - PLN Pascabayar',
            'pelanggan' => $pelanggan,
            'tarif' => $this->tarifModel->getAllTarif(),
            'validation' => \Config\Services::validation()
        ];
        return view('pelanggan/edit', $data);
    }

    /**
     * Mengupdate data pelanggan di database
     *
     * Method ini memvalidasi input dari form edit dan mengupdate data
     * pelanggan yang sudah ada. Nomor pelanggan tidak dapat diubah.
     *
     * Algoritma:
     * 1. Cari pelanggan berdasarkan ID
     * 2. Jika tidak ditemukan: throw PageNotFoundException
     * 3. Validasi input (tanpa no_pelanggan karena tidak diubah)
     * 4. Jika validasi gagal: redirect back dengan errors
     * 5. Update data pelanggan
     * 6. Redirect ke index dengan success message
     *
     * @param int $id ID pelanggan yang akan diupdate
     * @return \CodeIgniter\HTTP\RedirectResponse Redirect ke halaman index atau back to form
     * @throws \CodeIgniter\Exceptions\PageNotFoundException Jika pelanggan tidak ditemukan
     * @throws \Exception Jika terjadi error database saat update
     */
    public function update($id)
    {
        $pelanggan = $this->pelangganModel->find($id);
        if (!$pelanggan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pelanggan tidak ditemukan');
        }

        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
            'alamat' => 'required',
            'daya_listrik' => 'required|in_list[900,1300,2200,3500,5500]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->pelangganModel->update($id, [
            'nama' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'daya_listrik' => $this->request->getPost('daya_listrik')
        ]);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    /**
     * Menghapus data pelanggan dari database
     *
     * Method ini menghapus data pelanggan secara permanen dari database.
     * Penghapusan akan gagal jika pelanggan masih memiliki data penggunaan
     * atau tagihan aktif (foreign key constraint).
     *
     * Algoritma:
     * 1. Cari pelanggan berdasarkan ID
     * 2. Jika tidak ditemukan: throw PageNotFoundException
     * 3. Hapus data pelanggan dari database
     * 4. Redirect ke index dengan success message
     *
     * @param int $id ID pelanggan yang akan dihapus
     * @return \CodeIgniter\HTTP\RedirectResponse Redirect ke halaman index
     * @throws \CodeIgniter\Exceptions\PageNotFoundException Jika pelanggan tidak ditemukan
     * @throws \Exception Jika terjadi foreign key constraint violation
     */
    public function delete($id)
    {
        $pelanggan = $this->pelangganModel->find($id);
        if (!$pelanggan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pelanggan tidak ditemukan');
        }

        $this->pelangganModel->delete($id);
        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus!');
    }

    /**
     * Mencari pelanggan berdasarkan keyword (AJAX)
     *
     * Method ini melakukan pencarian pelanggan berdasarkan keyword yang
     * dikirim via query parameter 'q'. Pencarian dilakukan di field
     * no_pelanggan, nama, dan alamat. Response dikembalikan dalam format JSON.
     *
     * Algoritma:
     * 1. Ambil keyword dari query parameter 'q'
     * 2. Panggil search() method dari model
     * 3. Model melakukan LIKE query di multiple fields
     * 4. Return hasil dalam format JSON
     *
     * @return \CodeIgniter\HTTP\ResponseInterface JSON response dengan array pelanggan
     */
    public function search()
    {
        $keyword = $this->request->getGet('q');
        $result = $this->pelangganModel->search($keyword);
        return $this->response->setJSON($result);
    }
}
