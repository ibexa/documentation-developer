<?php

declare(strict_types=1);

namespace App\Command;

use Ibexa\Contracts\Core\Repository\PermissionResolver;
use Ibexa\Contracts\Core\Repository\UserService;
use Ibexa\Contracts\Core\Repository\Values\Content\Content;
use Ibexa\Contracts\TranslationsManagement\Analytics\Query\TranslationCoverageQuery;
use Ibexa\Contracts\TranslationsManagement\Analytics\TranslationCoverageProviderInterface;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\ContentDiscoveryQuery;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\ContentDiscoveryServiceInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'doc:translations_hub:overview'
)]
final class TranslationsHubOverviewCommand extends Command
{
    public function __construct(
        private readonly TranslationCoverageProviderInterface $coverageProvider,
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

        $coverageList = $this->coverageProvider->getTranslationCoverage(
            new TranslationCoverageQuery(languageCodes: [$languageCode])
        );
        $coverage = $coverageList->getForLanguage($languageCode);
        if ($coverage !== null) {
            $output->writeln(sprintf(
                '%s: %d of %d content items translated (%.1f%%), %d missing, %d outdated',
                $coverage->languageCode,
                $coverage->translatedItems,
                $coverage->targetItems,
                $coverage->coverageRatio * 100,
                $coverage->missingItems,
                $coverage->staleItems
            ));
        }

        $missingTranslations = $this->contentDiscoveryService->findMissingTranslations(
            new ContentDiscoveryQuery(targetLanguageCode: $languageCode, limit: 10)
        );
        $output->writeln(sprintf('Content items without a %s translation: %d', $languageCode, $missingTranslations->totalCount));
        foreach ($missingTranslations->searchHits as $searchHit) {
            $content = $searchHit->valueObject;
            if ($content instanceof Content) {
                $output->writeln(sprintf('- %s (ID %d)', $content->getName(), $content->getId()));
            }
        }

        return self::SUCCESS;
    }
}
