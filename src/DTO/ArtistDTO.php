<?php
namespace App\DTO;

class ArtistDTO
{
    /** @var AlbumDTO[] */
    public array $albums = [];

    public function __construct(public string $name) {}

    public function getOrCreateAlbum(string $name): AlbumDTO
    {
        foreach ($this->albums as $album) {
            if ($album->getName() === $name) {
                return $album;
            }
        }

        $album = new AlbumDTO($name);
        $this->albums[] = $album;

        return $album;
    }
}