<?php

declare(strict_types=1);

namespace App\Command;

use Ibexa\Contracts\Core\Repository\PermissionResolver;
use Ibexa\Contracts\Core\Repository\UserService;
use Ibexa\Contracts\CoreSearch\Values\Query\SortDirection;
use Ibexa\Contracts\TranslationsManagement\AutoTranslate\AutoTranslationReviewStatus;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\JobServiceInterface;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobItemQuery;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobQuery;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobSortField;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobStatus;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'doc:translations_hub:job_search'
)]
final class BulkTranslationJobSearchCommand extends Command
{
    public function __construct(
        private readonly JobServiceInterface $jobService,
        private readonly PermissionResolver $permissionResolver,
        private readonly UserService $userService
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('languageCode', InputArgument::REQUIRED, 'Target language code, for example ger-DE')
            ->addArgument('user', InputArgument::OPTIONAL, 'Login of the user to act as', 'admin');
    }

    #[\Override]
    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $user = $this->userService->loadUserByLogin((string) $input->getArgument('user'));
        $this->permissionResolver->setCurrentUserReference($user);

        $languageCode = (string) $input->getArgument('languageCode');

        $jobs = $this->jobService->findBulkTranslationJobs(new JobQuery(
            limit: 10,
            statuses: [JobStatus::STATUS_FOR_REVIEW, JobStatus::STATUS_COMPLETED],
            targetLanguageCodes: [$languageCode],
            search: 'launch',
            sortField: JobSortField::CREATED_AT,
            sortDirection: SortDirection::DESC,
            subtreePathStrings: ['/1/2/']
        ));

        foreach ($jobs as $job) {
            $output->writeln(sprintf(
                '#%d %s, created on %s',
                $job->id,
                $job->title ?? 'Untitled',
                $job->createdAt->format('Y-m-d')
            ));

            $articlesForReview = $this->jobService->findJobItems(new JobItemQuery(
                jobId: $job->id,
                reviewStatus: AutoTranslationReviewStatus::STATUS_FOR_REVIEW,
                targetLanguageCode: $languageCode,
                contentTypeIdentifier: 'article'
            ));
            $output->writeln(sprintf('  Articles waiting for review: %d', $articlesForReview->totalCount));
        }

        return self::SUCCESS;
    }
}
