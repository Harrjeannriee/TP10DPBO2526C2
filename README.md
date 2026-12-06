# Desain Program
Program ini merupakan sebuah program Sistem Peminjaman Buku, yaitu aplikasi berbasis web sederhana. Program ini menyediakan fungsi CRUD (create, read, update, delete) pada setiap entitas. Program juga menerapkan relasi antar data menggunakan primary key dan foreign key untuk menjaga integritas database.

## Tabel
Program ini memiliki empat tabel yaitu:
1. Kategori: untuk menyimpan data kategori buku, dengan atribut id_kategori sebagai primary key dan nama_kategori.
2. Buku: untuk menyimpan informasi dari suatu buku, dengan atribut id_buku sebagai primary key, id_kategori sebagai foreign key, judul, penulis, dan stok.
3. Peminjam: untuk menyimpan data orang yang meminjam buku, dengan atribut id_peminjam sebagai primary key, id_peminjam, nama, email, dan no_hp.
4. Peminjaman: untuk menyimpan transaksi peminjaman buku, dengan atribut id_peminjaman sebagai primary key, id_buku dan id_peminjam sebagai foreign key, serta tanggal_pinjam, tanggal_kembali, dan status.

## Relasi Antar Tabel
1. Kategori dan Buku(1-N): satu kategori dapat memiliki banyak buku, tapi satu buku hanya dapat memiliki satu kategori. Relasi ini menggunakan id_kategori sebagai foreign key pada tabel Buku yang merujuk ke id_kategori pada tabel Kategori.
2. Buku dan Peminjaman (1-N): satu buku dapat tercatat dalam beberapa transaksi peminjaman, tapi satu transaksi peminjaman hanya mencatat satu buku. Relasi ini menggunakan id_buku sebagai foreign key pada tabel Peminjaman yang merujuk ke id_buku pada tabel Buku.
3. Peminjam dan Peminjaman (1-N): satu peminjam dapat melakukan beberapa transaksi peminjaman, tapi satu transaksi hanya dimiliki oleh satu peminjam. Relasi ini menggunakan id_peminjam sebagai foreign key pada tabel Peminjaman yang merujuk ke id_peminjaman pada tabel Peminjam.

## Penerapan MVVM
Program ini menggunaakan arsitektur Model-View-ViewModel (MVVM) dengan pembagian tiga komponen utama:
1. Model: bertugas untuk mengelola data dan berkomunikasi langsung dengan database MySQL menggunakan PHP PDO. Class yang termasuk dalam komponen Model yaitu: KategoriModel, BukuModel, PeminjamModel, PeminjamanModel.
2. View: bagian antarmuka yang berinteraksi langsung dengan pengguna. Komponen menggunakan HTML sebagai struktur tampilan dan CSS untuk mengatur tampilannya. File yang termasuk dalam komponen View: layout.html, kategori_list.html dan kategori_form.html, buku_list.html dan buku_form.html, peminjam_list.html dan peminjam_form.html, peminjaman_list.html dan peminjaman_form.html
3. ViewModel: bertugas menjadi penghubung antara Model dan View. Komponen ini mengolah data dari Model, menyiapkan data untuk ditampilkan pada View, serta menangani proses CRUD. Class yang termasuk dalam komponen ViewModel: KategoriViewModel, BukuViewModel, PeminjamViewModel, PeminjamanViewModel.

Selain itu terdapat index.php sebagai entry point yang menangani routing berdasarkan entitas dan aksi pengguna.

## Aturan Penghapusan Data
Penghapusan data tidak dapat dilakukan sembarangan apabila data tersebut masih digunakan atau dirujuk oleh tabel lain. Sebagai contoh, kategori tidak dapat dihapus apabila masih memiliki buku yang terhubung dengannya. Begitu juga dengan data buku dan peminjam yang masih digunakan dalam transaksi peminjaman.

Pengguna harus menghapus data yang merujuk terlebih dahulu sebelum menghapus data utamanya. Aturan ini diterapkan untuk menjaga agar relasi antar tabel tetap valid dan tidak menyebabkan data yang slaing berhubungan menjadi tidak konsisten.

# Alur Program
Program dimulai melalui index.php sebagai entry point. Ketika pengguna membuka aplikasi, sistem akan memuat konfigurasi database, menginisialisasi Model dan ViewModel, kemudian menampilkan halaman utama.

Ketika pengguna memilih salah satu menu, seperti Kategori, Buku, Peminjam, atau Peminjaman, index.php akan membaca entitas dan aksi yang diminta melalui parameter URL. Selanjutnya, sistem memanggil ViewModel yang sesuai untuk memproses permintaan tersebut.

Alur pengolahan data berlangsung:
1. View ke ViewModel: pengguna melakukan aksi melalui antarmuka, seperti melihat data, menambahkan data, mengubah data, atau menghapus data.
2. ViewModel ke Model: ViewModel menerima permintaan pengguna dan memanggil method pada Model yang sesuai.
3. Model ke Database: Model menjalankan operasi database menggunakan PDO, baik untuk mengambil, menambahkan, mengubah, maupun menghapus data.
4. Database ke Model ke ViewModel: hasil operasi database dikembalikan ke Model, kemudian diteruskan ke ViewModel untuk diolah.
5. ViewModel ke View: ViewModel menyiapkan data dan mengisi placeholder pada file HTML menggunakan mekanisme penggantian teks. Hasilnya kemudian ditampilkan kepada pengguna.

Setelah proses selesai, pengguna akan melihat hasil dari aksi yang dilakukan, misalnya data terbaru setelah penambahan atau perubahan, maupun pesan apabila penghapusan data tidak dapat dilakukan karena masih digunakan oleh tabel lain.

# Dokumentasi
[Klik di sini untuk melihat Screen Recording TP 10](./dokumentasi/ScreenRecord_TP10.mp4)