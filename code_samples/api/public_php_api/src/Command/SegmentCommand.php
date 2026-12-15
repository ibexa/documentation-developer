<?php declare(strict_types=1);

namespace App\Command;

use Ibexa\Contracts\Core\Repository\PermissionResolver;
use Ibexa\Contracts\Core\Repository\UserService;
use Ibexa\Contracts\Segmentation\Query\Criterion\SegmentGroupCriterion;
use Ibexa\Contracts\Segmentation\Query\SegmentQuery;
use Ibexa\Contracts\Segmentation\SegmentationServiceInterface;
use Ibexa\Contracts\Segmentation\Value\SegmentCreateStruct;
use Ibexa\Contracts\Segmentation\Value\SegmentGroupCreateStruct;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'doc:segment'
)]
class SegmentCommand extends Command
{
    public function __construct(
        private readonly SegmentationServiceInterface $segmentationService,
        private readonly UserService $userService,
        private readonly PermissionResolver $permissionResolver
    ) {
        parent::__construct();
    }

    #[\Override]
    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $user = $this->userService->loadUserByLogin('admin');
        $this->permissionResolver->setCurrentUserReference($user);

        $segmentGroupCreateStruct = new SegmentGroupCreateStruct([
            'name' => 'Custom Group',
            'identifier' => 'custom_group',
            'createSegments' => [],
        ]);

        $newSegmentGroup = $this->segmentationService->createSegmentGroup($segmentGroupCreateStruct);

        $segmentCreateStruct = new SegmentCreateStruct([
            'name' => 'Segment 1',
            'identifier' => 'segment_1',
            'group' => $newSegmentGroup,
        ]);

        $newSegment = $this->segmentationService->createSegment($segmentCreateStruct);

        $segmentGroup = $this->segmentationService->loadSegmentGroupByIdentifier('custom_group');

        $segments = $this->segmentationService->loadSegmentsAssignedToGroup($segmentGroup);

        foreach ($segments as $segment) {
            $output->writeln('Segment identifier: ' . $segment->getIdentifier() . ', name: ' . $segment->getName());
        }

        $segment = $this->segmentationService->loadSegmentByIdentifier('segment_1');

        $this->segmentationService->assignUserToSegment($user, $segment);

        $output->writeln((
            $this->segmentationService->isUserAssignedToSegment($user, $segment)
            ? 'The user is assigned to the segment.'
            : 'The user is not assigned to the segment.'
        ));

        $result = $this->segmentationService->findSegments(
            new SegmentQuery(
                query: new SegmentGroupCriterion([$segmentGroup->getId()]),
                searchPhrase: 'segment'
            )
        );

        foreach ($result->segments as $segment) {
            $output->writeln('Found segment: ' . $segment->getName());
        }

        $this->segmentationService->removeSegmentGroup($segmentGroup);

        return self::SUCCESS;
    }
}
