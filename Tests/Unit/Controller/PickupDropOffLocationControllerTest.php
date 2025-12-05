<?php
declare(strict_types=1);
namespace Jaapp\JaappRentals\Tests\Unit\Controller;

/**
 * Test case.
 */
class PickupDropOffLocationControllerTest extends \TYPO3\TestingFramework\Core\Unit\UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Controller\PickupDropOffLocationController
     */
    protected $subject = null;

    protected function setUp()
    {
        parent::setUp();
        $this->subject = $this->getMockBuilder(\Jaapp\JaappRentals\Controller\PickupDropOffLocationController::class)
            ->setMethods(['redirect', 'forward', 'addFlashMessage'])
            ->disableOriginalConstructor()
            ->getMock();
    }

    protected function tearDown()
    {
        parent::tearDown();
    }

    /**
     * @test
     */
    public function listActionFetchesAllPickupDropOffLocationsFromRepositoryAndAssignsThemToView()
    {

        $allPickupDropOffLocations = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->disableOriginalConstructor()
            ->getMock();

        $pickupDropOffLocationRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\PickupDropOffLocationRepository::class)
            ->setMethods(['findAll'])
            ->disableOriginalConstructor()
            ->getMock();
        $pickupDropOffLocationRepository->expects(self::once())->method('findAll')->will(self::returnValue($allPickupDropOffLocations));
        $this->inject($this->subject, 'pickupDropOffLocationRepository', $pickupDropOffLocationRepository);

        $view = $this->getMockBuilder(\TYPO3\CMS\Extbase\Mvc\View\ViewInterface::class)->getMock();
        $view->expects(self::once())->method('assign')->with('pickupDropOffLocations', $allPickupDropOffLocations);
        $this->inject($this->subject, 'view', $view);

        $this->subject->listAction();
    }

    /**
     * @test
     */
    public function deleteActionRemovesTheGivenPickupDropOffLocationFromPickupDropOffLocationRepository()
    {
        $pickupDropOffLocation = new \Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation();

        $pickupDropOffLocationRepository = $this->getMockBuilder(\Jaapp\JaappRentals\Domain\Repository\PickupDropOffLocationRepository::class)
            ->setMethods(['remove'])
            ->disableOriginalConstructor()
            ->getMock();

        $pickupDropOffLocationRepository->expects(self::once())->method('remove')->with($pickupDropOffLocation);
        $this->inject($this->subject, 'pickupDropOffLocationRepository', $pickupDropOffLocationRepository);

        $this->subject->deleteAction($pickupDropOffLocation);
    }
}
