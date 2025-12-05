<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Model;

use TYPO3\CMS\Extbase\Annotation\Validate;
use TYPO3\CMS\Extbase\Annotation;
use Jaapp\JaappRentals\Domain\Model\Owner;

/***
 *
 * This file is part of the "Jaapp Rentals" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 *  (c) 2020
 *
 ***/

/**
 * CarListing
 */
class CarListing extends \TYPO3\CMS\Extbase\DomainObject\AbstractEntity
{

    /**
     * Listing Owner
     *
     * @var Owner
     */
    protected $owner = null;

    /**
     * model
     *
     * @var string
     * @Validate("NotEmpty")
     */
    protected $model = '';

    /**
     * year
     *
     * @var string
     * @Validate("NotEmpty")
     */
    protected $year = '';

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
     * @Validate("NotEmpty")
     */
    protected $transmission = '';

    /**
     * pricePerDay
     *
     * @var int
     * @Validate("NotEmpty")
     */
    protected $pricePerDay = 0;

    /**
     * fuelType
     *
     * @var string
     * @Validate("NotEmpty")
     */
    protected $fuelType = '';

    /**
     * status
     *
     * @var int
     */
    protected $status = '';

    /**
     * ratingValue
     *
     * @var float
     */
    protected $ratingValue = 0.0;

    /**
     * address
     *
     * @var string
     * @Validate("NotEmpty")
     */
    protected $address = '';

    /**
     * lattitude
     *
     * @var float
     */
    protected $lattitude = 0.0;

    /**
     * longitude
     *
     * @var float
     */
    protected $longitude = 0.0;

    /**
     * numberOfTrips
     *
     * @var int
     */
    protected $numberOfTrips = 0;

    /**
     * carDescription
     *
     * @var string
     */
    protected $carDescription = '';

    /**
     * guestLocationDelivery
     *
     * @var bool
     */
    protected $guestLocationDelivery = false;

    /**
     * pictures
     *
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\TYPO3\CMS\Extbase\Domain\Model\FileReference>
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $pictures = null;

    /**
     * instantBookCarLocation
     *
     * @var bool
     */
    protected $instantBookCarLocation = false;

    /**
     * instantBookOtherLocation
     *
     * @var bool
     */
    protected $instantBookOtherLocation = false;

    /**
     * instantBookGuestLocation
     *
     * @var bool
     */
    protected $instantBookGuestLocation = false;

    /**
     * distanceFromChoosenLocation
     *
     * @var float
     */
    protected $distanceFromChoosenLocation = 0.0;

    /**
     * availability
     *
     * @var int
     */
    protected $availability = 0;

    /**
     * additionalRentalRules
     *
     * @var string
     */
    protected $additionalRentalRules = '';

    /**
     * instantBooking
     *
     * @var bool
     */
    protected $instantBooking = false;

    /**
     * numberOfSeats
     *
     * @var int
     */
    protected $numberOfSeats = 0;

    /**
     * features
     *
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Feature>
     * @Validate("NotEmpty")
     */
    protected $features = null;

    /**
     * category
     *
     * @var \Jaapp\JaappRentals\Domain\Model\Category
     */
    protected $category = null;

    /**
     * additionalPickupDropoffLocations
     *
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation>
     */
    protected $additionalPickupDropoffLocations = null;

    /**
     * notAvailableDates
     *
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\NotAvailableDate>
     */
    protected $notAvailableDates = null;

    /**
     * color
     *
     * @var \Jaapp\JaappRentals\Domain\Model\VehicleColor
     */
    protected $color = null;

    /**
     * type
     *
     * @var \Jaapp\JaappRentals\Domain\Model\VehicleType
     */
    protected $type = null;

    /**
     * reviews
     *
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Review>
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $reviews = null;

    /**
     * rentalConditions
     *
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\RentalConditions>
     */
    protected $rentalConditions = null;

    /**
     * __construct
     */
    public function __construct()
    {

        //Do not remove the next line: It would break the functionality
        $this->initializeObject();
    }

