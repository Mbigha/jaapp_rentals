<?php
namespace Jaapp\JaappRentals\Helpers;

use Jaapp\JaappRentals\Domain\Model\CarListing;
use Jaapp\JaappRentals\Domain\Model\ListingDemand;
use Jaapp\JaappRentals\Domain\Repository\CarListingRepository;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3\CMS\Extbase\Property\PropertyMapper;

class CarListingControllerHelper
{

    protected $propertyMapper = null;

    public function injectPropertyMapper(PropertyMapper $propertyMapper)
    {
        $this->propertyMapper = $propertyMapper;
    }

    /**
     * Sets if Validation errors for the Carlisting search form should be displayed
     *
     * @param ListingDemand $demand
     * @return void
     */
    public function setDisplayOfSearchFormValidationErrors(ListingDemand $demand)
    {
        if (! $demand->getLocation()) {
            $GLOBALS['TSFE']->fe_user->setKey("ses", "locationEmpty", true);
        }
        if ($demand->getLocation()) {
            $GLOBALS['TSFE']->fe_user->setKey("ses", "locationEmpty", false);
        }
        if ($demand->getLocation()) {
            $GLOBALS['TSFE']->fe_user->setKey("ses", "locationEmpty", false);
        }

        if (! $demand->getPickupDate()) {
            $GLOBALS['TSFE']->fe_user->setKey("ses", "pickupDateEmpty", true);
        }
        if ($demand->getPickupDate()) {
            $GLOBALS['TSFE']->fe_user->setKey("ses", "pickupDateEmpty", false);
        }

        if (! $demand->getReturnDate()) {
            $GLOBALS['TSFE']->fe_user->setKey("ses", "returnDateEmpty", true);
        }
        if ($demand->getReturnDate()) {
            $GLOBALS['TSFE']->fe_user->setKey("ses", "returnDateEmpty", false);
        }
    }

    /**
     * Build Demand object
     *
     * @param Request $request
     * @return ListingDemand
     */
    public function buildDemandObject(Request $request)
    {
        session_start();
        $objectData = [
            'latitude' => $request->getArgument('latitude'),
            'longitude' => $request->getArgument('longitude'),
            'pickupDate' => $request->getArgument('pickupDate'),
            'returnDate' => $request->getArgument('returnDate'),
            'location' => $request->getArgument('location'),
            'make' => $_GET['make'],
            'model' => $_GET['model'],
            'year' => $_GET['year'],
            'transmission' => $_GET['transmission'],
            'fuelType' => $_GET['fuelType'],
            'color' => (int) $_GET['color'],
            'pickupTime' => $request->getArgument('pickupTime'),
            'dropoffTime' => $request->getArgument('dropoffTime')
        ];
        $demand = $this->propertyMapper->convert(
            $objectData,
            'Jaapp\\JaappRentals\\Domain\\Model\\ListingDemand'
        );

        // Update pickup/retun date and times in the Session
        $_SESSION['pickupDate'] = $request->getArgument('pickupDate');
        $_SESSION['pickupTime'] = $request->getArgument('pickupTime');
        $_SESSION['dropoffDate'] = $request->getArgument('returnDate');
        $_SESSION['dropoffTime'] = $request->getArgument('dropoffTime');

        return $demand;
    }

    public function getNumberOfDays(array $datesAndTime) {
        $format = 'm/d/Y H:i';

        $pickupDateAndTimeString = $datesAndTime['pickupDate'] . ' ' . $datesAndTime['pickupTime'];
        $pickupDateTime = \DateTime::createFromFormat($format, $pickupDateAndTimeString);

        $returnDateAndTimeString = $datesAndTime['dropoffDate'] . ' ' . $datesAndTime['dropoffTime'];
        $returnDateTime = \DateTime::createFromFormat($format, $returnDateAndTimeString);
        $dateIntervalObject = $returnDateTime->diff($pickupDateTime);
        $days = (int)$dateIntervalObject->days;
        $hours = (int)$dateIntervalObject->h;
        if ($days == 0) {
            return 1;
        } else {
            if ($hours > 0) {
                $days++;
            }
            return $days;
        }
    }

    /**
     * Sets a session data
     *
     */
    public function setSessionData(string $sessionKey, $sessionValue){
        $GLOBALS["TSFE"]->fe_user->setKey('ses', $sessionKey, $sessionValue);
        $GLOBALS['TSFE']->fe_user->storeSessionData();
    }

    public function getListingFullName(CarListing $listing)
    {
        return $listing->getMake() . ' ' . $listing->getModel() . ' ' . $listing->getYear();
    }
}
