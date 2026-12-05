<?php
// index.php - Menjalankan CRUD OOP tanpa UI via CLI

require_once __DIR__ . '/src/Models/Buku.php';
require_once __DIR__ . '/src/Models/Majalah.php';
require_once __DIR__ . '/src/Services/ManajerKoleksi.php';

echo "==============================================" . PHP_EOL;
echo " SISTEM CRUD PERPUSTAKAAN (OOP PHP - NO UI)  " . PHP_EOL;
echo "==============================================" . PHP_EOL . PHP_EOL;

$manajer = new ManajerKoleksi();

// 1. CREATE: Menambahkan objek Buku & Majalah
echo "--- [1. CREATE] Menambah Data Koleksi ---" . PHP_EOL;
$buku1 = new Buku(
    "BK-001",
    "Laskar Pelangi",
    2005,
    "Bentang Pustaka",
    "Andrea Hirata",
    "9789793062792",
    KoleksiPerpustakaan::KATEGORI_UMUM,
    true
);

$buku2 = new Buku(
    "BK-002",
    "Pemrograman Berorientasi Objek PHP",
    2026,
    "Mardira Press",
    "Tim PBO",
    "9786230000111",
    KoleksiPerpustakaan::KATEGORI_REFERENSI,
    false
);

$majalah1 = new Majalah(
    "MJ-001",
    "Teknologi Indonesia",
    2026,
    "Media Nusantara",
    12,
    "Oktober",
    KoleksiPerpustakaan::KATEGORI_UMUM,
    true
);

$manajer->tambahKoleksi($buku1);
$manajer->tambahKoleksi($buku2);
$manajer->tambahKoleksi($majalah1);
echo "3 koleksi berhasil ditambahkan." . PHP_EOL . PHP_EOL;

// 2. READ: Menampilkan seluruh koleksi
echo "--- [2. READ] Daftar Koleksi Awal ---" . PHP_EOL;
$manajer->tampilkanSemua();

// 3. UPDATE: Mengubah data koleksi secara terkontrol
echo "--- [3. UPDATE] Mengubah Data BK-001 ---" . PHP_EOL;
$manajer->updateKoleksi("BK-001", [
    "judul" => "Laskar Pelangi (Edisi Revisi)",
    "tahunTerbit" => 2008,
    "penulis" => "Andrea Hirata"
]);
$manajer->cariById("BK-001")->tampilkanInformasi();
echo PHP_EOL;

// 4. INTERFACES: Uji Pinjam, Kembali, Exception Peminjaman Ganda, dan Arsip
echo "--- [4. INTERFACE] Uji Peminjaman & Pengarsipan ---" . PHP_EOL;
$manajer->pinjamKoleksi("BK-001");
echo "Status BK-001 setelah dipinjam: " . $buku1->getStatusPeminjaman() . PHP_EOL;

try {
    echo "Mencoba meminjam BK-001 lagi..." . PHP_EOL;
    $manajer->pinjamKoleksi("BK-001");
} catch (LogicException $e) {
    echo "Tertangkap Exception (sesuai aturan): " . $e->getMessage() . PHP_EOL;
}

$manajer->kembalikanKoleksi("BK-001");
echo "Status BK-001 setelah dikembalikan: " . $buku1->getStatusPeminjaman() . PHP_EOL;

$manajer->arsipkanKoleksi("MJ-001");
echo "Majalah MJ-001 diarsipkan? " . ($majalah1->isDiarsipkan() ? "Ya" : "Tidak") . PHP_EOL . PHP_EOL;

// 5. DELETE: Menghapus koleksi berdasarkan ID
echo "--- [5. DELETE] Menghapus Koleksi BK-002 ---" . PHP_EOL;
$manajer->hapusKoleksi("BK-002");
echo "BK-002 dihapus. Menampilkan sisa koleksi:" . PHP_EOL;
$manajer->tampilkanSemua();

echo "--- Selesai Eksekusi Script (Destructor akan berjalan otomatis) ---" . PHP_EOL;