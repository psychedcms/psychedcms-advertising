<?php

declare(strict_types=1);

namespace PsychedCms\Advertising\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Doctrine\ORM\EntityManagerInterface;
use PsychedCms\Advertising\Entity\AdCampaign;

/** @implements ProcessorInterface<AdCampaign, AdCampaign> */
final readonly class AdCampaignProcessor implements ProcessorInterface
{
    /** @param ProcessorInterface<object, object> $persistProcessor */
    public function __construct(
        private ProcessorInterface $persistProcessor,
        private EntityManagerInterface $entityManager,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        if ($data instanceof AdCampaign && $data->isActive()) {
            $qb = $this->entityManager->createQueryBuilder()
                ->update(AdCampaign::class, 'c')
                ->set('c.active', ':inactive')
                ->setParameter('inactive', false);

            if ($data->getId() !== null) {
                $qb->where('c.id != :currentId')
                    ->setParameter('currentId', $data->getId());
            }

            $qb->getQuery()->execute();
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}
