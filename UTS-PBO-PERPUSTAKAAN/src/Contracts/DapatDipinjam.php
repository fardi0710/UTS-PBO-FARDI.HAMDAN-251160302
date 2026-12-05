<?php
// src/Contracts/DapatDipinjam.php

interface DapatDipinjam
{
    public const STATUS_TERSEDIA = 'Tersedia';
    public const STATUS_DIPINJAM = 'Dipinjam';

    public function pinjam(): void;
    public function kembalikan(): void;
    public function getStatusPeminjaman(): string;
}