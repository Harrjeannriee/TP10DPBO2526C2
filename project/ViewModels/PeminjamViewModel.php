<?php

class PeminjamViewModel
{
    // Constructor untuk menerima PeminjamModel, sehingga ViewModel bisa meminta data peminjam dari Model
    public function __construct(private PeminjamModel $model) {}

    // READ UNTUK MENAMPILKAN SEMUA DATA PEMINJAM KE TABEL HTML
    public function renderList(string $viewPath): string
    {
        // Ambil semua data peminjam dari PeminjamModel
        $peminjams = $this->model->getAll();
        // Siapkan variabel kosong untuk menampung baris tabel HTML
        $rowsHtml = '';

        // Ulangi setiap data peminjam yang berhasil diambil
        foreach ($peminjams as $item) {
            // Ambil ID peminjam dan ubah menjadi integer
            $id = (int) $item['id_peminjam'];
            // Ambil nama, email, dan nomor HP lalu amankan teksnya
            $nama = $this->escape((string) $item['nama']);
            $email = $this->escape((string) $item['email']);
            $noHp = $this->escape((string) $item['no_hp']);

            // Susun data peminjam menjadi baris tabel HTML
            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td>{$nama}</td>
                <td>{$email}</td>
                <td>{$noHp}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=peminjam&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=peminjam&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus peminjam ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        // Menentukan judul halaman
        $pageTitle = 'Daftar Peminjam';

        // Menampilkan pesan jika peminjam gagal dihapus
        $message = '';
        if (isset($_GET['error']) && $_GET['error'] === 'used') {
            $message = '
                <div class="alert-error">
                    <strong>Peminjam tidak dapat dihapus!</strong><br>
                            Peminjam ini masih memiliki data peminjaman.
                            Hapus data peminjaman yang terkait terlebih dahulu.
                </div>
            ';
        }

        // Kirim data ke template HTML melalui placeholder
        return $this->renderView($viewPath, $pageTitle, [
            '{{message}}' => $message,
            '{{page_title}}' => $this->escape($pageTitle),
            '{{peminjam_rows}}' => $rowsHtml ?: '<tr><td colspan="4">Data kosong</td></tr>',
        ]);
    }

    // READ UNTUK MENAMPILKAN FORM TAMBAH ATAU EDIT PEMINJAM
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Jika ID tersedia, ambil data peminjam berdasarkan ID. Jika tidak, berarti pengguna sedang membuat peminjam baru
        $peminjam = $id !== null ? $this->model->getById($id) : null;
        // Periksa apakah data peminjam ditemukan untuk diedit
        $isEdit = $peminjam !== null;

        // Menentukan judul form berdasarkan kondisi tambah atau edit
        $formTitle = $isEdit ? 'Edit Peminjam' : 'Tambah Peminjam';

        // Tentukan alamat tujuan form ketika tombol submit ditekan
        $formAction = $isEdit
            ? 'index.php?entity=peminjam&action=update&id=' . (int) $peminjam['id_peminjam']
            : 'index.php?entity=peminjam&action=save';

        // Jika sedang edit, isi form dengan data lama. Jika tambah baru, biarkan kosong.
        $nama = $isEdit ? $this->escape((string) $peminjam['nama']) : '';
        $email = $isEdit ? $this->escape((string) $peminjam['email']) : '';
        $noHp = $isEdit ? $this->escape((string) $peminjam['no_hp']) : '';

        // Kirim data ke template HTML
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama}}' => $nama,
            '{{email}}' => $email,
            '{{no_hp}}' => $noHp,
        ]);
    }

    // CREATE UNTUK MENAMBAHKAN PEMINJAM BARU
    public function addPeminjam(string $nama, string $email, string $noHp): bool
    {
        // Meminta PeminjamModel menyimpan peminjam baru ke database
        return $this->model->create($nama, $email, $noHp);
    }

    // UPDATE UNTUK MEMPERBARUI DATA PEMINJAM
    public function updatePeminjam(int $id, string $nama, string $email, string $noHp): bool
    {
        // Meminta PeminjamModel mengubah data peminjam berdasarkan ID
        return $this->model->update($id, $nama, $email, $noHp);
    }

    // DELETE UNTUK MENGHAPUS DATA PEMINJAM
    public function deletePeminjam(int $id): bool
    {
        // Meminta PeminjamModel menghapus data peminjam berdasarkan ID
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
