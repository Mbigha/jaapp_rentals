<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Model;

use TYPO3\CMS\Extbase\Annotation\Validate;

/***
 *
 * This file is part of the "Jaapp Rentals" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 *  (c) 2021
 *
 ***/

/**
 * ListingDemand
 */
class ListingDemand extends \TYPO3\CMS\Extbase\DomainObject\AbstractEntity
{

    /**
     * location
     *
     * @var string
     */
    protected $location = '';

    /**
     * pickupDate
     *
     * @var string
     */
    protected $pickupDate = '';

    /**
     * returnDate
     *
     * @var string
     */
    protected $returnDate = '';

    /**
     * longitude
     *
     * @var float
     */
    protected $longitude = 0.0;

    /**
     * latitude
     *
     * @var float
     */
    protected $latitude = 0.0;

    /**
     * make
     *
     * @var string
     */
    protected $make = '';

    /**
     * transmission
     *
     * @var string
     */
    protected $transmission = '';

    /**
     * year
     *
     * @var string
     */
    protected $year = '';

    /**
     * fuelType
     *
     * @var string
     */
    protected $fuelType = '';

    /**
     * color
     *
     * @var int
     */
    protected $color = 0;

    /**
     * vehicleType
     *
     * @var int
     */
    protected $vehicleType = 0;

    /**
     * pickupTime
     *
     * @var string
     */
    protected $pickupTime = '';

    /**
     * dropoffTime
     *
     * @var string
     */
    protected $dropoffTime = '';

    /**
     * sortBy
     *
     * @var string
     */
    protected $sortBy = '';

    /**
     * model
     *
     * @var string
     */
    protected $model = '';

    /**
     * Returns the location
     *
     * @return string $location
     */
    public function getLocation()
    {
        return $this->location;
    }

    /**
     * Sets the location
     *
     * @param string $location
     * @return void
     */
    public function setLocation($location)
    {
        $this->location = $location;
    }

    /**
     * Returns the pickupDate
     *
     * @return string $pickupDate
     */
    public function getPickupDate()
    {
        return $this->pickupDate;
    }

    /**
     * Sets the pickupDate
     *
     * @param string $pickupDate
     * @return void
     */
    public function setPickupDate($pickupDate)
    {
        $this->pickupDate = $pickupDate;
    }

    /**
     * Returns the returnDate
     *
     * @return string $returnDate
     */
    public function getReturnDate()
    {
        return $this->returnDate;
    }

    /**
     * Sets the returnDate
     *
     * @param string $returnDate
     * @return void
     */
    public function setReturnDate($returnDate)
    {
        $this->returnDate = $returnDate;
    }

    /**
     * Returns the longitude
     *
     * @return float $longitude
     */
    public function getLongitude()
    {
        return $this->longitude;
    }

    /**
     * Sets the longitude
     *
     * @param float $longitude
     * @return void
     */
    public function setLongitude($longitude)
    {
        $this->longitude = $longitude;
    }

    /**
     * Returns the latitude
     *
     * @return float $latitude
     */
    public function getLatitude()
    {
        return $this->latitude;
    }

    /**
     * Sets the latitude
     *
     * @param float $latitude
     * @return void
     */
    public function setLatitude($latitude)
    {
        $this->latitude = $latitude;
    }

    /**
     * Returns the make
     *
     * @return string $make
     */
    public function getMake()
    {
        return $this->make;
    }

    /**
     * Sets the make
     *
     * @param string $make
     * @return void
     */
    public function setMake($make)
    {
        $this->make = $make;
    }

    /**
     * Returns the transmission
     *
     * @return string $transmission
     */
    public function getTransmission()
    {
        return $this->transmission;
    }

    /**
     * Sets the transmission
     *
     * @param string $transmission
     * @return void
     */
    public function setTransmission($transmission)
    {
        $this->transmission = $transmission;
    }

    /**
     * Returns the year
     *
     * @return string $year
     */
    public function getYear()
    {
        return $this->year;
    }

    /**
     * Sets the year
     *
     * @param string $year
     * @return void
     */
    public function setYear($year)
    {
        $this->year = $year;
    }

    /**
     * Returns the fuelType
     *
     * @return string $fuelType
     */
    public function getFuelType()
    {
        return $this->fuelType;
    }

    /**
     * Sets the fuelType
     *
     * @param string $fuelType
     * @return void
     */
    public function setFuelType($fuelType)
    {
        $this->fuelType = $fuelType;
    }

    /**
     * Returns the color
     *
     * @return int $color
     */
    public function getColor()
    {
        return $this->color;
    }

    /**
     * Sets the color
     *
     * @param int $color
     * @return void
     */
    public function setColor($color)
    {
        $this->color = $color;
    }

    /**
     * Returns the vehicleType
     *
     * @return int $vehicleType
     */
    public function getVehicleType()
    {
        return $this->vehicleType;
    }

    /**
     * Sets the vehicleType
     *
     * @param int $vehicleType
     * @return void
     */
    public function setVehicleType($vehicleType)
    {
        $this->vehicleType = $vehicleType;
    }

    /**
     * Returns the pickupTime
     *
     * @return string $pickupTime
     */
    public function getPickupTime()
    {
        return $this->pickupTime;
    }

    /**
     * Sets the pickupTime
     *
     * @param string $pickupTime
     * @return void
     */
    public function setPickupTime($pickupTime)
    {
        $this->pickupTime = $pickupTime;
    }

    /**
     * Returns the dropoffTime
     *
     * @return string $dropoffTime
     */
    public function getDropoffTime()
    {
        return $this->dropoffTime;
    }

    /**
     * Sets the dropoffTime
     *
     * @param string $dropoffTime
     * @return void
     */
    public function setDropoffTime($dropoffTime)
    {
        $this->dropoffTime = $dropoffTime;
    }

    /**
     * Returns the sortBy
     *
     * @return string $sortBy
     */
    public function getSortBy()
    {
        return $this->sortBy;
    }

    /**
     * Sets the sortBy
     *
     * @param string $sortBy
     * @return void
     */
    public function setSortBy(string $sortBy)
    {
        $this->sortBy = $sortBy;
    }

    /**
     * Returns the model
     *
     * @return string $model
     */
    public function getModel()
    {
        return $this->model;
    }

    /**
     * Sets the model
     *
     * @param string $model
     * @return void
     */
    public function setModel(string $model)
    {
        $this->model = $model;
    }
}
