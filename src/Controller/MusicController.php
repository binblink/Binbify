<?php

namespace App\Controller;

use App\Service\MusicScanner;
use App\Service\MusicLibraryBuilder;
use App\Service\MusicLibraryCache;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

class MusicController extends AbstractController
{
    #[Route('/music', name: 'music_list')]
    public function index(
        MusicScanner $scanner,
        MusicLibraryBuilder $builder,
        MusicLibraryCache $cache
    ): JsonResponse {
        $data = $this->getLibraryData($scanner, $builder, $cache);
        return $this->json($data);
    }

    #[Route('/music/cache/clear', name: 'music_cache_clear')]
    public function clearCache(MusicLibraryCache $cache): JsonResponse
    {
        $cache->clear();
        return $this->json(['status' => 'cache cleared']);
    }

    #[Route('/library', name: 'music_library')]
    public function library(
        MusicScanner $scanner,
        MusicLibraryBuilder $builder,
        MusicLibraryCache $cache
    ): Response {
        $data = $this->getLibraryData($scanner, $builder, $cache);

        return $this->render('music/library.html.twig', [
            'artists' => $data
        ]);
    }

    #[Route('/library/{artistName}/{albumName}', name: 'music_album', requirements: ['artistName' => '.+', 'albumName' => '.+'])]
    public function album(
        string $artistName,
        string $albumName,
        MusicScanner $scanner,
        MusicLibraryBuilder $builder,
        MusicLibraryCache $cache
    ): Response {
        $data = $this->getLibraryData($scanner, $builder, $cache);

        $artist = array_values(array_filter($data, fn($a) => $a['name'] === $artistName))[0] ?? null;

        if (!$artist) {
            throw $this->createNotFoundException();
        }

        $album = array_values(array_filter($artist['albums'], fn($a) => $a['name'] === $albumName))[0] ?? null;

        if (!$album) {
            throw $this->createNotFoundException();
        }

        return $this->render('music/album.html.twig', [
            'artist' => $artist,
            'album' => $album
        ]);
    }

    #[Route('/library/{artistName}', name: 'music_artist', requirements: ['artistName' => '.+'])]
    public function artist(
        string $artistName,
        MusicScanner $scanner,
        MusicLibraryBuilder $builder,
        MusicLibraryCache $cache
    ): Response {
        $data = $this->getLibraryData($scanner, $builder, $cache);

        $artist = array_values(array_filter($data, fn($a) => $a['name'] === $artistName))[0] ?? null;

        if (!$artist) {
            throw $this->createNotFoundException();
        }

        return $this->render('music/artist.html.twig', [
            'artist' => $artist
        ]);
    }

    #[Route('/music/file/{encoded}', name: 'music_file', requirements: ['encoded' => '.+'])]
    public function play(string $encoded): Response
    {
        $path = base64_decode($encoded);

        if (!str_starts_with($path, '/musique')) {
            throw $this->createAccessDeniedException();
        }

        return $this->file($path);
    }

    #[Route('/stream_audio/{encodedPath}', name: 'stream_audio', requirements: ['encodedPath' => '.+'])]
    public function streamAudio(string $encodedPath): Response
    {
        $path = base64_decode($encodedPath);

        if (!file_exists($path)) {
            throw $this->createNotFoundException('File not found');
        }

        return $this->file($path, null, ResponseHeaderBag::DISPOSITION_INLINE);
    }

    #[Route('/covers/{file}', name: 'cover', requirements: ['file' => '.+'])]
    public function cover(string $file): Response
    {
        $path = '/app/var/covers/' . $file;

        if (!file_exists($path)) {
            throw $this->createNotFoundException();
        }

        return $this->file($path, null, ResponseHeaderBag::DISPOSITION_INLINE);
    }

    private function getLibraryData(MusicScanner $scanner, MusicLibraryBuilder $builder, MusicLibraryCache $cache): array
    {
        if ($cache->has()) {
            return $cache->get();
        }

        $files = $scanner->scan();
        $artists = $builder->build($files);

        $data = array_map(function ($artist) {
            return [
                'name' => $artist->name,
                'albums' => array_map(function ($album) {
                    return [
                        'name' => $album->getName(),
                        'cover' => $album->getCover(),
                        'tracks' => array_map(fn($track) => [
                            'title' => $track->title,
                            'path' => $track->path,
                            'encodedPath' => $track->encodedPath,
                        ], $album->getTracks())
                    ];
                }, $artist->albums)
            ];
        }, $artists);

        $cache->set($data);

        return $data;
    }
}