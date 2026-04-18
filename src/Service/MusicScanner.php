<?php

namespace App\Service;

class MusicScanner
{
    public function __construct(
        private string $musicDirectory
    ) {}


    public function scan(): array
    {
        $directory = $this->musicDirectory;

        if (!is_dir($directory)) {
            throw new \RuntimeException("Directory not found: $directory");
        }

        $allowed = ['mp3', 'wav', 'flac', 'aac', 'ogg', 'm4a'];
        $files = [];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory)
        );

        foreach ($iterator as $file) {
            if (!$file->isFile()) {
                continue;
            }

            $ext = strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION));

            if (in_array($ext, $allowed, true)) {
                $files[] = $file->getPathname();
            }
        }

        return $files;
    }
}