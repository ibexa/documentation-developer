<?php declare(strict_types=1);

namespace App\Command;

use Ibexa\Contracts\Core\Repository\PermissionResolver;
use Ibexa\Contracts\Core\Repository\UserService;
use Ibexa\Contracts\CoreSearch\Values\Query\Criterion\FieldValueCriterion;
use Ibexa\Contracts\ProductCatalog\RegionServiceInterface;
use Ibexa\Contracts\ProductCatalog\Values\Region\Query\Criterion\RegionIdentifierCriterion;
use Ibexa\Contracts\ProductCatalog\Values\Region\RegionQuery;
use Ibexa\Contracts\ProductCatalog\VatServiceInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'doc:vat'
)]
final class VatCommand extends Command
{
    public function __construct(
        private readonly UserService $userService,
        private readonly PermissionResolver $permissionResolver,
        private readonly VatServiceInterface $vatService,
        private readonly RegionServiceInterface $regionService
    ) {
        parent::__construct();
    }

    public function configure(): void
    {
        $this
            ->setDefinition([
                new InputArgument('productCode', InputArgument::REQUIRED, 'Product code'),
            ]);
    }

    #[\Override]
    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $user = $this->userService->loadUserByLogin('admin');
        $this->permissionResolver->setCurrentUserReference($user);

        $regionQuery = new RegionQuery(
            new RegionIdentifierCriterion(['poland', 'germany'], FieldValueCriterion::COMPARISON_IN)
        );
        $regions = $this->regionService->findRegions($regionQuery);

        foreach ($regions as $foundRegion) {
            $output->writeln($foundRegion->getIdentifier());
        }

        $region = $this->regionService->getRegion('poland');

        $vatCategories = $this->vatService->getVatCategories($region);

        foreach ($vatCategories as $category) {
            $output->writeln($category->getIdentifier() . ': ' . $category->getVatValue());
        }

        $vatCategory = $this->vatService->getVatCategoryByIdentifier($region, 'reduced');

        $output->writeln((string) $vatCategory->getVatValue());

        return self::SUCCESS;
    }
}
