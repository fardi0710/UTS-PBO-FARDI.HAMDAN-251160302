<?php
// src/Models/KoleksiPerpustakaan.php

abstract class KoleksiPerpustakaan
{
    public const KATEGORI_UMUM = 'UMUM';
    public const KATEGORI_REFERENSI = 'REFERENSI';

    protected string $id;
    protected string $judul;
    protected int $tahunTerbit;
    protected string $penerbit;
    protected string $kategori;
    private bool $tampilkanDestructorLog;

    public function __construct(
        string $id,
        string $judul,
        int $tahunTerbit,
        string $penerbit,
        string $kategori = self::KATEGORI_UMUM,
        bool $tampilkanDestructorLog = false
    ) {
        $this->id = trim($id);
        $this->setJudul($judul);
        $this->setTahunTerbit($tahunTerbit);
        $this->setPenerbit($penerbit);
        $this->kategori = trim($kategori) !== '' ? trim($kategori) : self::KATEGORI_UMUM;
        $this->tampilkanDestructorLog = $tampilkanDestructorLog;
    }

    public function __destruct()
    {
        if ($this->tampilkanDestructorLog) {
            echo "[Destructor] Koleksi '{$this->judul}' (ID: {$this->id}) mengakhiri siklus hidup objek." . PHP_EOL;
        }
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getJudul(): string
    {
        return $this->judul;
    }

    public function getTahunTerbit(): int
    {
        return $this->tahunTerbit;
    }

    public function getPenerbit(): string
    {
        return $this->penerbit;
    }

    public function getKategori(): string
    {
        return $this->kategori;
    }

    public function setJudul(string $judul): void
    {
        $judulBersih = trim($judul);
        if ($judulBersih === '') {
            throw new InvalidArgumentException("Judul koleksi tidak boleh kosong.");
        }
        $this->judul = $judulBersih;
    }

    public function setTahunTerbit(int $tahunTerbit): void
    {
        if ($tahunTerbit < 1400 || $tahunTerbit > 2100) {
            throw new InvalidArgumentException("Tahun terbit tidak valid: {$tahunTerbit}.");
        }
        $this->tahunTerbit = $tahunTerbit;
    }

    public function setPenerbit(string $penerbit): void
    {
        $penerbitBersih = trim($penerbit);
        if ($penerbitBersih === '') {
            throw new InvalidArgumentException("Penerbit tidak boleh kosong.");
        }
        $this->penerbit = $penerbitBersih;
    }

    abstract public function getTipeKoleksi(): string;
    abstract public function tampilkanInformasi(): void;
}