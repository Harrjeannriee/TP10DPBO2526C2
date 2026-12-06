<?php

class KategoriViewModel
{
    // Constructor untuk menerima KategoriModel, sehingga ViewModel bisa meminta data kategori dari Model
    public function __construct(private KategoriModel $model) {}

    // READ UNTUK MENAMPILKAN SEMUA DATA KATEGORI KE TABEL HTML
    public function renderList(string $viewPath): string
    {
        // Ambil semua data kategori dari KategoriModel
        $kategoris = $this->model->getAll();
        // Siapkan variabel kosong untuk menampung baris tabel HTML
        $rowsHtml = '';
        // Ulangi setiap data kategori yang berhasil diambil
        foreach ($kategoris as $item) {
            // Ambil ID kategori dan ubah menjadi integer
            $id = (int) $item['id_kategori'];
            // Ambil nama kategori dan amankan teksnya sebelum ditampilkan
            $nama = $this->escape((string) $item['nama_kategori']);
            // Susun data kategori menjadi baris tabel HTML
            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td>{$nama}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=kategori&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=kategori&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus kategori ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        // Menentukan judul halaman
        $pageTitle = 'Daftar Kategori';

        // Menampilkan pesan jika kategori gagal dihapus
        $message = '';
        if (isset($_GET['error']) && $_GET['error'] === 'used') {
            $message = '
                <div class="alert-error">
                    <strong>Kategori tidak dapat dihapus!</strong><br>
                            Kategori ini masih digunakan oleh data buku.
                            Hapus atau ubah data buku yang terkait terlebih dahulu.
                </div>
            ';
        }
        // Kirim data ke template HTML melalui placeholder
        return $this->renderView($viewPath, $pageTitle, [
            '{{message}}' => $message,
            '{{page_title}}' => $this->escape($pageTitle),
            '{{kategori_rows}}' => $rowsHtml ?: '<tr><td colspan="2">Data kosong</td></tr>',
        ]);
    }

    // READ UNTUK MENAMPILKAN FORM TAMBAH ATAU EDIT KATEGORI
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Jika ID tersedia, ambil data kategori berdasarkan ID. Jika tidak, berarti pengguna sedang membuat kategori baru
        $kategori = $id !== null ? $this->model->getById($id) : null;
        // Periksa apakah data kategori ditemukan untuk diedit
        $isEdit = $kategori !== null;
        // Menentukan judul form berdasarkan kondisi tambah atau edit
        $formTitle = $isEdit ? 'Edit Kategori' : 'Tambah Kategori';
        // Tentukan alamat tujuan form ketika tombol submit ditekan
        $formAction = $isEdit
            ? 'index.php?entity=kategori&action=update&id=' . (int) $kategori['id_kategori']
            : 'index.php?entity=kategori&action=save';
        // Jika sedang edit, isi nama kategori dengan data lama.Jika tambah baru, biarkan kosong.
        $namaKategori = $isEdit
            ? $this->escape((string) $kategori['nama_kategori'])
            : '';
        // Kirim data ke template HTML
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_kategori}}' => $namaKategori,
        ]);
    }

    // CREATE UNTUK MENAMBAHKAN KATEGORI BARU
    public function addKategori(string $namaKategori): bool
    {
        // Meminta KategoriModel menyimpan kategori baru ke database
        return $this->model->create($namaKategori);
    }

    // UPDATE UNTUK MEMPERBARUI DATA KATEGORI
    public function updateKategori(int $id, string $namaKategori): bool
    {
        // Meminta KategoriModel mengubah data kategori berdasarkan ID
        return $this->model->update($id, $namaKategori);
    }

    // DELETE UNTUK MENGHAPUS DATA KATEGORI
    public function deleteKategori(int $id): bool
    {
        // Meminta KategoriModel menghapus kategori berdasarkan ID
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
