<?php

// Memanggil file konfigurasi database
require_once __DIR__ . '/config/database.php';

// Memanggil semua Model
require_once __DIR__ . '/Models/KategoriModel.php';
require_once __DIR__ . '/Models/BukuModel.php';
require_once __DIR__ . '/Models/PeminjamModel.php';
require_once __DIR__ . '/Models/PeminjamanModel.php';

// Memanggil semua ViewModel
require_once __DIR__ . '/ViewModels/KategoriViewModel.php';
require_once __DIR__ . '/ViewModels/BukuViewModel.php';
require_once __DIR__ . '/ViewModels/PeminjamViewModel.php';
require_once __DIR__ . '/ViewModels/PeminjamanViewModel.php';

// Mengambil entity dan action dari URL
$entity = $_GET['entity'] ?? 'kategori';
$action = $_GET['action'] ?? 'list';

// Membuat semua Model
$kategoriModel = new KategoriModel($pdo);
$bukuModel = new BukuModel($pdo);
$peminjamModel = new PeminjamModel($pdo);
$peminjamanModel = new PeminjamanModel($pdo);

// Membuat semua ViewModel
$kategoriVM = new KategoriViewModel($kategoriModel);
$bukuVM = new BukuViewModel($bukuModel, $kategoriModel);
$peminjamVM = new PeminjamViewModel($peminjamModel);
$peminjamanVM = new PeminjamanViewModel(
    $peminjamanModel,
    $bukuModel,
    $peminjamModel
);

