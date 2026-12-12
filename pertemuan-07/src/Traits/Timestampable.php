<?php

namespace App\Traits;

trait Timestampable
{
    public string $createdAt = '';

    public function touch(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
}
