<?php

namespace App\Service;

class TrackNameNormalizer
{

    private array $cache = [];

    public function cleanTitle(string $title): string
    {
        if (isset($this->cache[$title])) {
            return $this->cache[$title];
        }

        $clean = str_replace(['_', '-'], ' ', $title);
        $title = ltrim($title, '0123456789 .-_');
        $clean = trim($clean);
        $clean = ucwords(strtolower($clean));

        return $this->cache[$title] = $clean;
    }

    public function extractArtistFromFilename(string $filename): ?string
    {
        if (str_contains($filename, ' - ')) {
            return explode(' - ', $filename)[0];
        }

        if (str_contains($filename, '-')) {
            return explode('-', $filename)[0];
        }

        return null;
    }
}