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
class CarListingControllerTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Controller\CarListingController|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockBuilder($this->buildAccessibleProxy(\Jaapp\JaappRentals\Controller\CarListingController::class))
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
    public function listActionFetchesAllCarListingsFromRepositoryAndAssignsThemToView(): void
    {
        $allCarListings = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->disableOriginalConstructor()
            ->getMock();

        $carListingRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\CarListingRepository::class)
            ->onlyMethods(['findAll'])
            ->disableOriginalConstructor()
            ->getMock();
        $carListingRepository->expects(self::once())->method('findAll')->will(self::returnValue($allCarListings));
        $this->subject->_set('carListingRepository', $carListingRepository);

        $view = $this->getMockBuilder(ViewInterface::class)->getMock();
        $view->expects(self::once())->method('assign')->with('carListings', $allCarListings);
        $this->subject->_set('view', $view);

        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function showActionAssignsTheGivenCarListingToView(): void
    {
        $carListing = new \Jaapp\JaappRentals\Domain\Model\CarListing();

        $view = $this->getMockBuilder(ViewInterface::class)->getMock();
        $this->subject->_set('view', $view);
        $view->expects(self::once())->method('assign')->with('carListing', $carListing);

        $this->subject->showAction($carListing);
    }
}
