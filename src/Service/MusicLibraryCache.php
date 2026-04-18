<?php

namespace App\Service;

class MusicLibraryCache
{
    private string $cacheFile;

    public function __construct()
    {
        $this->cacheFile = '/app/var/music_cache.json';
    }

    public function has(): bool
    {
        return file_exists($this->cacheFile);
    }

    public function get(): array
    {
        return json_decode(file_get_contents($this->cacheFile), true);
    }

    public function set(array $data): void
    {
        file_put_contents($this->cacheFile, json_encode($data));
    }

    public function clear(): void
    {
        if ($this->has()) {
            unlink($this->cacheFile);
        }
    }
}