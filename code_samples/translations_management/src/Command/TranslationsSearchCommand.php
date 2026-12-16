<?php

declare(strict_types=1);

namespace App\Command;

use DateTimeImmutable;
use Ibexa\Contracts\Core\Repository\PermissionResolver;
use Ibexa\Contracts\Core\Repository\UserService;
use Ibexa\Contracts\TranslationsManagement\Analytics\Query\Criterion as AnalyticsCriterion;
use Ibexa\Contracts\TranslationsManagement\Analytics\Query\TranslationBacklogQuery;
use Ibexa\Contracts\TranslationsManagement\Analytics\TranslationBacklogProviderInterface;
use Ibexa\Contracts\TranslationsManagement\Analytics\Values\TranslationBacklogAction;
use Ibexa\Contracts\TranslationsManagement\Analytics\Values\TranslationBacklogSortField;
use Ibexa\Contracts\TranslationsManagement\AutoTranslate\AutoTranslationReviewStatus;
use Ibexa\Contracts\TranslationsManagement\ReviewQueue\ReviewItemServiceInterface;
use Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\Criterion as ReviewCriterion;
use Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\ReviewItemQuery;
use Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\SortClause;
use Ibexa\Contracts\TranslationsManagement\ReviewQueue\Values\SortField;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'doc:translations_hub:search'
)]
final class TranslationsSearchCommand extends Command
{
    public function __construct(
        private readonly TranslationBacklogProviderInterface $backlogProvider,
        private readonly ReviewItemServiceInterface $reviewItemService,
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

        $backlog = $this->backlogProvider->getTranslationBacklog(
            new TranslationBacklogQuery(
                languageCodes: [$languageCode],
                filter: new AnalyticsCriterion\LogicalAnd(
                    new AnalyticsCriterion\SubtreeCriterion('/1/2/'),
                    new AnalyticsCriterion\ContentTypeCriterion('article', 'blog_post'),
                    new AnalyticsCriterion\BacklogActionCriterion(TranslationBacklogAction::Update)
                ),
                limit: 10,
                sortBy: TranslationBacklogSortField::Name
            )
        );
        $output->writeln(sprintf('Outdated %s translations of articles and blog posts:', $languageCode));
        foreach ($backlog as $backlogItem) {
            $output->writeln(sprintf(
                '- content ID %d, source published %d times since the translation',
                $backlogItem->contentId,
                $backlogItem->drift
            ));
        }

        $reviewItems = $this->reviewItemService->findReviewItems(
            new ReviewItemQuery(
                new ReviewCriterion\LogicalAnd(
                    new ReviewCriterion\ReviewStatusCriterion(AutoTranslationReviewStatus::STATUS_FOR_REVIEW),
                    new ReviewCriterion\TargetLanguageCriterion($languageCode),
                    new ReviewCriterion\LogicalOr(
                        new ReviewCriterion\NeverReviewedCriterion(),
                        new ReviewCriterion\NotApprovedLongerThanCriterion(new DateTimeImmutable('-7 days'))
                    )
                ),
                [
                    new SortClause(SortField::NAME),
                ],
                10
            )
        );
        $output->writeln(sprintf('%d %s translations wait for review:', $reviewItems->totalCount, $languageCode));
        foreach ($reviewItems as $reviewItem) {
            $output->writeln(sprintf(
                '- content ID %d, version %d, translated by %s',
                $reviewItem->contentId,
                $reviewItem->versionNo,
                $reviewItem->providerIdentifier ?? 'no provider'
            ));
        }

        return self::SUCCESS;
    }
}
