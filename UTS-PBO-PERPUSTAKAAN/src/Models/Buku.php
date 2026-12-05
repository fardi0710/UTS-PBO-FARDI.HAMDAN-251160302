<?php
// src/Models/Buku.php

require_once __DIR__ . '/KoleksiPerpustakaan.php';
require_once __DIR__ . '/../Contracts/DapatDipinjam.php';
require_once __DIR__ . '/../Contracts/DapatDiarsipkan.php';

class Buku extends KoleksiPerpustakaan implements DapatDipinjam, DapatDiarsipkan
{
    private string $penulis;
    private string $isbn;
    private bool $sedangDipinjam = false;
    private bool $diarsipkan = false;

    public function __construct(
        string $id,
        string $judul,
        int $tahunTerbit,
        string $penerbit,
        string $penulis,
        string $isbn,
        string $kategori = self::KATEGORI_UMUM,
        bool $tampilkanDestructorLog = false
    ) {
        parent::__construct($id, $judul, $tahunTerbit, $penerbit, $kategori, $tampilkanDestructorLog);
        $this->setPenulis($penulis);
        $this->setIsbn($isbn);
    }

    public function getPenulis(): string
    {
        return $this->penulis;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function setPenulis(string $penulis): void
    {
        $penulisBersih = trim($penulis);
        if ($penulisBersih === '') {
            throw new InvalidArgumentException("Penulis buku tidak boleh kosong.");
        }
        $this->penulis = $penulisBersih;
    }

    public function setIsbn(string $isbn): void
    {
        $isbnBersih = trim($isbn);
        if ($isbnBersih === '') {
            throw new InvalidArgumentException("ISBN buku tidak boleh kosong.");
        }
        $this->isbn = $isbnBersih;
    }

    public function pinjam(): void
    {
        if ($this->diarsipkan) {
            throw new LogicException("Buku '{$this->judul}' sudah diarsipkan dan tidak dapat dipinjam.");
        }
        if ($this->sedangDipinjam) {
            throw new LogicException("Buku '{$this->judul}' sedang dipinjam.");
        }
        $this->sedangDipinjam = true;
    }

    public function kembalikan(): void
    {
        if (!$this->sedangDipinjam) {
            throw new LogicException("Buku '{$this->judul}' tidak sedang dalam status dipinjam.");
        }
        $this->sedangDipinjam = false;
    }

    public function getStatusPeminjaman(): string
    {
        if ($this->diarsipkan) {
            return "Diarsipkan";
        }
        return $this->sedangDipinjam ? self::STATUS_DIPINJAM : self::STATUS_TERSEDIA;
    }

    public function arsipkan(): bool
    {
        if ($this->sedangDipinjam) {
            throw new LogicException("Buku '{$this->judul}' sedang dipinjam, kembalikan dulu sebelum mengarsipkan.");
        }
        $this->diarsipkan = true;
        return true;
    }

    public function isDiarsipkan(): bool
    {
        return $this->diarsipkan;
    }

    public function getTipeKoleksi(): string
    {
        return "Buku";
    }

    public function tampilkanInformasi(): void
    {
        echo "=== [BUKU] ID: {$this->id} ===" . PHP_EOL;
        echo "Judul           : {$this->judul}" . PHP_EOL;
        echo "Penulis         : {$this->penulis}" . PHP_EOL;
        echo "ISBN            : {$this->isbn}" . PHP_EOL;
        echo "Tahun Terbit    : {$this->tahunTerbit}" . PHP_EOL;
        echo "Penerbit        : {$this->penerbit}" . PHP_EOL;
        echo "Kategori        : {$this->kategori}" . PHP_EOL;
        echo "Status Pinjam   : {$this->getStatusPeminjaman()}" . PHP_EOL;
    }
}