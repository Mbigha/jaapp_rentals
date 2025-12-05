<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class CarListingTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\CarListing|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->getAccessibleMock(
            \Jaapp\JaappRentals\Domain\Model\CarListing::class,
            ['dummy']
        );
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    /**
     * @test
     */
    public function getModelReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getModel()
        );
    }

    /**
     * @test
     */
    public function setModelForStringSetsModel(): void
    {
        $this->subject->setModel('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('model'));
    }

    /**
     * @test
     */
    public function getYearReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getYear()
        );
    }

    /**
     * @test
     */
    public function setYearForStringSetsYear(): void
    {
        $this->subject->setYear('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('year'));
    }

    /**
     * @test
     */
    public function getMakeReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getMake()
        );
    }

    /**
     * @test
     */
    public function setMakeForStringSetsMake(): void
    {
        $this->subject->setMake('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('make'));
    }

    /**
     * @test
     */
    public function getTransmissionReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getTransmission()
        );
    }

    /**
     * @test
     */
    public function setTransmissionForStringSetsTransmission(): void
    {
        $this->subject->setTransmission('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('transmission'));
    }

    /**
     * @test
     */
    public function getPricePerDayReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getPricePerDay()
        );
    }

    /**
     * @test
     */
    public function setPricePerDayForIntSetsPricePerDay(): void
    {
        $this->subject->setPricePerDay(12);

        self::assertEquals(12, $this->subject->_get('pricePerDay'));
    }

    /**
     * @test
     */
    public function getFuelTypeReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getFuelType()
        );
    }

    /**
     * @test
     */
    public function setFuelTypeForStringSetsFuelType(): void
    {
        $this->subject->setFuelType('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('fuelType'));
    }

    /**
     * @test
     */
    public function getStatusReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getStatus()
        );
    }

    /**
     * @test
     */
    public function setStatusForIntSetsStatus(): void
    {
        $this->subject->setStatus(12);

        self::assertEquals(12, $this->subject->_get('status'));
    }

    /**
     * @test
     */
    public function getRatingValueReturnsInitialValueForFloat(): void
    {
        self::assertSame(
            0.0,
            $this->subject->getRatingValue()
        );
    }

    /**
     * @test
     */
    public function setRatingValueForFloatSetsRatingValue(): void
    {
        $this->subject->setRatingValue(3.14159265);

        self::assertEquals(3.14159265, $this->subject->_get('ratingValue'));
    }

    /**
     * @test
     */
    public function getAddressReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getAddress()
        );
    }

    /**
     * @test
     */
    public function setAddressForStringSetsAddress(): void
    {
        $this->subject->setAddress('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('address'));
    }

    /**
     * @test
     */
    public function getLattitudeReturnsInitialValueForFloat(): void
    {
        self::assertSame(
            0.0,
            $this->subject->getLattitude()
        );
    }

    /**
     * @test
     */
    public function setLattitudeForFloatSetsLattitude(): void
    {
        $this->subject->setLattitude(3.14159265);

        self::assertEquals(3.14159265, $this->subject->_get('lattitude'));
    }

    /**
     * @test
     */
    public function getLongitudeReturnsInitialValueForFloat(): void
    {
        self::assertSame(
            0.0,
            $this->subject->getLongitude()
        );
    }

    /**
     * @test
     */
    public function setLongitudeForFloatSetsLongitude(): void
    {
        $this->subject->setLongitude(3.14159265);

        self::assertEquals(3.14159265, $this->subject->_get('longitude'));
    }

    /**
     * @test
     */
    public function getNumberOfTripsReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getNumberOfTrips()
        );
    }

    /**
     * @test
     */
    public function setNumberOfTripsForIntSetsNumberOfTrips(): void
    {
        $this->subject->setNumberOfTrips(12);

        self::assertEquals(12, $this->subject->_get('numberOfTrips'));
    }

    /**
     * @test
     */
    public function getCarDescriptionReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getCarDescription()
        );
    }

    /**
     * @test
     */
    public function setCarDescriptionForStringSetsCarDescription(): void
    {
        $this->subject->setCarDescription('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('carDescription'));
    }

    /**
     * @test
     */
    public function getGuestLocationDeliveryReturnsInitialValueForBool(): void
    {
        self::assertFalse($this->subject->getGuestLocationDelivery());
    }

    /**
     * @test
     */
    public function setGuestLocationDeliveryForBoolSetsGuestLocationDelivery(): void
    {
        $this->subject->setGuestLocationDelivery(true);

        self::assertEquals(true, $this->subject->_get('guestLocationDelivery'));
    }

    /**
     * @test
     */
    public function getPicturesReturnsInitialValueForFileReference(): void
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getPictures()
        );
    }

    /**
     * @test
     */
    public function setPicturesForFileReferenceSetsPictures(): void
    {
        $picture = new \TYPO3\CMS\Extbase\Domain\Model\FileReference();
        $objectStorageHoldingExactlyOnePictures = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOnePictures->attach($picture);
        $this->subject->setPictures($objectStorageHoldingExactlyOnePictures);

        self::assertEquals($objectStorageHoldingExactlyOnePictures, $this->subject->_get('pictures'));
    }

    /**
     * @test
     */
    public function addPictureToObjectStorageHoldingPictures(): void
    {
        $picture = new \TYPO3\CMS\Extbase\Domain\Model\FileReference();
        $picturesObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $picturesObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($picture));
        $this->subject->_set('pictures', $picturesObjectStorageMock);

        $this->subject->addPicture($picture);
    }

    /**
     * @test
     */
    public function removePictureFromObjectStorageHoldingPictures(): void
    {
        $picture = new \TYPO3\CMS\Extbase\Domain\Model\FileReference();
        $picturesObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $picturesObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($picture));
        $this->subject->_set('pictures', $picturesObjectStorageMock);

        $this->subject->removePicture($picture);
    }

    /**
     * @test
     */
    public function getInstantBookCarLocationReturnsInitialValueForBool(): void
    {
        self::assertFalse($this->subject->getInstantBookCarLocation());
    }

    /**
     * @test
     */
    public function setInstantBookCarLocationForBoolSetsInstantBookCarLocation(): void
    {
        $this->subject->setInstantBookCarLocation(true);

        self::assertEquals(true, $this->subject->_get('instantBookCarLocation'));
    }

    /**
     * @test
     */
    public function getInstantBookOtherLocationReturnsInitialValueForBool(): void
    {
        self::assertFalse($this->subject->getInstantBookOtherLocation());
    }

    /**
     * @test
     */
    public function setInstantBookOtherLocationForBoolSetsInstantBookOtherLocation(): void
    {
        $this->subject->setInstantBookOtherLocation(true);

        self::assertEquals(true, $this->subject->_get('instantBookOtherLocation'));
    }

    /**
     * @test
     */
    public function getInstantBookGuestLocationReturnsInitialValueForBool(): void
    {
        self::assertFalse($this->subject->getInstantBookGuestLocation());
    }

    /**
     * @test
     */
    public function setInstantBookGuestLocationForBoolSetsInstantBookGuestLocation(): void
    {
        $this->subject->setInstantBookGuestLocation(true);

        self::assertEquals(true, $this->subject->_get('instantBookGuestLocation'));
    }

    /**
     * @test
     */
    public function getDistanceFromChoosenLocationReturnsInitialValueForFloat(): void
    {
        self::assertSame(
            0.0,
            $this->subject->getDistanceFromChoosenLocation()
        );
    }

    /**
     * @test
     */
    public function setDistanceFromChoosenLocationForFloatSetsDistanceFromChoosenLocation(): void
    {
        $this->subject->setDistanceFromChoosenLocation(3.14159265);

        self::assertEquals(3.14159265, $this->subject->_get('distanceFromChoosenLocation'));
    }

    /**
     * @test
     */
    public function getAvailabilityReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getAvailability()
        );
    }

    /**
     * @test
     */
    public function setAvailabilityForIntSetsAvailability(): void
    {
        $this->subject->setAvailability(12);

        self::assertEquals(12, $this->subject->_get('availability'));
    }

    /**
     * @test
     */
    public function getAdditionalRentalRulesReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getAdditionalRentalRules()
        );
    }

    /**
     * @test
     */
    public function setAdditionalRentalRulesForStringSetsAdditionalRentalRules(): void
    {
        $this->subject->setAdditionalRentalRules('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('additionalRentalRules'));
    }

    /**
     * @test
     */
    public function getInstantBookingReturnsInitialValueForBool(): void
    {
        self::assertFalse($this->subject->getInstantBooking());
    }

    /**
     * @test
     */
    public function setInstantBookingForBoolSetsInstantBooking(): void
    {
        $this->subject->setInstantBooking(true);

        self::assertEquals(true, $this->subject->_get('instantBooking'));
    }

    /**
     * @test
     */
    public function getNumberOfSeatsReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getNumberOfSeats()
        );
    }

    /**
     * @test
     */
    public function setNumberOfSeatsForIntSetsNumberOfSeats(): void
    {
        $this->subject->setNumberOfSeats(12);

        self::assertEquals(12, $this->subject->_get('numberOfSeats'));
    }

    /**
     * @test
     */
    public function getFeaturesReturnsInitialValueForFeature(): void
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getFeatures()
        );
    }

    /**
     * @test
     */
    public function setFeaturesForObjectStorageContainingFeatureSetsFeatures(): void
    {
        $feature = new \Jaapp\JaappRentals\Domain\Model\Feature();
        $objectStorageHoldingExactlyOneFeatures = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneFeatures->attach($feature);
        $this->subject->setFeatures($objectStorageHoldingExactlyOneFeatures);

        self::assertEquals($objectStorageHoldingExactlyOneFeatures, $this->subject->_get('features'));
    }

    /**
     * @test
     */
    public function addFeatureToObjectStorageHoldingFeatures(): void
    {
        $feature = new \Jaapp\JaappRentals\Domain\Model\Feature();
        $featuresObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $featuresObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($feature));
        $this->subject->_set('features', $featuresObjectStorageMock);

        $this->subject->addFeature($feature);
    }

    /**
     * @test
     */
    public function removeFeatureFromObjectStorageHoldingFeatures(): void
    {
        $feature = new \Jaapp\JaappRentals\Domain\Model\Feature();
        $featuresObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $featuresObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($feature));
        $this->subject->_set('features', $featuresObjectStorageMock);

        $this->subject->removeFeature($feature);
    }

    /**
     * @test
     */
    public function getCategoryReturnsInitialValueForCategory(): void
    {
        self::assertEquals(
            null,
            $this->subject->getCategory()
        );
    }

    /**
     * @test
     */
    public function setCategoryForCategorySetsCategory(): void
    {
        $categoryFixture = new \Jaapp\JaappRentals\Domain\Model\Category();
        $this->subject->setCategory($categoryFixture);

        self::assertEquals($categoryFixture, $this->subject->_get('category'));
    }

    /**
     * @test
     */
    public function getAdditionalPickupDropoffLocationsReturnsInitialValueForPickupDropOffLocation(): void
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getAdditionalPickupDropoffLocations()
        );
    }

    /**
     * @test
     */
    public function setAdditionalPickupDropoffLocationsForObjectStorageContainingPickupDropOffLocationSetsAdditionalPickupDropoffLocations(): void
    {
        $additionalPickupDropoffLocation = new \Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation();
        $objectStorageHoldingExactlyOneAdditionalPickupDropoffLocations = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneAdditionalPickupDropoffLocations->attach($additionalPickupDropoffLocation);
        $this->subject->setAdditionalPickupDropoffLocations($objectStorageHoldingExactlyOneAdditionalPickupDropoffLocations);

        self::assertEquals($objectStorageHoldingExactlyOneAdditionalPickupDropoffLocations, $this->subject->_get('additionalPickupDropoffLocations'));
    }

    /**
     * @test
     */
    public function addAdditionalPickupDropoffLocationToObjectStorageHoldingAdditionalPickupDropoffLocations(): void
    {
        $additionalPickupDropoffLocation = new \Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation();
        $additionalPickupDropoffLocationsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $additionalPickupDropoffLocationsObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($additionalPickupDropoffLocation));
        $this->subject->_set('additionalPickupDropoffLocations', $additionalPickupDropoffLocationsObjectStorageMock);

        $this->subject->addAdditionalPickupDropoffLocation($additionalPickupDropoffLocation);
    }

    /**
     * @test
     */
    public function removeAdditionalPickupDropoffLocationFromObjectStorageHoldingAdditionalPickupDropoffLocations(): void
    {
        $additionalPickupDropoffLocation = new \Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation();
        $additionalPickupDropoffLocationsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $additionalPickupDropoffLocationsObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($additionalPickupDropoffLocation));
        $this->subject->_set('additionalPickupDropoffLocations', $additionalPickupDropoffLocationsObjectStorageMock);

        $this->subject->removeAdditionalPickupDropoffLocation($additionalPickupDropoffLocation);
    }

    /**
     * @test
     */
    public function getNotAvailableDatesReturnsInitialValueForNotAvailableDate(): void
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getNotAvailableDates()
        );
    }

    /**
     * @test
     */
    public function setNotAvailableDatesForObjectStorageContainingNotAvailableDateSetsNotAvailableDates(): void
    {
        $notAvailableDate = new \Jaapp\JaappRentals\Domain\Model\NotAvailableDate();
        $objectStorageHoldingExactlyOneNotAvailableDates = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneNotAvailableDates->attach($notAvailableDate);
        $this->subject->setNotAvailableDates($objectStorageHoldingExactlyOneNotAvailableDates);

        self::assertEquals($objectStorageHoldingExactlyOneNotAvailableDates, $this->subject->_get('notAvailableDates'));
    }

    /**
     * @test
     */
    public function addNotAvailableDateToObjectStorageHoldingNotAvailableDates(): void
    {
        $notAvailableDate = new \Jaapp\JaappRentals\Domain\Model\NotAvailableDate();
        $notAvailableDatesObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $notAvailableDatesObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($notAvailableDate));
        $this->subject->_set('notAvailableDates', $notAvailableDatesObjectStorageMock);

        $this->subject->addNotAvailableDate($notAvailableDate);
    }

    /**
     * @test
     */
    public function removeNotAvailableDateFromObjectStorageHoldingNotAvailableDates(): void
    {
        $notAvailableDate = new \Jaapp\JaappRentals\Domain\Model\NotAvailableDate();
        $notAvailableDatesObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $notAvailableDatesObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($notAvailableDate));
        $this->subject->_set('notAvailableDates', $notAvailableDatesObjectStorageMock);

        $this->subject->removeNotAvailableDate($notAvailableDate);
    }

    /**
     * @test
     */
    public function getColorReturnsInitialValueForVehicleColor(): void
    {
        self::assertEquals(
            null,
            $this->subject->getColor()
        );
    }

    /**
     * @test
     */
    public function setColorForVehicleColorSetsColor(): void
    {
        $colorFixture = new \Jaapp\JaappRentals\Domain\Model\VehicleColor();
        $this->subject->setColor($colorFixture);

        self::assertEquals($colorFixture, $this->subject->_get('color'));
    }

    /**
     * @test
     */
    public function getTypeReturnsInitialValueForVehicleType(): void
    {
        self::assertEquals(
            null,
            $this->subject->getType()
        );
    }

    /**
     * @test
     */
    public function setTypeForVehicleTypeSetsType(): void
    {
        $typeFixture = new \Jaapp\JaappRentals\Domain\Model\VehicleType();
        $this->subject->setType($typeFixture);

        self::assertEquals($typeFixture, $this->subject->_get('type'));
    }

    /**
     * @test
     */
    public function getReviewsReturnsInitialValueForReview(): void
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getReviews()
        );
    }

    /**
     * @test
     */
    public function setReviewsForObjectStorageContainingReviewSetsReviews(): void
    {
        $review = new \Jaapp\JaappRentals\Domain\Model\Review();
        $objectStorageHoldingExactlyOneReviews = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneReviews->attach($review);
        $this->subject->setReviews($objectStorageHoldingExactlyOneReviews);

        self::assertEquals($objectStorageHoldingExactlyOneReviews, $this->subject->_get('reviews'));
    }

    /**
     * @test
     */
    public function addReviewToObjectStorageHoldingReviews(): void
    {
        $review = new \Jaapp\JaappRentals\Domain\Model\Review();
        $reviewsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $reviewsObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($review));
        $this->subject->_set('reviews', $reviewsObjectStorageMock);

        $this->subject->addReview($review);
    }

    /**
     * @test
     */
    public function removeReviewFromObjectStorageHoldingReviews(): void
    {
        $review = new \Jaapp\JaappRentals\Domain\Model\Review();
        $reviewsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $reviewsObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($review));
        $this->subject->_set('reviews', $reviewsObjectStorageMock);

        $this->subject->removeReview($review);
    }

    /**
     * @test
     */
    public function getRentalConditionsReturnsInitialValueForRentalConditions(): void
    {
        $newObjectStorage = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        self::assertEquals(
            $newObjectStorage,
            $this->subject->getRentalConditions()
        );
    }

    /**
     * @test
     */
    public function setRentalConditionsForObjectStorageContainingRentalConditionsSetsRentalConditions(): void
    {
        $rentalCondition = new \Jaapp\JaappRentals\Domain\Model\RentalConditions();
        $objectStorageHoldingExactlyOneRentalConditions = new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $objectStorageHoldingExactlyOneRentalConditions->attach($rentalCondition);
        $this->subject->setRentalConditions($objectStorageHoldingExactlyOneRentalConditions);

        self::assertEquals($objectStorageHoldingExactlyOneRentalConditions, $this->subject->_get('rentalConditions'));
    }

    /**
     * @test
     */
    public function addRentalConditionToObjectStorageHoldingRentalConditions(): void
    {
        $rentalCondition = new \Jaapp\JaappRentals\Domain\Model\RentalConditions();
        $rentalConditionsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['attach'])
            ->disableOriginalConstructor()
            ->getMock();

        $rentalConditionsObjectStorageMock->expects(self::once())->method('attach')->with(self::equalTo($rentalCondition));
        $this->subject->_set('rentalConditions', $rentalConditionsObjectStorageMock);

        $this->subject->addRentalCondition($rentalCondition);
    }

    /**
     * @test
     */
    public function removeRentalConditionFromObjectStorageHoldingRentalConditions(): void
    {
        $rentalCondition = new \Jaapp\JaappRentals\Domain\Model\RentalConditions();
        $rentalConditionsObjectStorageMock = $this->getMockBuilder(\TYPO3\CMS\Extbase\Persistence\ObjectStorage::class)
            ->onlyMethods(['detach'])
            ->disableOriginalConstructor()
            ->getMock();

        $rentalConditionsObjectStorageMock->expects(self::once())->method('detach')->with(self::equalTo($rentalCondition));
        $this->subject->_set('rentalConditions', $rentalConditionsObjectStorageMock);

        $this->subject->removeRentalCondition($rentalCondition);
    }
}
