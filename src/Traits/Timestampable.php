<?php

declare(strict_types=1);

namespace App\Traits;

// Nama: Nia Monika Putri | NIM: 24.24.029898

trait Timestampable
{
    private ?string $createdAt = null;

    public function touch(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
}
