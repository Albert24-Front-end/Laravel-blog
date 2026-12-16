<?php

namespace App\Data;

readonly class PostData
{
    public function __construct(
        public string $message,
    ) {}
}
