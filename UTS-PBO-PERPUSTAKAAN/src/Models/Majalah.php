<?php
// src/Models/Majalah.php

require_once __DIR__ . '/KoleksiPerpustakaan.php';
require_once __DIR__ . '/../Contracts/DapatDiarsipkan.php';

class Majalah extends KoleksiPerpustakaan implements DapatDiarsipkan
{
    private int $nomorEdisi;
    private string $bulanTerbit;
    private bool $diarsipkan = false;

    public function __construct(
        string $id,
        string $judul,
        int $tahunTerbit,
        string $penerbit,
        int $nomorEdisi,
        string $bulanTerbit,
        string $kategori = self::KATEGORI_UMUM,
        bool $tampilkanDestructorLog = false
    ) {
        parent::__construct($id, $judul, $tahunTerbit, $penerbit, $kategori, $tampilkanDestructorLog);
        $this->setNomorEdisi($nomorEdisi);
        $this->setBulanTerbit($bulanTerbit);
    }

    public function getNomorEdisi(): int
    {
        return $this->nomorEdisi;
    }

    public function getBulanTerbit(): string
    {
        return $this->bulanTerbit;
    }

    public function setNomorEdisi(int $nomorEdisi): void
    {
        if ($nomorEdisi <= 0) {
            throw new InvalidArgumentException("Nomor edisi majalah harus lebih dari 0.");
        }
        $this->nomorEdisi = $nomorEdisi;
    }

    public function setBulanTerbit(string $bulanTerbit): void
    {
        $bulanBersih = trim($bulanTerbit);
        if ($bulanBersih === '') {
            throw new InvalidArgumentException("Bulan terbit majalah tidak boleh kosong.");
        }
        $this->bulanTerbit = $bulanBersih;
    }

    public function arsipkan(): bool
    {
        $this->diarsipkan = true;
        return true;
    }

    public function isDiarsipkan(): bool
    {
        return $this->diarsipkan;
    }

    public function getTipeKoleksi(): string
    {
        return "Majalah";
    }

    public function tampilkanInformasi(): void
    {
        $statusArsip = $this->diarsipkan ? "Diarsipkan (Baca di Tempat)" : "Tersedia (Baca di Tempat)";
        echo "=== [MAJALAH] ID: {$this->id} ===" . PHP_EOL;
        echo "Judul           : {$this->judul}" . PHP_EOL;
        echo "Edisi / Bulan   : No. {$this->nomorEdisi} ({$this->bulanTerbit})" . PHP_EOL;
        echo "Tahun Terbit    : {$this->tahunTerbit}" . PHP_EOL;
        echo "Penerbit        : {$this->penerbit}" . PHP_EOL;
        echo "Kategori        : {$this->kategori}" . PHP_EOL;
        echo "Status Akses    : {$statusArsip}" . PHP_EOL;
    }
}