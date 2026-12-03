<?php

declare(strict_types=1);

namespace App\Command;

use Ibexa\Contracts\Core\Repository\PermissionResolver;
use Ibexa\Contracts\Core\Repository\UserService;
use Ibexa\Contracts\TranslationsManagement\AutoTranslate\AutoTranslationReviewOperation;
use Ibexa\Contracts\TranslationsManagement\AutoTranslate\AutoTranslationReviewStatus;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\JobServiceInterface;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobItem;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobItemQuery;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobItemStatus;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobQuery;
use Ibexa\Contracts\TranslationsManagement\BulkTranslations\Values\JobStatus;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'doc:translations_hub:jobs'
)]
final class BulkTranslationJobsCommand extends Command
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
            ->addArgument('user', InputArgument::OPTIONAL, 'Login of the user to act as', 'admin')
            ->addOption('retry', null, InputOption::VALUE_NONE, 'Retry the failed items of finished jobs')
            ->addOption('approve', null, InputOption::VALUE_REQUIRED, 'ID of a job whose translations to approve');
    }

    #[\Override]
    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $user = $this->userService->loadUserByLogin((string) $input->getArgument('user'));
        $this->permissionResolver->setCurrentUserReference($user);

        $jobs = $this->jobService->findBulkTranslationJobs(new JobQuery(
            limit: 10,
            statuses: [JobStatus::STATUS_FOR_REVIEW, JobStatus::STATUS_FAILED]
        ));
        $output->writeln(sprintf('Jobs waiting for review or failed: %d', $jobs->totalCount));

        foreach ($jobs as $job) {
            $output->writeln(sprintf(
                '#%d %s (%s): %d of %d items translated, %d failed',
                $job->id,
                $job->title ?? 'Untitled',
                implode(', ', $job->targetLanguageCodes),
                $job->successfulItems,
                $job->totalItems,
                $job->failedItems
            ));

            $failedItems = $this->jobService->findJobItems(
                new JobItemQuery(jobId: $job->id, status: JobItemStatus::STATUS_FAILED)
            );
            foreach ($failedItems as $failedItem) {
                $output->writeln(sprintf('  Failed: %s (content ID %d)', $failedItem->contentName, $failedItem->contentId));
            }

            if ($input->getOption('retry') && $job->isRetryable()) {
                $this->jobService->retryBulkTranslationJob($job->id);
                $output->writeln('  Failed items queued for another translation attempt.');
            }
        }

        $jobToApprove = $input->getOption('approve');
        if ($jobToApprove !== null) {
            $itemsForReview = $this->jobService->findJobItems(new JobItemQuery(
                jobId: (int) $jobToApprove,
                limit: 100,
                reviewStatus: AutoTranslationReviewStatus::STATUS_FOR_REVIEW
            ));
            $jobItemIds = array_map(
                static fn (JobItem $jobItem): int => $jobItem->id,
                $itemsForReview->items
            );

            if ($jobItemIds !== []) {
                $this->jobService->reviewBulkTranslationJobItems(
                    $jobItemIds,
                    AutoTranslationReviewOperation::OPERATION_APPROVED
                );
            }
            $output->writeln(sprintf('Approved translations: %d', count($jobItemIds)));
        }

        return self::SUCCESS;
    }
}
