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
class OwnerControllerTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Controller\OwnerController|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $this->subject = $this->getMockBuilder($this->buildAccessibleProxy(\Jaapp\JaappRentals\Controller\OwnerController::class))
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
    public function showActionAssignsTheGivenOwnerToView(): void
    {
        $owner = new \Jaapp\JaappRentals\Domain\Model\Owner();

        $view = $this->getMockBuilder(ViewInterface::class)->getMock();
        $this->subject->_set('view', $view);
        $view->expects(self::once())->method('assign')->with('owner', $owner);

        $this->subject->showAction($owner);
    }

    /**
     * @test
     */
    public function createActionAddsTheGivenOwnerToOwnerRepository(): void
    {
        $owner = new \Jaapp\JaappRentals\Domain\Model\Owner();

        $ownerRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\OwnerRepository::class)
            ->onlyMethods(['add'])
            ->disableOriginalConstructor()
            ->getMock();

        $ownerRepository->expects(self::once())->method('add')->with($owner);
        $this->subject->_set('ownerRepository', $ownerRepository);

        $this->subject->createAction($owner);
    }

    /**
     * @test
     */
    public function createActionAddsTheGivenOwnerToOwnerRepository(): void
    {
        $owner = new \Jaapp\JaappRentals\Domain\Model\Owner();

        $ownerRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\OwnerRepository::class)
            ->onlyMethods(['add'])
            ->disableOriginalConstructor()
            ->getMock();

        $ownerRepository->expects(self::once())->method('add')->with($owner);
        $this->subject->_set('ownerRepository', $ownerRepository);

        $this->subject->createAction($owner);
    }

    /**
     * @test
     */
    public function createActionAddsTheGivenOwnerToOwnerRepository(): void
    {
        $owner = new \Jaapp\JaappRentals\Domain\Model\Owner();

        $ownerRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\OwnerRepository::class)
            ->onlyMethods(['add'])
            ->disableOriginalConstructor()
            ->getMock();

        $ownerRepository->expects(self::once())->method('add')->with($owner);
        $this->subject->_set('ownerRepository', $ownerRepository);

        $this->subject->createAction($owner);
    }
}
