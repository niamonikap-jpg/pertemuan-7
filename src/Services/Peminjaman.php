<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;

// Nama: Nia Monika Putri | NIM: 24.24.029898

class Peminjaman
{
    /** @var array<int, array{anggota: Anggota, buku: Buku, tanggalPinjam: string}> */
    private array $transaksi = [];

    public function pinjam(Anggota $anggota, Buku $buku): string
    {
        $tanggalPinjam = date('Y-m-d H:i:s');
        $this->transaksi[] = [
            'anggota' => $anggota,
            'buku' => $buku,
            'tanggalPinjam' => $tanggalPinjam,
        ];

        return "{$anggota->nama} meminjam buku \"{$buku->judul}\" pada {$tanggalPinjam}";
    }

    /** @return array<int, array{anggota: Anggota, buku: Buku, tanggalPinjam: string}> */
    public function getTransaksi(): array
    {
        return $this->transaksi;
    }
}
