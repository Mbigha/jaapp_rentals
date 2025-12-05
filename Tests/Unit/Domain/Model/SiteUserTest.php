<?php
declare(strict_types=1);
namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

/**
 * Test case.
 */
class SiteUserTest extends \TYPO3\TestingFramework\Core\Unit\UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\SiteUser
     */
    protected $subject = null;

    protected function setUp()
    {
        parent::setUp();
        $this->subject = new \Jaapp\JaappRentals\Domain\Model\SiteUser();
    }

    protected function tearDown()
    {
        parent::tearDown();
    }

    /**
     * @test
     */
    public function getCarListingsReturnsInitialValueForCarListing()
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getCarListings()
        );
    }

    /**
     * @test
     */
    public function setCarListingsForObjectStorageContainingCarListingSetsCarListings()
    {
        $carListing = new \Jaapp\JaappRentals\Domain\Model\CarListing();
        $objectStorageHoldingExactlyOneCarListings = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneCarListings->attach($carListing);
        $this->subject->setCarListings($objectStorageHoldingExactlyOneCarListings);

        self::assertAttributeEquals(
            $objectStorageHoldingExactlyOneCarListings,
            'carListings',
            $this->subject
        );
    }

    /**
     * @test
     */
    public function addCarListingToObjectStorageHoldingCarListings()
    {
        $carListing = new \Jaapp\JaappRentals\Domain\Model\CarListing();
        $carListingsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->setMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $carListingsObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($carListing));
        $this->inject($this->subject, 'carListings', $carListingsObjectStorageMock);

        $this->subject->addCarListing($carListing);
    }

    /**
     * @test
     */
    public function removeCarListingFromObjectStorageHoldingCarListings()
    {
        $carListing = new \Jaapp\JaappRentals\Domain\Model\CarListing();
        $carListingsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->setMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $carListingsObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($carListing));
        $this->inject($this->subject, 'carListings', $carListingsObjectStorageMock);

        $this->subject->removeCarListing($carListing);
    }
}
