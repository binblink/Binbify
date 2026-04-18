<?php

namespace App\Service;

class CoverExtractor
{
    public function __construct(
        private string $coverDir
    ) {}

    public function extract(string $filePath, string $artist, string $album): ?string
    {
        set_time_limit(0);
        $fileName = md5($artist . $album) . '.jpg';
        $targetPath = $this->coverDir . '/' . $fileName;

        if (file_exists($targetPath)) {
            return $targetPath;
        }else{
            $targetPath = null;
        }

        // Créer le dossier s'il n'existe pas
        if (!is_dir($this->coverDir)) {
            mkdir($this->coverDir, 0775, true);
        }

        $getID3 = new \getID3();
        $info = $getID3->analyze($filePath);

        if (isset($info['comments']['picture'][0])) {
            $imageData = $info['comments']['picture'][0]['data'];

            file_put_contents($targetPath, $imageData);

            return $targetPath;
        }

        return null;
    }
}