<?php

declare(strict_types=1);

namespace PsychedCms\Advertising\Controller;

use Doctrine\ORM\EntityManagerInterface;
use PsychedCms\Advertising\Entity\AdCampaign;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/ads')]
class ActiveAdController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {}

    #[Route('/active', name: 'api_ads_active', methods: ['GET'])]
    public function active(): JsonResponse
    {
        $campaign = $this->entityManager->getRepository(AdCampaign::class)
            ->findOneBy(['active' => true]);

        if ($campaign === null) {
            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }

        $now = new \DateTimeImmutable();

        if ($campaign->getStartDate() !== null && $campaign->getStartDate() > $now) {
            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }

        if ($campaign->getEndDate() !== null && $campaign->getEndDate() < $now) {
            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }

        return $this->json($this->formatCampaign($campaign));
    }

    #[Route('/campaigns', name: 'api_ads_campaigns', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function list(): JsonResponse
    {
        $campaigns = $this->entityManager->getRepository(AdCampaign::class)
            ->findAll();

        $result = [];
        foreach ($campaigns as $campaign) {
            $result[] = [
                'name' => $campaign->getName(),
                'slug' => $campaign->getSlug(),
                'active' => $campaign->isActive(),
            ];
        }

        return $this->json($result);
    }

    #[Route('/campaigns/{slug}', name: 'api_ads_campaign_by_slug', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function bySlug(string $slug): JsonResponse
    {
        $campaign = $this->entityManager->getRepository(AdCampaign::class)
            ->findOneBy(['slug' => $slug]);

        if ($campaign === null) {
            return new JsonResponse(['error' => 'Campaign not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json($this->formatCampaign($campaign));
    }

    /**
     * @return array{name: string, slug: string|null, placements: array<string, array<string, mixed>>}
     */
    private function formatCampaign(AdCampaign $campaign): array
    {
        $placements = [];

        // Site Skin
        $siteSkinImage = $campaign->getSiteSkinImage();
        if ($siteSkinImage !== null || $campaign->getSiteSkinBackgroundColor() !== null) {
            $imageUrl = null;
            if (\is_array($siteSkinImage)) {
                $imageUrl = $siteSkinImage['url'] ?? $siteSkinImage['filename'] ?? null;
            }
            $placements['site_skin'] = [
                'image' => $imageUrl,
                'backgroundColor' => $campaign->getSiteSkinBackgroundColor() ?? '#000000',
                'link' => $campaign->getSiteSkinLink(),
            ];
        }

        // Banner
        $bannerImage = $campaign->getBannerImage();
        if ($bannerImage !== null || $campaign->getBannerBackgroundColor() !== null) {
            $imageUrl = null;
            if (\is_array($bannerImage)) {
                $imageUrl = $bannerImage['url'] ?? $bannerImage['filename'] ?? null;
            }
            $placements['banner'] = [
                'image' => $imageUrl,
                'backgroundColor' => $campaign->getBannerBackgroundColor() ?? '#000000',
                'link' => $campaign->getBannerLink(),
            ];
        }

        // Sidebar
        $sidebarImage = $campaign->getSidebarImage();
        if ($sidebarImage !== null || $campaign->getSidebarBackgroundColor() !== null) {
            $imageUrl = null;
            if (\is_array($sidebarImage)) {
                $imageUrl = $sidebarImage['url'] ?? $sidebarImage['filename'] ?? null;
            }
            $placements['sidebar'] = [
                'image' => $imageUrl,
                'backgroundColor' => $campaign->getSidebarBackgroundColor() ?? '#000000',
                'link' => $campaign->getSidebarLink(),
            ];
        }

        return [
            'name' => $campaign->getName(),
            'slug' => $campaign->getSlug(),
            'placements' => $placements,
        ];
    }
}
