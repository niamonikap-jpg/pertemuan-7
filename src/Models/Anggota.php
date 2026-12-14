<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Timestampable;

// Nama: Nia Monika Putri | NIM: 24.24.029898

class Anggota
{
    use Timestampable;

    public function __construct(
        public string $nama,
    ) {
        $this->touch();
    }
}