// KATEGORI
if ($entity === 'kategori') {
    switch ($action) {
        case 'list':
            echo $kategoriVM->renderList(
                __DIR__ . '/Views/kategori_list.html'
            );
            break;

        case 'add':
            echo $kategoriVM->renderForm(
                __DIR__ . '/Views/kategori_form.html'
            );
            break;

        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);

            echo $kategoriVM->renderForm(
                __DIR__ . '/Views/kategori_form.html',
                $id
            );
            break;

        case 'save':
            $namaKategori = trim(
                (string) ($_POST['nama_kategori'] ?? '')
            );

            $kategoriVM->addKategori($namaKategori);

            header('Location: index.php?entity=kategori');
            exit;

        case 'update':
            $id = (int) ($_GET['id'] ?? 0);

            $namaKategori = trim(
                (string) ($_POST['nama_kategori'] ?? '')
            );

            $kategoriVM->updateKategori($id, $namaKategori);

            header('Location: index.php?entity=kategori');
            exit;

        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);

            try {
                $kategoriVM->deleteKategori($id);

                header('Location: index.php?entity=kategori');
                exit;
            } catch (PDOException $e) {

                // Cek apakah kategori masih digunakan oleh tabel buku
                if ($e->getCode() === '23000') {
                    header('Location: index.php?entity=kategori&error=used');
                    exit;
                }

                throw $e;
            }
    }

    // BUKU
} elseif ($entity === 'buku') {
    switch ($action) {
        case 'list':
            echo $bukuVM->renderList(
                __DIR__ . '/Views/buku_list.html'
            );
            break;

        case 'add':
            echo $bukuVM->renderForm(
                __DIR__ . '/Views/buku_form.html'
            );
            break;

        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);

            echo $bukuVM->renderForm(
                __DIR__ . '/Views/buku_form.html',
                $id
            );
            break;

        case 'save':
            $idKategori = (int) ($_POST['id_kategori'] ?? 0);
            $judul = trim((string) ($_POST['judul'] ?? ''));
            $penulis = trim((string) ($_POST['penulis'] ?? ''));
            $stok = (int) ($_POST['stok'] ?? 0);

            $bukuVM->addBuku(
                $idKategori,
                $judul,
                $penulis,
                $stok
            );

            header('Location: index.php?entity=buku');
            exit;

        case 'update':
            $id = (int) ($_GET['id'] ?? 0);

            $idKategori = (int) ($_POST['id_kategori'] ?? 0);
            $judul = trim((string) ($_POST['judul'] ?? ''));
            $penulis = trim((string) ($_POST['penulis'] ?? ''));
            $stok = (int) ($_POST['stok'] ?? 0);

            $bukuVM->updateBuku(
                $id,
                $idKategori,
                $judul,
                $penulis,
                $stok
            );

            header('Location: index.php?entity=buku');
            exit;

        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);

            try {
                $bukuVM->deleteBuku($id);

                header('Location: index.php?entity=buku');
                exit;
            } catch (PDOException $e) {

                if ($e->getCode() === '23000') {
                    header('Location: index.php?entity=buku&error=used');
                    exit;
                }

                throw $e;
            }

        default:
            echo 'Invalid action.';
            break;
    }

    // PEMINJAM
} elseif ($entity === 'peminjam') {
    switch ($action) {
        case 'list':
            echo $peminjamVM->renderList(
                __DIR__ . '/Views/peminjam_list.html'
            );
            break;

        case 'add':
            echo $peminjamVM->renderForm(
                __DIR__ . '/Views/peminjam_form.html'
            );
            break;

        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);

            echo $peminjamVM->renderForm(
                __DIR__ . '/Views/peminjam_form.html',
                $id
            );
            break;

        case 'save':
            $nama = trim((string) ($_POST['nama'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $noHp = trim((string) ($_POST['no_hp'] ?? ''));

            $peminjamVM->addPeminjam($nama, $email, $noHp);

            header('Location: index.php?entity=peminjam');
            exit;

        case 'update':
            $id = (int) ($_GET['id'] ?? 0);

            $nama = trim((string) ($_POST['nama'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $noHp = trim((string) ($_POST['no_hp'] ?? ''));

            $peminjamVM->updatePeminjam($id, $nama, $email, $noHp);

            header('Location: index.php?entity=peminjam');
            exit;

        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);

            try {
                $peminjamVM->deletePeminjam($id);

                header('Location: index.php?entity=peminjam');
                exit;
            } catch (PDOException $e) {

                if ($e->getCode() === '23000') {
                    header('Location: index.php?entity=peminjam&error=used');
                    exit;
                }

                throw $e;
            }

        default:
            echo 'Invalid action.';
            break;
    }

    // PEMINJAMAN
} elseif ($entity === 'peminjaman') {
    switch ($action) {
        case 'list':
            echo $peminjamanVM->renderList(
                __DIR__ . '/Views/peminjaman_list.html'
            );
            break;

        case 'add':
            echo $peminjamanVM->renderForm(
                __DIR__ . '/Views/peminjaman_form.html'
            );
            break;

        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);

            echo $peminjamanVM->renderForm(
                __DIR__ . '/Views/peminjaman_form.html',
                $id
            );
            break;

        case 'save':
            $idBuku = (int) ($_POST['id_buku'] ?? 0);
            $idPeminjam = (int) ($_POST['id_peminjam'] ?? 0);

            $tanggalPinjam = trim(
                (string) ($_POST['tanggal_pinjam'] ?? '')
            );

            $tanggalKembali = trim(
                (string) ($_POST['tanggal_kembali'] ?? '')
            );

            $status = trim(
                (string) ($_POST['status'] ?? 'Dipinjam')
            );

            $peminjamanVM->addPeminjaman(
                $idBuku,
                $idPeminjam,
                $tanggalPinjam,
                $tanggalKembali,
                $status
            );

            header('Location: index.php?entity=peminjaman');
            exit;

        case 'update':
            $id = (int) ($_GET['id'] ?? 0);

            $idBuku = (int) ($_POST['id_buku'] ?? 0);
            $idPeminjam = (int) ($_POST['id_peminjam'] ?? 0);

            $tanggalPinjam = trim(
                (string) ($_POST['tanggal_pinjam'] ?? '')
            );

            $tanggalKembali = trim(
                (string) ($_POST['tanggal_kembali'] ?? '')
            );

            $status = trim(
                (string) ($_POST['status'] ?? 'Dipinjam')
            );

            $peminjamanVM->updatePeminjaman(
                $id,
                $idBuku,
                $idPeminjam,
                $tanggalPinjam,
                $tanggalKembali,
                $status
            );

            header('Location: index.php?entity=peminjaman');
            exit;

        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);

            $peminjamanVM->deletePeminjaman($id);

            header('Location: index.php?entity=peminjaman');
            exit;

        default:
            echo 'Invalid action.';
            break;
    }
} else {
    echo 'Invalid entity.';
}
