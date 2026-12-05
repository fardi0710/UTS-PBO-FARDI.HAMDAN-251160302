<?php
// index.php - Menu CRUD interaktif di terminal (tanpa UI)

require_once __DIR__ . '/src/Models/Buku.php';
require_once __DIR__ . '/src/Models/Majalah.php';
require_once __DIR__ . '/src/Services/ManajerKoleksi.php';

function bacaInput(string $label): string
{
    echo $label;
    $line = fgets(STDIN);
    return $line === false ? '' : trim($line);
}

$manajer = new ManajerKoleksi();

// Data awal agar langsung bisa diuji
$manajer->tambahKoleksi(new Buku(
    "BK-001",
    "Laskar Pelangi",
    2005,
    "Bentang Pustaka",
    "Andrea Hirata",
    "9789793062792",
    KoleksiPerpustakaan::KATEGORI_UMUM,
    true
));

$manajer->tambahKoleksi(new Majalah(
    "MJ-001",
    "Teknologi Indonesia",
    2026,
    "Media Nusantara",
    12,
    "Oktober",
    KoleksiPerpustakaan::KATEGORI_UMUM,
    true
));

while (true) {
    echo PHP_EOL . "=== MENU CRUD PERPUSTAKAAN (TERMINAL) ===" . PHP_EOL;
    echo "1. Tambah Koleksi (Create - Buku / Majalah)" . PHP_EOL;
    echo "2. Tampilkan Semua Koleksi (Read)" . PHP_EOL;
    echo "3. Ubah Koleksi (Update)" . PHP_EOL;
    echo "4. Kurangi / Hapus Koleksi (Delete)" . PHP_EOL;
    echo "5. Pinjam / Kembalikan / Arsipkan (Interface)" . PHP_EOL;
    echo "0. Keluar" . PHP_EOL;

    $pilihan = bacaInput("Pilih menu: ");

    try {
        switch ($pilihan) {
            case '1':
                echo "Jenis koleksi: [1] Buku  [2] Majalah" . PHP_EOL;
                $jenis = bacaInput("Pilih jenis: ");

                $id = bacaInput("ID Koleksi (mis. BK-002): ");
                $judul = bacaInput("Judul: ");
                $tahun = (int) bacaInput("Tahun Terbit: ");
                $penerbit = bacaInput("Penerbit: ");

                echo "Kategori: [1] UMUM  [2] REFERENSI" . PHP_EOL;
                $katPilihan = bacaInput("Pilih kategori: ");
                $kategori = ($katPilihan === '2')
                    ? KoleksiPerpustakaan::KATEGORI_REFERENSI
                    : KoleksiPerpustakaan::KATEGORI_UMUM;

                $logDestructor = strtolower(bacaInput("Tampilkan log destructor? (y/n): ")) === 'y';

                if ($jenis === '1') {
                    $penulis = bacaInput("Penulis: ");
                    $isbn = bacaInput("ISBN: ");
                    $item = new Buku($id, $judul, $tahun, $penerbit, $penulis, $isbn, $kategori, $logDestructor);
                } elseif ($jenis === '2') {
                    $edisi = (int) bacaInput("Nomor Edisi: ");
                    $bulan = bacaInput("Bulan Terbit: ");
                    $item = new Majalah($id, $judul, $tahun, $penerbit, $edisi, $bulan, $kategori, $logDestructor);
                } else {
                    echo "Jenis koleksi tidak dikenal." . PHP_EOL;
                    break;
                }

                $manajer->tambahKoleksi($item);
                echo "Koleksi berhasil ditambahkan!" . PHP_EOL;
                break;

            case '2':
                echo PHP_EOL . "--- DAFTAR KOLEKSI ---" . PHP_EOL;
                $manajer->tampilkanSemua();
                break;

            case '3':
                $id = bacaInput("Masukkan ID koleksi yang ingin diubah: ");
                $judulBaru = bacaInput("Judul baru (kosongkan jika tidak diubah): ");
                $tahunBaru = bacaInput("Tahun terbit baru (kosongkan jika tidak diubah): ");

                $dataUpdate = [];
                if ($judulBaru !== '') {
                    $dataUpdate['judul'] = $judulBaru;
                }
                if ($tahunBaru !== '') {
                    $dataUpdate['tahunTerbit'] = (int) $tahunBaru;
                }

                $manajer->updateKoleksi($id, $dataUpdate);
                echo "Data koleksi berhasil diperbarui!" . PHP_EOL;
                break;

            case '4':
                $id = bacaInput("Masukkan ID koleksi yang ingin dihapus/dikurangi: ");
                $manajer->hapusKoleksi($id);
                echo "Koleksi '{$id}' berhasil dihapus." . PHP_EOL;
                break;

            case '5':
                $id = bacaInput("Masukkan ID koleksi: ");
                echo "Aksi: [1] Pinjam  [2] Kembalikan  [3] Arsipkan" . PHP_EOL;
                $aksi = bacaInput("Pilih aksi: ");

                if ($aksi === '1') {
                    $manajer->pinjamKoleksi($id);
                    echo "Koleksi berhasil dipinjam." . PHP_EOL;
                } elseif ($aksi === '2') {
                    $manajer->kembalikanKoleksi($id);
                    echo "Koleksi berhasil dikembalikan." . PHP_EOL;
                } elseif ($aksi === '3') {
                    $manajer->arsipkanKoleksi($id);
                    echo "Koleksi berhasil diarsipkan." . PHP_EOL;
                } else {
                    echo "Aksi tidak valid." . PHP_EOL;
                }
                break;

            case '0':
                echo "Keluar dari program..." . PHP_EOL;
                exit(0);

            default:
                echo "Pilihan tidak valid, silakan coba lagi." . PHP_EOL;
        }
    } catch (Throwable $e) {
        echo "[Error/Exception] " . $e->getMessage() . PHP_EOL;
    }
}
