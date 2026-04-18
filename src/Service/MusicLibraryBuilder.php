<?php

namespace App\Service;

use App\DTO\ArtistDTO;
use App\DTO\TrackDTO;

class MusicLibraryBuilder
{
    public function __construct(
        private TrackNameNormalizer $normalizer,
        private CoverExtractor $coverExtractor
    ) {}

    public function build(array $files): array
    {
        /** @var ArtistDTO[] $artists */
        $artists = [];

        foreach ($files as $path) {
            $trackData = $this->parsePath($path);

            $artistName = $trackData['artist'];
            $albumName  = $trackData['album'];
            $title = $this->normalizer->cleanTitle($trackData['title']);

            // récupérer ou créer l'artiste
            if (!isset($artists[$artistName])) {
                $artists[$artistName] = new ArtistDTO($artistName);
            }

            $artist = $artists[$artistName];

            // récupérer ou créer l'album
            $album = $artist->getOrCreateAlbum($albumName);

            // extraire la cover si pas déjà fait
            if ($album->getCover() === null) {
                $album->setCover(
                    $this->coverExtractor->extract(
                        $path,
                        $artistName,
                        $albumName
                    )
                );
            }

            $album->addTrack(new TrackDTO(
                title: $title,
                path: $path,
                encodedPath: base64_encode($path)
            ));
        }

        return array_values($artists);
    }

    private function parsePath(string $path): array
    {
        $path = str_replace('\\', '/', $path);

        $lastSlash = strrpos($path, '/');
        $secondLastSlash = strrpos(substr($path, 0, $lastSlash), '/');

        return [
            'artist' => substr($path, 0, $secondLastSlash) 
                ? basename(dirname(dirname($path))) 
                : 'Unknown Artist',

            'album' => basename(dirname($path)),
            'title' => pathinfo($path, PATHINFO_FILENAME),
            'path' => $path,
        ];
    }
}