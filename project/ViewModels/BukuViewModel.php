<?php

class BukuViewModel
{
    // Constructor untuk menerima BukuModel dan KategoriModel, sehingga ViewModel bisa mengelola data buku sekaligus mengambil daftar kategori
    public function __construct(
        private BukuModel $model,
        private KategoriModel $kategoriModel
    ) {}

    // READ UNTUK MENAMPILKAN SEMUA DATA BUKU KE TABEL HTML
    public function renderList(string $viewPath): string
    {
        // Ambil semua data buku dari BukuModel
        $bukus = $this->model->getAll();
        // Siapkan variabel kosong untuk menampung baris tabel HTML
        $rowsHtml = '';

        // Ulangi setiap data buku yang berhasil diambil
        foreach ($bukus as $item) {
            // Ambil ID buku dan ubah menjadi integer
            $id = (int) $item['id_buku'];
            // Ambil judul, penulis, kategori, dan stok buku lalu amankan teksnya
            $judul = $this->escape((string) $item['judul']);
            $penulis = $this->escape((string) $item['penulis']);
            $kategori = $this->escape((string) $item['nama_kategori']);
            $stok = (int) $item['stok'];

            // Susun data buku menjadi baris tabel HTML
            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td>{$judul}</td>
                <td>{$penulis}</td>
                <td>{$kategori}</td>
                <td>{$stok}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=buku&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=buku&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus buku ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        // Menentukan judul halaman
        $pageTitle = 'Daftar Buku';

        // Menampilkan pesan jika buku gagal dihapus
        $message = '';

        if (isset($_GET['error']) && $_GET['error'] === 'used') {
            $message = '
                <div class="alert-error">
                    <strong>Buku tidak dapat dihapus!</strong><br>
                            Buku ini masih digunakan dalam data peminjaman.
                            Hapus data peminjaman yang terkait terlebih dahulu.
                </div>
            ';
        }

        // Kirim data ke template HTML melalui placeholder
        return $this->renderView($viewPath, $pageTitle, [
            '{{message}}' => $message,
            '{{page_title}}' => $this->escape($pageTitle),
            '{{buku_rows}}' => $rowsHtml ?: '<tr><td colspan="5">Data kosong</td></tr>',
        ]);
    }

    // READ UNTUK MENAMPILKAN FORM TAMBAH ATAU EDIT BUKU
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Jika ID tersedia, ambil data buku berdasarkan ID. Jika tidak, berarti pengguna sedang membuat buku baru
        $buku = $id !== null ? $this->model->getById($id) : null;
        // Periksa apakah data buku ditemukan untuk diedit
        $isEdit = $buku !== null;

        // Ambil semua data kategori untuk pilihan dropdown
        $kategoris = $this->kategoriModel->getAll();
        // Siapkan variabel kosong untuk menampung pilihan kategori
        $kategoriOptions = '';

        // Ulangi setiap kategori untuk dijadikan pilihan dropdown
        foreach ($kategoris as $item) {
            $idKategori = (int) $item['id_kategori'];
            $namaKategori = $this->escape((string) $item['nama_kategori']);

            // Jika kategori sesuai dengan buku yang sedang diedit, tandai sebagai selected
            $selected = $isEdit && (int) $buku['id_kategori'] === $idKategori ? 'selected' : '';

            $kategoriOptions .= "<option value=\"{$idKategori}\" {$selected}>{$namaKategori}</option>";
        }

        // Menentukan judul form berdasarkan kondisi tambah atau edit
        $formTitle = $isEdit ? 'Edit Buku' : 'Tambah Buku';

        // Tentukan alamat tujuan form ketika tombol submit ditekan
        $formAction = $isEdit
            ? 'index.php?entity=buku&action=update&id=' . (int) $buku['id_buku']
            : 'index.php?entity=buku&action=save';

        // Jika sedang edit, isi form dengan data lama. Jika tambah baru, biarkan kosong.
        $judul = $isEdit ? $this->escape((string) $buku['judul']) : '';
        $penulis = $isEdit ? $this->escape((string) $buku['penulis']) : '';
        $stok = $isEdit ? $this->escape((string) $buku['stok']) : '';

        // Kirim data ke template HTML
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{judul}}' => $judul,
            '{{penulis}}' => $penulis,
            '{{stok}}' => $stok,
            '{{kategori_options}}' => $kategoriOptions,
        ]);
    }

    // CREATE UNTUK MENAMBAHKAN BUKU BARU
    public function addBuku(int $idKategori, string $judul, string $penulis, int $stok): bool
    {
        // Meminta BukuModel menyimpan buku baru ke database
        return $this->model->create($idKategori, $judul, $penulis, $stok);
    }

    // UPDATE UNTUK MEMPERBARUI DATA BUKU
    public function updateBuku(int $id, int $idKategori, string $judul, string $penulis, int $stok): bool
    {
        // Meminta BukuModel mengubah data buku berdasarkan ID
        return $this->model->update($id, $idKategori, $judul, $penulis, $stok);
    }

    // DELETE UNTUK MENGHAPUS DATA BUKU
    public function deleteBuku(int $id): bool
    {
        // Meminta BukuModel menghapus buku berdasarkan ID
        return $this->model->delete($id);
    }

    // FUNGSI UNTUK MEMASUKKAN DATA KE DALAM TEMPLATE HTML
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        // Baca file HTML, kemudian ganti semua placeholder dengan data yang sudah disiapkan oleh ViewModel
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        // Ambil file layout.html dari folder Views
        $layoutPath = dirname($viewPath) . '/layout.html';
        // Masukkan judul halaman dan isi halaman ke layout HTML
        return str_replace(
            ['{{page_title}}', '{{content}}'],
            [$this->escape($pageTitle), $content],
            (string) file_get_contents($layoutPath)
        );
    }

    // FUNGSI UNTUK MENGAMANKAN TEKS SEBELUM DITAMPILKAN KE HTML
    private function escape(string $value): string
    {
        // Mengubah karakter khusus HTML agar tidak dianggap sebagai kode HTML
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
