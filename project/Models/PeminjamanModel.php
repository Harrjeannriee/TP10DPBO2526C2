<?php

// Buat class PeminjamanModel
class PeminjamanModel
{
    // Constructor untuk menerima koneksi database PDO, $db akan disimpan sebagai milik class
    public function __construct(private PDO $db) {}

    // READ UNTUK MENGAMBIL SEMUA DATA PEMINJAMAN DARI DATABASE
    public function getAll(): array
    {
        // Minta database mengambil data peminjaman, sekaligus mengambil judul buku dan nama peminjam melalui JOIN
        $stmt = $this->db->query(
            'SELECT peminjaman.id_peminjaman,
                    peminjaman.id_buku,
                    peminjaman.id_peminjam,
                    peminjaman.tanggal_pinjam,
                    peminjaman.tanggal_kembali,
                    peminjaman.status,
                    buku.judul,
                    peminjam.nama
             FROM peminjaman
             JOIN buku ON peminjaman.id_buku = buku.id_buku
             JOIN peminjam ON peminjaman.id_peminjam = peminjam.id_peminjam'
        );
        // Setelah mengambil semuanya, kembalikan dalam bentuk array
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ UNTUK MENGAMBIL DATA PEMINJAMAN BERDASARKAN ID
    public function getById(int $id): ?array
    {
        // Jalankan query SELECT untuk mencari peminjaman berdasarkan ID
        $stmt = $this->db->prepare(
            'SELECT id_peminjaman, id_buku, id_peminjam,
                    tanggal_pinjam, tanggal_kembali, status
             FROM peminjaman WHERE id_peminjaman = :id'
        );
        // Masukkan nilai ID yang diminta ke tempat :id
        $stmt->execute([':id' => $id]);
        // Ambil satu hasil pencarian
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // Kembalikan hasilnya
        return $row !== false ? $row : null;
    }

    // CREATE UNTUK MENAMBAHKAN DATA PEMINJAMAN BARU
    public function create(int $idBuku, int $idPeminjam, string $tanggalPinjam, string $tanggalKembali, string $status): bool {
        // Menyiapkan perintah untuk memasukkan transaksi peminjaman baru
        $stmt = $this->db->prepare('INSERT INTO peminjaman(id_buku, id_peminjam, tanggal_pinjam, tanggal_kembali, status) VALUES (:id_buku, :id_peminjam, :tanggal_pinjam, :tanggal_kembali, :status)');
        // Masukkan data peminjaman ke parameter yang sudah disiapkan
        return $stmt->execute([
            ':id_buku' => $idBuku,
            ':id_peminjam' => $idPeminjam,
            ':tanggal_pinjam' => $tanggalPinjam,
            ':tanggal_kembali' => $tanggalKembali,
            ':status' => $status,
        ]);
    }

    // UPDATE UNTUK MEMPERBARUI DATA PEMINJAMAN BERDASARKAN ID
    public function update(int $id, int $idBuku, int $idPeminjam, string $tanggalPinjam, string $tanggalKembali, string $status
    ): bool {
        // Menyiapkan perintah UPDATE untuk mengubah data peminjaman berdasarkan ID
        $stmt = $this->db->prepare(
            'UPDATE peminjaman
             SET id_buku = :id_buku,
                 id_peminjam = :id_peminjam,
                 tanggal_pinjam = :tanggal_pinjam,
                 tanggal_kembali = :tanggal_kembali,
                 status = :status
             WHERE id_peminjaman = :id'
        );

        // Masukkan ID peminjaman dan data baru yang ingin diperbarui
        return $stmt->execute([
            ':id' => $id,
            ':id_buku' => $idBuku,
            ':id_peminjam' => $idPeminjam,
            ':tanggal_pinjam' => $tanggalPinjam,
            ':tanggal_kembali' => $tanggalKembali,
            ':status' => $status,
        ]);
    }

    // DELETE UNTUK MENGHAPUS DATA PEMINJAMAN BERDASARKAN ID
    public function delete(int $id): bool
    {
        // Menyiapkan perintah untuk menghapus data peminjaman berdasarkan ID
        $stmt = $this->db->prepare('DELETE FROM peminjaman WHERE id_peminjaman = :id');
        // Masukkan ID peminjaman yang ingin dihapus
        return $stmt->execute([':id' => $id]);
    }
}
