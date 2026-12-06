
<?php

class PeminjamanViewModel
{
    // Constructor untuk menerima PeminjamanModel, BukuModel, dan PeminjamModel
    // agar ViewModel bisa mengelola transaksi sekaligus mengambil pilihan buku dan peminjam
    public function __construct(
        private PeminjamanModel $model,
        private BukuModel $bukuModel,
        private PeminjamModel $peminjamModel
    ) {}

    // READ UNTUK MENAMPILKAN SEMUA DATA PEMINJAMAN KE TABEL HTML
    public function renderList(string $viewPath): string
    {
        // Ambil semua data peminjaman dari PeminjamanModel
        $peminjamans = $this->model->getAll();
        // Siapkan variabel kosong untuk menampung baris tabel HTML
        $rowsHtml = '';

        // Ulangi setiap data peminjaman yang berhasil diambil
        foreach ($peminjamans as $item) {
            // Ambil ID peminjaman dan ubah menjadi integer
            $id = (int) $item['id_peminjaman'];
            // Ambil judul buku, nama peminjam, tanggal, dan status lalu amankan teksnya
            $judul = $this->escape((string) $item['judul']);
            $nama = $this->escape((string) $item['nama']);
            $tanggalPinjam = $this->escape((string) $item['tanggal_pinjam']);
            $tanggalKembali = $this->escape((string) $item['tanggal_kembali']);
            $status = $this->escape((string) $item['status']);

            // Susun data peminjaman menjadi baris tabel HTML
            $rowsHtml .= "<tr>
                <td>{$id}</td>
                <td>{$judul}</td>
                <td>{$nama}</td>
                <td>{$tanggalPinjam}</td>
                <td>{$tanggalKembali}</td>
                <td>{$status}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=peminjaman&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=peminjaman&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus peminjaman ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        // Menentukan judul halaman
        $pageTitle = 'Daftar Peminjaman';

        // Kirim data ke template HTML melalui placeholder
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{peminjaman_rows}}' => $rowsHtml ?: '<tr><td colspan="6">Data kosong</td></tr>',
        ]);
    }

    // READ UNTUK MENAMPILKAN FORM TAMBAH ATAU EDIT PEMINJAMAN
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Jika ID tersedia, ambil data peminjaman berdasarkan ID. Jika tidak, berarti pengguna membuat peminjaman baru
        $peminjaman = $id !== null ? $this->model->getById($id) : null;
        // Periksa apakah data peminjaman ditemukan untuk diedit
        $isEdit = $peminjaman !== null;

        // Ambil semua data buku dan peminjam untuk pilihan dropdown
        $bukus = $this->bukuModel->getAll();
        $peminjams = $this->peminjamModel->getAll();

        // Siapkan variabel kosong untuk menampung pilihan dropdown buku dan peminjam
        $bukuOptions = '';
        $peminjamOptions = '';

        // Ulangi setiap data buku untuk dijadikan pilihan dropdown
        foreach ($bukus as $item) {
            $idBuku = (int) $item['id_buku'];
            $judul = $this->escape((string) $item['judul']);

            // Jika buku sesuai dengan transaksi yang sedang diedit, tandai sebagai selected
            $selected = $isEdit && (int) $peminjaman['id_buku'] === $idBuku ? 'selected' : '';

            $bukuOptions .= "<option value=\"{$idBuku}\" {$selected}>{$judul}</option>";
        }

        // Ulangi setiap data peminjam untuk dijadikan pilihan dropdown
        foreach ($peminjams as $item) {
            $idPeminjam = (int) $item['id_peminjam'];
            $nama = $this->escape((string) $item['nama']);

            // Jika peminjam sesuai dengan transaksi yang sedang diedit, tandai sebagai selected
            $selected = $isEdit && (int) $peminjaman['id_peminjam'] === $idPeminjam ? 'selected' : '';

            $peminjamOptions .= "<option value=\"{$idPeminjam}\" {$selected}>{$nama}</option>";
        }

        // Menentukan judul form berdasarkan kondisi tambah atau edit
        $formTitle = $isEdit ? 'Edit Peminjaman' : 'Tambah Peminjaman';

        // Tentukan alamat tujuan form ketika tombol submit ditekan
        $formAction = $isEdit
            ? 'index.php?entity=peminjaman&action=update&id=' . (int) $peminjaman['id_peminjaman']
            : 'index.php?entity=peminjaman&action=save';

        // Jika sedang edit, isi form dengan data lama. Jika tambah baru, biarkan kosong.
        $tanggalPinjam = $isEdit ? $this->escape((string) $peminjaman['tanggal_pinjam']) : '';
        $tanggalKembali = $isEdit ? $this->escape((string) $peminjaman['tanggal_kembali']) : '';
        $status = $isEdit ? $this->escape((string) $peminjaman['status']) : 'Dipinjam';

        // Kirim data ke template HTML
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{buku_options}}' => $bukuOptions,
            '{{peminjam_options}}' => $peminjamOptions,
            '{{tanggal_pinjam}}' => $tanggalPinjam,
            '{{tanggal_kembali}}' => $tanggalKembali,
            '{{status}}' => $status,
        ]);
    }

    // CREATE UNTUK MENAMBAHKAN PEMINJAMAN BARU
    public function addPeminjaman(
        int $idBuku,
        int $idPeminjam,
        string $tanggalPinjam,
        string $tanggalKembali,
        string $status
    ): bool {
        // Meminta PeminjamanModel menyimpan transaksi peminjaman baru ke database
        return $this->model->create($idBuku, $idPeminjam, $tanggalPinjam, $tanggalKembali, $status);
    }

    // UPDATE UNTUK MEMPERBARUI DATA PEMINJAMAN
    public function updatePeminjaman(
        int $id,
        int $idBuku,
        int $idPeminjam,
        string $tanggalPinjam,
        string $tanggalKembali,
        string $status
    ): bool {
        // Meminta PeminjamanModel mengubah data peminjaman berdasarkan ID
        return $this->model->update($id, $idBuku, $idPeminjam, $tanggalPinjam, $tanggalKembali, $status);
    }

    // DELETE UNTUK MENGHAPUS DATA PEMINJAMAN
    public function deletePeminjaman(int $id): bool
    {
        // Meminta PeminjamanModel menghapus transaksi peminjaman berdasarkan ID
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
