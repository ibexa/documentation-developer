<?php

declare(strict_types=1);

namespace App\Command;

use Ibexa\Contracts\Core\Repository\PermissionResolver;
use Ibexa\Contracts\Core\Repository\UserService;
use Ibexa\Contracts\Core\Repository\Values\Content\Content;
use Ibexa\Contracts\CoreSearch\Values\Query\SortDirection;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\ContentDiscoveryQuery;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\ContentDiscoveryServiceInterface;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\ContentDiscoveryScope;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\ContentDiscoverySortField;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'doc:translations_hub:missing_search'
)]
final class MissingTranslationSearchCommand extends Command
{
    public function __construct(
        private readonly ContentDiscoveryServiceInterface $contentDiscoveryService,
        private readonly PermissionResolver $permissionResolver,
        private readonly UserService $userService
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('languageCode', InputArgument::REQUIRED, 'Target language code, for example ger-DE')
            ->addArgument('locationId', InputArgument::REQUIRED, 'ID of the location whose subtree to search')
            ->addArgument('user', InputArgument::OPTIONAL, 'Login of the user to check the content as', 'admin');
    }

    #[\Override]
    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $user = $this->userService->loadUserByLogin((string) $input->getArgument('user'));
        $this->permissionResolver->setCurrentUserReference($user);

        $languageCode = (string) $input->getArgument('languageCode');
        $locationId = (int) $input->getArgument('locationId');

        $missingTranslations = $this->contentDiscoveryService->findMissingTranslations(new ContentDiscoveryQuery(
            targetLanguageCode: $languageCode,
            scope: new ContentDiscoveryScope(
                sourceLocationId: $locationId,
                sourceLanguageCode: 'eng-GB',
                includeSubtree: true
            ),
            limit: 10,
            contentTypeIdentifier: 'article',
            searchQuery: 'launch',
            sortBy: ContentDiscoverySortField::NAME,
            sortDirection: SortDirection::ASC
        ));

        $output->writeln(sprintf('Articles about launch without a %s translation: %d', $languageCode, $missingTranslations->totalCount));
        foreach ($missingTranslations->searchHits as $searchHit) {
            $content = $searchHit->valueObject;
            if ($content instanceof Content) {
                $output->writeln(sprintf('- %s (ID %d)', $content->getName(), $content->getId()));
            }
        }

        return self::SUCCESS;
    }
}
