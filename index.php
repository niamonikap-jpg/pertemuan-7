<?php

declare(strict_types=1);

// Nama: Nia Monika Putri | NIM: 24.24.029898

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

$buku = new Buku('Pemrograman Berorientasi Objek dengan PHP');
$anggota = new Anggota('Nia Monika Putri');
$peminjaman = new Peminjaman();

echo "Buku: {$buku->judul} (Dibuat: {$buku->getCreatedAt()})\n";
echo "Anggota: {$anggota->nama} (Terdaftar: {$anggota->getCreatedAt()})\n";
echo $peminjaman->pinjam($anggota, $buku) . "\n";