    /**
     * Initializes all ObjectStorage properties when model is reconstructed from DB (where __construct is not called)
     * Do not modify this method!
     * It will be rewritten on each save in the extension builder
     * You may modify the constructor of this class instead
     *
     * @return void
     */
    public function initializeObject()
    {
        $this->pictures = $this->pictures ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $this->features = $this->features ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $this->additionalPickupDropoffLocations = $this->additionalPickupDropoffLocations ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $this->notAvailableDates = $this->notAvailableDates ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $this->reviews = $this->reviews ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $this->rentalConditions = $this->rentalConditions ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
    }

    /**
     * Returns the owner
     *
     * @return Owner
     */
    public function getOwner()
    {
        return $this->owner;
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
    public function setModel($model)
    {
        $this->model = $model;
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
     * Returns the ratingValue
     *
     * @return float $ratingValue
     */
    public function getRatingValue()
    {
        return $this->ratingValue;
    }

    /**
     * Sets the ratingValue
     *
     * @param float $ratingValue
     * @return void
     */
    public function setRatingValue($ratingValue)
    {
        $this->ratingValue = $ratingValue;
    }

    /**
     * Returns the address
     *
     * @return string $address
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * Sets the address
     *
     * @param string $address
     * @return void
     */
    public function setAddress($address)
    {
        $this->address = $address;
    }

    /**
     * Returns the lattitude
     *
     * @return float $lattitude
     */
    public function getLattitude()
    {
        return $this->lattitude;
    }

    /**
     * Sets the lattitude
     *
     * @param float $lattitude
     * @return void
     */
    public function setLattitude($lattitude)
    {
        $this->lattitude = $lattitude;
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
     * Returns the numberOfTrips
     *
     * @return int $numberOfTrips
     */
    public function getNumberOfTrips()
    {
        return $this->numberOfTrips;
    }

    /**
     * Sets the numberOfTrips
     *
     * @param int $numberOfTrips
     * @return void
     */
    public function setNumberOfTrips($numberOfTrips)
    {
        $this->numberOfTrips = $numberOfTrips;
    }

    /**
     * Returns the carDescription
     *
     * @return string $carDescription
     */
    public function getCarDescription()
    {
        return $this->carDescription;
    }

    /**
     * Sets the carDescription
     *
     * @param string $carDescription
     * @return void
     */
    public function setCarDescription($carDescription)
    {
        $this->carDescription = $carDescription;
    }

    /**
     * Returns the guestLocationDelivery
     *
     * @return bool $guestLocationDelivery
     */
    public function getGuestLocationDelivery()
    {
        return $this->guestLocationDelivery;
    }

    /**
     * Sets the guestLocationDelivery
     *
     * @param bool $guestLocationDelivery
     * @return void
     */
    public function setGuestLocationDelivery($guestLocationDelivery)
    {
        $this->guestLocationDelivery = $guestLocationDelivery;
    }

    /**
     * Returns the boolean state of guestLocationDelivery
     *
     * @return bool
     */
    public function isGuestLocationDelivery()
    {
        return $this->guestLocationDelivery;
    }

    /**
     * Adds a FileReference
     *
     * @param \TYPO3\CMS\Extbase\Domain\Model\FileReference $picture
     * @return void
     */
    public function addPicture(\TYPO3\CMS\Extbase\Domain\Model\FileReference $picture)
    {
        $this->pictures->attach($picture);
    }

    /**
     * Removes a FileReference
     *
     * @param \TYPO3\CMS\Extbase\Domain\Model\FileReference $pictureToRemove The FileReference to be removed
     * @return void
     */
    public function removePicture(\TYPO3\CMS\Extbase\Domain\Model\FileReference $pictureToRemove)
    {
        $this->pictures->detach($pictureToRemove);
    }

    /**
     * Returns the pictures
     *
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\TYPO3\CMS\Extbase\Domain\Model\FileReference> $pictures
     */
    public function getPictures()
    {
        return $this->pictures;
    }

    /**
     * Sets the pictures
     *
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\TYPO3\CMS\Extbase\Domain\Model\FileReference> $pictures
     * @return void
     */
    public function setPictures(\TYPO3\CMS\Extbase\Persistence\ObjectStorage $pictures)
    {
        $this->pictures = $pictures;
    }

    /**
     * Returns the instantBookCarLocation
     *
     * @return bool $instantBookCarLocation
     */
    public function getInstantBookCarLocation()
    {
        return $this->instantBookCarLocation;
    }

    /**
     * Sets the instantBookCarLocation
     *
     * @param bool $instantBookCarLocation
     * @return void
     */
    public function setInstantBookCarLocation($instantBookCarLocation)
    {
        $this->instantBookCarLocation = $instantBookCarLocation;
    }

    /**
     * Returns the boolean state of instantBookCarLocation
     *
     * @return bool
     */
    public function isInstantBookCarLocation()
    {
        return $this->instantBookCarLocation;
    }

    /**
     * Returns the instantBookOtherLocation
     *
     * @return bool $instantBookOtherLocation
     */
    public function getInstantBookOtherLocation()
    {
        return $this->instantBookOtherLocation;
    }

    /**
     * Sets the instantBookOtherLocation
     *
     * @param bool $instantBookOtherLocation
     * @return void
     */
    public function setInstantBookOtherLocation($instantBookOtherLocation)
    {
        $this->instantBookOtherLocation = $instantBookOtherLocation;
    }

    /**
     * Returns the boolean state of instantBookOtherLocation
     *
     * @return bool
     */
    public function isInstantBookOtherLocation()
    {
        return $this->instantBookOtherLocation;
    }

    /**
     * Returns the instantBookGuestLocation
     *
     * @return bool $instantBookGuestLocation
     */
    public function getInstantBookGuestLocation()
    {
        return $this->instantBookGuestLocation;
    }

    /**
     * Sets the instantBookGuestLocation
     *
     * @param bool $instantBookGuestLocation
     * @return void
     */
    public function setInstantBookGuestLocation($instantBookGuestLocation)
    {
        $this->instantBookGuestLocation = $instantBookGuestLocation;
    }

    /**
     * Returns the boolean state of instantBookGuestLocation
     *
     * @return bool
     */
    public function isInstantBookGuestLocation()
    {
        return $this->instantBookGuestLocation;
    }

    /**
     * Adds a Features
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Feature $feature
     * @return void
     */
    public function addFeature(\Jaapp\JaappRentals\Domain\Model\Feature $feature)
    {
        $this->features->attach($feature);
    }

    /**
     * Removes a Features
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Feature $featureToRemove The Feature to be removed
     * @return void
     */
    public function removeFeature(\Jaapp\JaappRentals\Domain\Model\Feature $featureToRemove)
    {
        $this->features->detach($featureToRemove);
    }

    /**
     * Returns the features
     *
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Feature> features
     */
    public function getFeatures()
    {
        return $this->features;
    }

    /**
     * Sets the features
     *
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Feature> $features
     * @return void
     */
    public function setFeatures(\TYPO3\CMS\Extbase\Persistence\ObjectStorage $features)
    {
        $this->features = $features;
    }

    /**
     * Returns the category
     *
     * @return \Jaapp\JaappRentals\Domain\Model\Category $category
     */
    public function getCategory()
    {
        return $this->category;
    }

    /**
     * Sets the category
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Category $category
     * @return void
     */
    public function setCategory(\Jaapp\JaappRentals\Domain\Model\Category $category)
    {
        $this->category = $category;
    }

    /**
     * Adds a PickupDropOffLocation
     *
     * @param \Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation $additionalPickupDropoffLocation
     * @return void
     */
    public function addAdditionalPickupDropoffLocation(\Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation $additionalPickupDropoffLocation)
    {
        $this->additionalPickupDropoffLocations->attach($additionalPickupDropoffLocation);
    }

    /**
     * Removes a PickupDropOffLocation
     *
     * @param \Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation $additionalPickupDropoffLocationToRemove The PickupDropOffLocation to be removed
     * @return void
     */
    public function removeAdditionalPickupDropoffLocation(\Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation $additionalPickupDropoffLocationToRemove)
    {
        $this->additionalPickupDropoffLocations->detach($additionalPickupDropoffLocationToRemove);
    }

    /**
     * Returns the additionalPickupDropoffLocations
     *
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation> $additionalPickupDropoffLocations
     */
    public function getAdditionalPickupDropoffLocations()
    {
        return $this->additionalPickupDropoffLocations;
    }

    /**
     * Sets the additionalPickupDropoffLocations
     *
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation> $additionalPickupDropoffLocations
     * @return void
     */
    public function setAdditionalPickupDropoffLocations(\TYPO3\CMS\Extbase\Persistence\ObjectStorage $additionalPickupDropoffLocations)
    {
        $this->additionalPickupDropoffLocations = $additionalPickupDropoffLocations;
    }

    /**
     * Adds a Day
     *
     * @param \Jaapp\JaappRentals\Domain\Model\NotAvailableDate $notAvailableDate
     * @return void
     */
    public function addNotAvailableDate(\Jaapp\JaappRentals\Domain\Model\NotAvailableDate $notAvailableDate)
    {
        $this->notAvailableDates->attach($notAvailableDate);
    }

    /**
     * Removes a Day
     *
     * @param \Jaapp\JaappRentals\Domain\Model\NotAvailableDate $notAvailableDateToRemove The NotAvailableDate to be removed
     * @return void
     */
    public function removeNotAvailableDate(\Jaapp\JaappRentals\Domain\Model\NotAvailableDate $notAvailableDateToRemove)
    {
        $this->notAvailableDates->detach($notAvailableDateToRemove);
    }

    /**
     * Returns the notAvailableDates
     *
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\NotAvailableDate> notAvailableDates
     */
    public function getNotAvailableDates()
    {
        return $this->notAvailableDates;
    }

    /**
     * Sets the notAvailableDates
     *
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\NotAvailableDate> $notAvailableDates
     * @return void
     */
    public function setNotAvailableDates(\TYPO3\CMS\Extbase\Persistence\ObjectStorage $notAvailableDates)
    {
        $this->notAvailableDates = $notAvailableDates;
    }

    /**
     * Returns the distanceFromChoosenLocation
     *
     * @return float $distanceFromChoosenLocation
     */
    public function getDistanceFromChoosenLocation()
    {
        return $this->distanceFromChoosenLocation;
    }

    /**
     * Sets the distanceFromChoosenLocation
     *
     * @param float $distanceFromChoosenLocation
     * @return void
     */
    public function setDistanceFromChoosenLocation($distanceFromChoosenLocation)
    {
        $this->distanceFromChoosenLocation = $distanceFromChoosenLocation;
    }

    /**
     * Returns the status
     *
     * @return int status
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Sets the status
     *
     * @param string $status
     * @return void
     */
    public function setStatus($status)
    {
        $this->status = $status;
    }

    /**
     * Returns the color
     *
     * @return \Jaapp\JaappRentals\Domain\Model\VehicleColor $color
     */
    public function getColor()
    {
        return $this->color;
    }

    /**
     * Sets the color
     *
     * @param \Jaapp\JaappRentals\Domain\Model\VehicleColor $color
     * @return void
     */
    public function setColor(\Jaapp\JaappRentals\Domain\Model\VehicleColor $color)
    {
        $this->color = $color;
    }

    /**
     * Returns the type
     *
     * @return \Jaapp\JaappRentals\Domain\Model\VehicleType $type
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Sets the type
     *
     * @param \Jaapp\JaappRentals\Domain\Model\VehicleType $type
     * @return void
     */
    public function setType(\Jaapp\JaappRentals\Domain\Model\VehicleType $type)
    {
        $this->type = $type;
    }

    /**
     * Adds a Review
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Review $review
     * @return void
     */
    public function addReview(\Jaapp\JaappRentals\Domain\Model\Review $review)
    {
        $this->reviews->attach($review);
    }

    /**
     * Removes a Review
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Review $reviewToRemove The Review to be removed
     * @return void
     */
    public function removeReview(\Jaapp\JaappRentals\Domain\Model\Review $reviewToRemove)
    {
        $this->reviews->detach($reviewToRemove);
    }

    /**
     * Returns the reviews
     *
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Review> $reviews
     */
    public function getReviews()
    {
        return $this->reviews;
    }

    /**
     * Sets the reviews
     *
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\Review> $reviews
     * @return void
     */
    public function setReviews(\TYPO3\CMS\Extbase\Persistence\ObjectStorage $reviews)
    {
        $this->reviews = $reviews;
    }

    /**
     * Returns the availability
     *
     * @return int $availability
     */
    public function getAvailability()
    {
        return $this->availability;
    }

    /**
     * Sets the availability
     *
     * @param int $availability
     * @return void
     */
    public function setAvailability($availability)
    {
        $this->availability = $availability;
    }

    /**
     * Adds a RentalConditions
     *
     * @param \Jaapp\JaappRentals\Domain\Model\RentalConditions $rentalCondition
     * @return void
     */
    public function addRentalCondition(\Jaapp\JaappRentals\Domain\Model\RentalConditions $rentalCondition)
    {
        $this->rentalConditions->attach($rentalCondition);
    }

    /**
     * Removes a RentalConditions
     *
     * @param \Jaapp\JaappRentals\Domain\Model\RentalConditions $rentalConditionToRemove The RentalConditions to be removed
     * @return void
     */
    public function removeRentalCondition(\Jaapp\JaappRentals\Domain\Model\RentalConditions $rentalConditionToRemove)
    {
        $this->rentalConditions->detach($rentalConditionToRemove);
    }

    /**
     * Returns the rentalConditions
     *
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\RentalConditions> $rentalConditions
     */
    public function getRentalConditions()
    {
        return $this->rentalConditions;
    }

    /**
     * Sets the rentalConditions
     *
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\RentalConditions> $rentalConditions
     * @return void
     */
    public function setRentalConditions(\TYPO3\CMS\Extbase\Persistence\ObjectStorage $rentalConditions)
    {
        $this->rentalConditions = $rentalConditions;
    }

    /**
     * Returns the additionalRentalRules
     *
     * @return string $additionalRentalRules
     */
    public function getAdditionalRentalRules()
    {
        return $this->additionalRentalRules;
    }

    /**
     * Sets the additionalRentalRules
     *
     * @param string $additionalRentalRules
     * @return void
     */
    public function setAdditionalRentalRules(string $additionalRentalRules)
    {
        $this->additionalRentalRules = $additionalRentalRules;
    }

    /**
     * Returns the pricePerDay
     *
     * @return int pricePerDay
     */
    public function getPricePerDay()
    {
        return $this->pricePerDay;
    }

    /**
     * Sets the pricePerDay
     *
     * @param int $pricePerDay
     * @return void
     */
    public function setPricePerDay($pricePerDay)
    {
        $this->pricePerDay = $pricePerDay;
    }

    /**
     * Returns the instantBooking
     *
     * @return bool $instantBooking
     */
    public function getInstantBooking()
    {
        return $this->instantBooking;
    }

    /**
     * Sets the instantBooking
     *
     * @param bool $instantBooking
     * @return void
     */
    public function setInstantBooking(bool $instantBooking)
    {
        $this->instantBooking = $instantBooking;
    }

    /**
     * Returns the boolean state of instantBooking
     *
     * @return bool
     */
    public function isInstantBooking()
    {
        return $this->instantBooking;
    }

    /**
     * Returns the numberOfSeats
     *
     * @return int $numberOfSeats
     */
    public function getNumberOfSeats()
    {
        return $this->numberOfSeats;
    }

    /**
     * Sets the numberOfSeats
     *
     * @param int $numberOfSeats
     * @return void
     */
    public function setNumberOfSeats(int $numberOfSeats)
    {
        $this->numberOfSeats = $numberOfSeats;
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
    public function setMake(string $make)
    {
        $this->make = $make;
    }
}
