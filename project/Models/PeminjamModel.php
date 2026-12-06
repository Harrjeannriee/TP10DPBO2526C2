<?php

// Buat class PeminjamModel
class PeminjamModel
{
    // Constructor untuk menerima koneksi database PDO, $db akan disimpan sebagai milik class
    public function __construct(private PDO $db) {}

    // READ UNTUK MENGAMBIL SEMUA DATA PEMINJAM DARI DATABASE
    public function getAll(): array
    {
        // Minta database mengambil semua data dari tabel peminjam
        $stmt = $this->db->query('SELECT id_peminjam, nama, email, no_hp FROM peminjam');
        // Setelah mengambil semuanya, kembalikan dalam bentuk array
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ UNTUK MENGAMBIL DATA PEMINJAM BERDASARKAN ID
    public function getById(int $id): ?array
    {
        // Jalankan query SELECT untuk mencari peminjam berdasarkan ID
        $stmt = $this->db->prepare('SELECT id_peminjam, nama, email, no_hp FROM peminjam WHERE id_peminjam = :id');
        // Masukkan nilai ID yang diminta ke tempat :id
        $stmt->execute([':id' => $id]);
        // Ambil satu hasil pencarian
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // Kembalikan hasilnya
        return $row !== false ? $row : null;
    }

    // CREATE UNTUK MENAMBAHKAN DATA PEMINJAM BARU
    public function create(string $nama, string $email, string $noHp): bool
    {
        // Menyiapkan perintah untuk memasukkan peminjam baru
        $stmt = $this->db->prepare('INSERT INTO peminjam (nama, email, no_hp) VALUES (:nama, :email, :no_hp)');
        // Masukkan data peminjam ke parameter yang sudah disiapkan
        return $stmt->execute([':nama' => $nama,':email' => $email,':no_hp' => $noHp,]);
    }

    // UPDATE UNTUK MEMPERBARUI DATA PEMINJAM BERDASARKAN ID
    public function update(int $id, string $nama, string $email, string $noHp): bool
    {
        // Menyiapkan perintah UPDATE untuk mengubah data peminjam berdasarkan ID
        $stmt = $this->db->prepare(
            'UPDATE peminjam
             SET nama = :nama, email = :email, no_hp = :no_hp
             WHERE id_peminjam = :id'
        );

        // Masukkan ID peminjam dan data baru yang ingin diperbarui
        return $stmt->execute([':id' => $id,':nama' => $nama,':email' => $email,':no_hp' => $noHp,]);
    }

    // DELETE UNTUK MENGHAPUS DATA PEMINJAM BERDASARKAN ID
    public function delete(int $id): bool
    {
        // Menyiapkan perintah untuk menghapus data peminjam berdasarkan ID
        $stmt = $this->db->prepare('DELETE FROM peminjam WHERE id_peminjam = :id');
        // Masukkan ID peminjam yang ingin dihapus
        return $stmt->execute([':id' => $id]);
    }
}
