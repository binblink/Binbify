<?php
namespace App\DTO;

class TrackDTO
{
    public function __construct(
        public string $title,
        public string $path,
        public string $encodedPath
    ) {}
}