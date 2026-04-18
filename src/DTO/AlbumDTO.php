<?php

namespace App\DTO;

class AlbumDTO
{
    /** @var TrackDTO[] */
    private array $tracks = [];

    public function __construct(
        private string $name,
        private ?string $cover = null
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getCover(): ?string
    {
        return $this->cover;
    }

    public function setCover(?string $cover): void
    {
        $this->cover = $cover;
    }

    /** @return TrackDTO[] */
    public function getTracks(): array
    {
        return $this->tracks;
    }

    public function addTrack(TrackDTO $track): void
    {
        $this->tracks[] = $track;
    }
}