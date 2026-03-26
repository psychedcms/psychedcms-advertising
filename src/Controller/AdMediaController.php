<?php

declare(strict_types=1);

namespace PsychedCms\Advertising\Controller;

use League\Flysystem\FilesystemOperator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Ulid;

#[Route('/api/ads')]
class AdMediaController extends AbstractController
{
    public function __construct(
        private readonly FilesystemOperator $adsStorage,
        private readonly string $publicUrl,
    ) {}

    #[Route('/upload', name: 'api_ads_upload', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function upload(Request $request): JsonResponse
    {
        $file = $request->files->get('file');

        if ($file === null) {
            return new JsonResponse(['error' => 'No file uploaded'], Response::HTTP_BAD_REQUEST);
        }

        $extension = $file->guessExtension() ?? $file->getClientOriginalExtension();
        $filename = (new Ulid()) . '.' . $extension;
        $path = 'ads/' . $filename;

        $stream = \fopen($file->getPathname(), 'rb');
        if ($stream === false) {
            return new JsonResponse(['error' => 'Cannot read uploaded file'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $this->adsStorage->writeStream($path, $stream, [
            'ContentType' => $file->getMimeType(),
        ]);

        if (\is_resource($stream)) {
            \fclose($stream);
        }

        $url = \rtrim($this->publicUrl, '/') . '/' . $path;

        return $this->json([
            'url' => $url,
            'filename' => $filename,
            'contentUrl' => $url,
        ]);
    }
}
