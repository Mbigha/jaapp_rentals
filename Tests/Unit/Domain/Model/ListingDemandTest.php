<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Tests\Unit\Domain\Model;

use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Test case
 */
class ListingDemandTest extends UnitTestCase
{
    /**
     * @var \Jaapp\JaappRentals\Domain\Model\ListingDemand|MockObject|AccessibleObjectInterface
     */
    protected $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->getAccessibleMock(
            \Jaapp\JaappRentals\Domain\Model\ListingDemand::class,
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
    public function getLocationReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getLocation()
        );
    }

    /**
     * @test
     */
    public function setLocationForStringSetsLocation(): void
    {
        $this->subject->setLocation('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('location'));
    }

    /**
     * @test
     */
    public function getPickupDateReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getPickupDate()
        );
    }

    /**
     * @test
     */
    public function setPickupDateForStringSetsPickupDate(): void
    {
        $this->subject->setPickupDate('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('pickupDate'));
    }

    /**
     * @test
     */
    public function getReturnDateReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getReturnDate()
        );
    }

    /**
     * @test
     */
    public function setReturnDateForStringSetsReturnDate(): void
    {
        $this->subject->setReturnDate('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('returnDate'));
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
    public function getLatitudeReturnsInitialValueForFloat(): void
    {
        self::assertSame(
            0.0,
            $this->subject->getLatitude()
        );
    }

    /**
     * @test
     */
    public function setLatitudeForFloatSetsLatitude(): void
    {
        $this->subject->setLatitude(3.14159265);

        self::assertEquals(3.14159265, $this->subject->_get('latitude'));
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
    public function getColorReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getColor()
        );
    }

    /**
     * @test
     */
    public function setColorForIntSetsColor(): void
    {
        $this->subject->setColor(12);

        self::assertEquals(12, $this->subject->_get('color'));
    }

    /**
     * @test
     */
    public function getVehicleTypeReturnsInitialValueForInt(): void
    {
        self::assertSame(
            0,
            $this->subject->getVehicleType()
        );
    }

    /**
     * @test
     */
    public function setVehicleTypeForIntSetsVehicleType(): void
    {
        $this->subject->setVehicleType(12);

        self::assertEquals(12, $this->subject->_get('vehicleType'));
    }

    /**
     * @test
     */
    public function getPickupTimeReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getPickupTime()
        );
    }

    /**
     * @test
     */
    public function setPickupTimeForStringSetsPickupTime(): void
    {
        $this->subject->setPickupTime('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('pickupTime'));
    }

    /**
     * @test
     */
    public function getDropoffTimeReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDropoffTime()
        );
    }

    /**
     * @test
     */
    public function setDropoffTimeForStringSetsDropoffTime(): void
    {
        $this->subject->setDropoffTime('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('dropoffTime'));
    }

    /**
     * @test
     */
    public function getSortByReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getSortBy()
        );
    }

    /**
     * @test
     */
    public function setSortByForStringSetsSortBy(): void
    {
        $this->subject->setSortBy('Conceived at T3CON10');

        self::assertEquals('Conceived at T3CON10', $this->subject->_get('sortBy'));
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
}
