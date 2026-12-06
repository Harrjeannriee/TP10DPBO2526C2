<?php

// Buat class KategoriModel
class KategoriModel
{
    //Constructor untuk menerima koneksi database PDO, $db akan disimpan sebagai milik class
    public function __construct(private PDO $db) {}

    // READ UNTUK MENGAMBIL SEMUA DATA KATEGORI DARI DATABASE
    public function getAll(): array
    {
        //minta database mengambil semua data dari tabel kategori (jalankan query SELECT)
        $stmt = $this->db->query('SELECT id_kategori, nama_kategori FROM kategori');
        //setelah ambil semuanya, kembalikan dalam bentuk array
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ UNTUK MENGAMBIL DATA BERDASARKAN ID KATEGORI
    public function getById(int $id): ?array
    {
        //jalankan query select untuk mencari kategori berdasarkan id
        $stmt = $this->db->prepare('SELECT id_kategori, nama_kategori FROM kategori WHERE id_kategori = :id');
        //masukkan nilai id yang diminta ke tempat :id
        $stmt->execute([':id' => $id]);
        //ambil satu hasil pencarian
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        //kembalikan hasilnya
        return $row !== false ? $row : null;
    }

    // CREATE UNTUK MENAMBAHKAN DATA KATEGORI BARU
    public function create(string $namaKategori): bool
    {
        //menyiapkan perintah unutk memasukkan kategori baru
        $stmt = $this->db->prepare('INSERT INTO kategori (nama_kategori) VALUES (:nama_kategori)');
        //kalau berhasil hasilnya true, kalau gagal hasilnya false
        return $stmt->execute([':nama_kategori' => $namaKategori,]);
    }

    // UPDATE UNTUK MEMPERBARUI DATA KATEGORI BERDASARKAN ID
    public function update(int $id, string $namaKategori): bool
    {
        //menyiapkan perintah update untuk mengubah data kategori berdasarkan id yang diminta
        $stmt = $this->db->prepare('UPDATE kategori SET nama_kategori = :nama_kategori WHERE id_kategori = :id');
        // masukkan id kategori yang ingin diubah dan nama kategori baru
        return $stmt->execute([':id' => $id, ':nama_kategori' => $namaKategori,]);
    }

    // DELETE UNTUK MENGHAPUS DATA KATEGORI BERDASARKAN ID
    public function delete(int $id): bool
    {
        //menyiapkan perintah untuk menghapus data kategori berdasarkan id
        $stmt = $this->db->prepare('DELETE FROM kategori WHERE id_kategori = :id');
        //masukkan id kategori yang ingin dihapus
        return $stmt->execute([':id' => $id]);
    }
}
