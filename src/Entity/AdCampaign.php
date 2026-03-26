<?php

declare(strict_types=1);

namespace PsychedCms\Advertising\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use PsychedCms\Advertising\State\AdCampaignProcessor;
use PsychedCms\Core\Content\EntityInterface;
use PsychedCms\Core\Content\EntityTrait;
use PsychedCms\Media\Attribute\ImageField;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Serializer\Annotation\SerializedName;

#[ORM\Entity]
#[ORM\Table(name: 'ad_campaigns')]
#[ApiResource(
    shortName: 'AdCampaign',
    operations: [
        new GetCollection(),
        new Get(),
        new Post(security: 'is_granted("ROLE_ADMIN")', processor: AdCampaignProcessor::class),
        new Put(security: 'is_granted("ROLE_ADMIN")', processor: AdCampaignProcessor::class),
        new Patch(security: 'is_granted("ROLE_ADMIN")', processor: AdCampaignProcessor::class),
        new Delete(security: 'is_granted("ROLE_ADMIN")'),
    ],
    normalizationContext: ['groups' => ['ad_campaign:read', 'content:read']],
    denormalizationContext: ['groups' => ['ad_campaign:write', 'content:write']],
)]
class AdCampaign implements EntityInterface
{
    use EntityTrait;

    #[ORM\Column(length: 255)]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private string $name = '';

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?string $description = null;

    #[ORM\Column(type: 'boolean')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private bool $active = false;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    #[SerializedName('start_date')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?DateTimeImmutable $startDate = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    #[SerializedName('end_date')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?DateTimeImmutable $endDate = null;

    // ── Site Skin placement ─────────────────────────────────────────────

    /** @var array<string, mixed>|null */
    #[ORM\Column(type: 'json', nullable: true)]
    #[ImageField(label: 'Image', group: 'site_skin', storage: 'ads')]
    #[SerializedName('site_skin_image')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?array $siteSkinImage = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[SerializedName('site_skin_background_color')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?string $siteSkinBackgroundColor = null;

    #[ORM\Column(length: 500, nullable: true)]
    #[SerializedName('site_skin_link')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?string $siteSkinLink = null;

    // ── Banner placement ────────────────────────────────────────────────

    /** @var array<string, mixed>|null */
    #[ORM\Column(type: 'json', nullable: true)]
    #[ImageField(label: 'Image', group: 'banner', storage: 'ads')]
    #[SerializedName('banner_image')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?array $bannerImage = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[SerializedName('banner_background_color')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?string $bannerBackgroundColor = null;

    #[ORM\Column(length: 500, nullable: true)]
    #[SerializedName('banner_link')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?string $bannerLink = null;

    // ── Sidebar placement ───────────────────────────────────────────────

    /** @var array<string, mixed>|null */
    #[ORM\Column(type: 'json', nullable: true)]
    #[ImageField(label: 'Image', group: 'sidebar', storage: 'ads')]
    #[SerializedName('sidebar_image')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?array $sidebarImage = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[SerializedName('sidebar_background_color')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?string $sidebarBackgroundColor = null;

    #[ORM\Column(length: 500, nullable: true)]
    #[SerializedName('sidebar_link')]
    #[Groups(['ad_campaign:read', 'ad_campaign:write'])]
    private ?string $sidebarLink = null;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): static
    {
        $this->active = $active;
        return $this;
    }

    public function getStartDate(): ?DateTimeImmutable
    {
        return $this->startDate;
    }

    public function setStartDate(?DateTimeImmutable $startDate): static
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function getEndDate(): ?DateTimeImmutable
    {
        return $this->endDate;
    }

    public function setEndDate(?DateTimeImmutable $endDate): static
    {
        $this->endDate = $endDate;
        return $this;
    }

    // ── Site Skin accessors ─────────────────────────────────────────────

    /** @return array<string, mixed>|null */
    public function getSiteSkinImage(): ?array
    {
        return $this->siteSkinImage;
    }

    /** @param array<string, mixed>|null $siteSkinImage */
    public function setSiteSkinImage(?array $siteSkinImage): static
    {
        $this->siteSkinImage = $siteSkinImage;
        return $this;
    }

    public function getSiteSkinBackgroundColor(): ?string
    {
        return $this->siteSkinBackgroundColor;
    }

    public function setSiteSkinBackgroundColor(?string $siteSkinBackgroundColor): static
    {
        $this->siteSkinBackgroundColor = $siteSkinBackgroundColor;
        return $this;
    }

    public function getSiteSkinLink(): ?string
    {
        return $this->siteSkinLink;
    }

    public function setSiteSkinLink(?string $siteSkinLink): static
    {
        $this->siteSkinLink = $siteSkinLink;
        return $this;
    }

    // ── Banner accessors ────────────────────────────────────────────────

    /** @return array<string, mixed>|null */
    public function getBannerImage(): ?array
    {
        return $this->bannerImage;
    }

    /** @param array<string, mixed>|null $bannerImage */
    public function setBannerImage(?array $bannerImage): static
    {
        $this->bannerImage = $bannerImage;
        return $this;
    }

    public function getBannerBackgroundColor(): ?string
    {
        return $this->bannerBackgroundColor;
    }

    public function setBannerBackgroundColor(?string $bannerBackgroundColor): static
    {
        $this->bannerBackgroundColor = $bannerBackgroundColor;
        return $this;
    }

    public function getBannerLink(): ?string
    {
        return $this->bannerLink;
    }

    public function setBannerLink(?string $bannerLink): static
    {
        $this->bannerLink = $bannerLink;
        return $this;
    }

    // ── Sidebar accessors ───────────────────────────────────────────────

    /** @return array<string, mixed>|null */
    public function getSidebarImage(): ?array
    {
        return $this->sidebarImage;
    }

    /** @param array<string, mixed>|null $sidebarImage */
    public function setSidebarImage(?array $sidebarImage): static
    {
        $this->sidebarImage = $sidebarImage;
        return $this;
    }

    public function getSidebarBackgroundColor(): ?string
    {
        return $this->sidebarBackgroundColor;
    }

    public function setSidebarBackgroundColor(?string $sidebarBackgroundColor): static
    {
        $this->sidebarBackgroundColor = $sidebarBackgroundColor;
        return $this;
    }

    public function getSidebarLink(): ?string
    {
        return $this->sidebarLink;
    }

    public function setSidebarLink(?string $sidebarLink): static
    {
        $this->sidebarLink = $sidebarLink;
        return $this;
    }
}
