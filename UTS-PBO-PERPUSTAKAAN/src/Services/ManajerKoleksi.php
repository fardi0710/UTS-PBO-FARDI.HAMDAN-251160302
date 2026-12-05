<?php

require_once __DIR__ . '/../Models/KoleksiPerpustakaan.php';
require_once __DIR__ . '/../Models/Buku.php';
require_once __DIR__ . '/../Models/Majalah.php';
require_once __DIR__ . '/../Contracts/DapatDipinjam.php';
require_once __DIR__ . '/../Contracts/DapatDiarsipkan.php';

class ManajerKoleksi
{
    private array $koleksi = [];

    public function tambahKoleksi(KoleksiPerpustakaan $koleksi): void
    {
        $id = trim($koleksi->getId());
        if ($id === '') {
            throw new InvalidArgumentException("ID koleksi tidak boleh kosong.");
        }
        if ($this->cariById($id) !== null) {
            throw new LogicException("Koleksi dengan ID '{$id}' sudah ada.");
        }

        $this->koleksi[$id] = $koleksi;
    }

    public function cariById(string $id): ?KoleksiPerpustakaan
    {
        $id = trim($id);
        return $this->koleksi[$id] ?? null;
    }

    public function tampilkanSemua(): void
    {
        if ($this->koleksi === []) {
            echo "Belum ada koleksi." . PHP_EOL;
            return;
        }

        foreach ($this->koleksi as $koleksi) {
            $koleksi->tampilkanInformasi();
            echo PHP_EOL;
        }
    }

    public function updateKoleksi(string $id, array $data): void
    {
        $koleksi = $this->cariById($id);
        if ($koleksi === null) {
            throw new InvalidArgumentException("Koleksi dengan ID '{$id}' tidak ditemukan.");
        }
        if ($data === []) {
            throw new InvalidArgumentException("Data yang akan diperbarui tidak boleh kosong.");
        }

        foreach ($data as $field => $value) {
            switch ($field) {
                case 'judul':
                    $koleksi->setJudul((string) $value);
                    break;
                case 'tahunTerbit':
                    $koleksi->setTahunTerbit((int) $value);
                    break;
                case 'penerbit':
                    $koleksi->setPenerbit((string) $value);
                    break;
                case 'penulis':
                    if (!$koleksi instanceof Buku) {
                        throw new InvalidArgumentException("Field 'penulis' hanya berlaku untuk Buku.");
                    }
                    $koleksi->setPenulis((string) $value);
                    break;
                case 'isbn':
                    if (!$koleksi instanceof Buku) {
                        throw new InvalidArgumentException("Field 'isbn' hanya berlaku untuk Buku.");
                    }
                    $koleksi->setIsbn((string) $value);
                    break;
                case 'nomorEdisi':
                    if (!$koleksi instanceof Majalah) {
                        throw new InvalidArgumentException("Field 'nomorEdisi' hanya berlaku untuk Majalah.");
                    }
                    $koleksi->setNomorEdisi((int) $value);
                    break;
                case 'bulanTerbit':
                    if (!$koleksi instanceof Majalah) {
                        throw new InvalidArgumentException("Field 'bulanTerbit' hanya berlaku untuk Majalah.");
                    }
                    $koleksi->setBulanTerbit((string) $value);
                    break;
                default:
                    throw new InvalidArgumentException("Field '{$field}' tidak dapat diperbarui.");
            }
        }
    }

    public function hapusKoleksi(string $id): void
    {
        $id = trim($id);
        if (!isset($this->koleksi[$id])) {
            throw new InvalidArgumentException("Koleksi dengan ID '{$id}' tidak ditemukan.");
        }
        unset($this->koleksi[$id]);
    }

    public function pinjamKoleksi(string $id): void
    {
        $koleksi = $this->cariById($id);
        if ($koleksi === null) {
            throw new InvalidArgumentException("Koleksi dengan ID '{$id}' tidak ditemukan.");
        }
        if (!$koleksi instanceof DapatDipinjam) {
            throw new LogicException("Koleksi '{$id}' tidak dapat dipinjam.");
        }

        $koleksi->pinjam();
    }

    public function kembalikanKoleksi(string $id): void
    {
        $koleksi = $this->cariById($id);
        if ($koleksi === null) {
            throw new InvalidArgumentException("Koleksi dengan ID '{$id}' tidak ditemukan.");
        }
        if (!$koleksi instanceof DapatDipinjam) {
            throw new LogicException("Koleksi '{$id}' tidak dapat dikembalikan.");
        }

        $koleksi->kembalikan();
    }

    public function arsipkanKoleksi(string $id): void
    {
        $koleksi = $this->cariById($id);
        if ($koleksi === null) {
            throw new InvalidArgumentException("Koleksi dengan ID '{$id}' tidak ditemukan.");
        }
        if (!$koleksi instanceof DapatDiarsipkan) {
            throw new LogicException("Koleksi '{$id}' tidak dapat diarsipkan.");
        }

        $koleksi->arsipkan();
    }
}