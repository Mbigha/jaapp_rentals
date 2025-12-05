<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Controller;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\CMS\Extbase\Mvc\View\ViewInterface;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class ReviewControllerTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Controller\ReviewController|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockBuilder($this->buildAccessibleProxy(\Jaapp\JaappRentals\Controller\ReviewController::class))
            ->onlyMethods(['redirect', 'forward', 'addFlashMessage'])
            ->disableOriginalConstructor()
            ->getMock();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    /**
     * @test
     */
    public function createActionAddsTheGivenReviewToReviewRepository(): void
    {
        $review = new \Jaapp\JaappRentals\Domain\Model\Review();

        $reviewRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\ReviewRepository::class)
            ->onlyMethods(['add'])
            ->disableOriginalConstructor()
            ->getMock();

        $reviewRepository->expects(self::once())->method('add')->with($review);
        $this->subject->_set('reviewRepository', $reviewRepository);

        $this->subject->createAction($review);
    }
}
