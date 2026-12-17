<?php

namespace App\Service;

class ReferenceService
{
    public function generate(int $numero, string $prefix = 'SB'): string
    {
        return sprintf('%s-%03d', $prefix, $numero);
    }
}