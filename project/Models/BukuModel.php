<?php

// Buat class BukuModel
class BukuModel
{
    // Constructor untuk menerima koneksi database PDO, $db akan disimpan sebagai milik class
    public function __construct(private PDO $db) {}

    // READ UNTUK MENGAMBIL SEMUA DATA BUKU DARI DATABASE
    public function getAll(): array
    {
        // Minta database mengambil semua data dari tabel buku. JOIN untuk mengambil nama kategori dari tabel kategori
        $stmt = $this->db->query(
            'SELECT buku.id_buku, buku.id_kategori, buku.judul,
                    buku.penulis, buku.stok, kategori.nama_kategori
             FROM buku
             JOIN kategori ON buku.id_kategori = kategori.id_kategori'
        );

        // Setelah mengambil semuanya, kembalikan dalam bentuk array
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ UNTUK MENGAMBIL DATA BUKU BERDASARKAN ID
    public function getById(int $id): ?array
    {
        // Jalankan query SELECT untuk mencari buku berdasarkan ID
        $stmt = $this->db->prepare('SELECT id_buku, id_kategori, judul, penulis, stok FROM buku WHERE id_buku = :id');
        // Masukkan nilai ID yang diminta ke tempat :id
        $stmt->execute([':id' => $id]);
        // Ambil satu hasil pencarian
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // Kembalikan hasilnya, atau null jika data tidak ditemukan
        return $row !== false ? $row : null;
    }

    // CREATE UNTUK MENAMBAHKAN DATA BUKU BARU
    public function create(int $idKategori, string $judul, string $penulis, int $stok): bool
    {
        // Menyiapkan perintah untuk memasukkan buku baru
        $stmt = $this->db->prepare('INSERT INTO buku (id_kategori, judul, penulis, stok) VALUES (:id_kategori, :judul, :penulis, :stok)');
        // Masukkan data buku ke parameter yang sudah disiapkan
        return $stmt->execute([':id_kategori' => $idKategori,':judul' => $judul, ':penulis' => $penulis,':stok' => $stok,]);
    }

    // UPDATE UNTUK MEMPERBARUI DATA BUKU BERDASARKAN ID
    public function update(int $id, int $idKategori, string $judul, string $penulis, int $stok): bool
    {
        // Menyiapkan perintah UPDATE untuk mengubah data buku berdasarkan ID
        $stmt = $this->db->prepare(
            'UPDATE buku
             SET id_kategori = :id_kategori,
                 judul = :judul,
                 penulis = :penulis,
                 stok = :stok
             WHERE id_buku = :id'
        );

        // Masukkan ID buku dan data baru yang ingin diperbarui
        return $stmt->execute([':id' => $id,':id_kategori' => $idKategori,':judul' => $judul,':penulis' => $penulis,':stok' => $stok,]);
    }

    // DELETE UNTUK MENGHAPUS DATA BUKU BERDASARKAN ID
    public function delete(int $id): bool
    {
        // Menyiapkan perintah untuk menghapus data buku berdasarkan ID
        $stmt = $this->db->prepare('DELETE FROM buku WHERE id_buku = :id');
        // Masukkan ID buku yang ingin dihapus
        return $stmt->execute([':id' => $id]);
    }
}
