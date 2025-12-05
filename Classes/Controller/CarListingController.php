<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Controller;

use Jaapp\JaappRentals\Domain\Model\CarListing;
use Jaapp\JaappRentals\Domain\Repository\RentalConditionsRepository;
use Jaapp\JaappRentals\Domain\Repository\ReviewRepository;
use Jaapp\JaappRentals\Helpers\ConversationControllerHelper;
use Jaapp\JaappRentals\PageTitleProvider\ListingDetailViewProvider;
use Jaapp\JaappRentals\Domain\Model\ListingDemand;
use Jaapp\JaappRentals\Domain\Repository\VehicleColorRepository;
use Jaapp\JaappRentals\Helpers\CarListingControllerHelper;
use Jaapp\JaappRentals\Domain\Repository\VehicleMarkRepository;
use Jaapp\JaappRentals\Domain\Repository\VehicleModelRepository;
use Jaapp\JaappRentals\Domain\Repository\FeatureRepository;
use Jaapp\JaappRentals\Domain\Repository\NotAvailableDateRepository;
use Jaapp\JaappRentals\Domain\Repository\PickupDropOffLocationRepository;
use Jaapp\JaappRentals\Domain\Repository\VehicleTypeRepository;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Resource\ResourceFactory;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Property\PropertyMapper;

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
 * CarListingController
 */
class CarListingController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
{

    /**
     * carListingRepository
     *
     * @var \Jaapp\JaappRentals\Domain\Repository\CarListingRepository
     */
    protected $carListingRepository = null;

    /**
     * vehicleMakeRepository
     *
     * @var VehicleMarkRepository
     */
    protected $makeRepository = null;

    /**
     * featuresRepository
     *
     * @var FeatureRepository
     */
    protected $featuresRepository = null;

    /**
     * notAvailableDateRepository
     *
     * @var NotAvailableDateRepository
     */
    protected $notAvailableDateRepository = null;

    /**
     * pickupDropOffLocations
     *
     * @var PickupDropOffLocationRepository
     */
    protected $pickupDropOffLocationRepository = null;

    /**
     * @var CarListingControllerHelper
     */
    protected $carListingControllerHelper = null;

    /**
     * @var VehicleColorRepository
     */
    protected $vehicleColorRepository = null;
    protected $vehicleTypeRepository = null;
    protected $reviewRepository = null;
    protected $rentalConditionsRepository = null;
    protected $conversationControllerHelper = null;

    /**
     * @var PropertyMapper
     */
    protected $propertyMapper = null;

    /**
     * vehicleModelRepository
     *
     * @var VehicleMarkRepository
     */
    protected $modelRepository = null;
    protected $fuelTypes = null;
    protected $transmission = null;
    protected $maximumNuberOfAdditionalPickupDropoffDates = null;
    private $numberOfItemsPerPage = null;
    protected function getNumberOfItemsPerPage()
    {
        return (int) $this->settings['listingsPerPageDesktop'];
    }

    /**
     * @param VehicleMarkRepository $makeRepository
     * @param VehicleModelRepository $modelRepository
     * @param NotAvailableDateRepository $notAvailableDateRepository
     * @param FeatureRepository $featuresRepository
     * @param PickupDropOffLocationRepository $pickupDropOffLocationRepository
     * @param CarListingControllerHelper $carListingControllerHelper
     * @param PropertyMapper $propertyMapper
     * @param VehicleColorRepository $vehicleColorRepository
     * @param VehicleTypeRepository $vehicleTypeRepository
     * @param ReviewRepository $reviewRepository
     * @param RentalConditionsRepository $rentalConditionsRepository
     * @param ConversationControllerHelper $conversationControllerHelper
     */
    public function __construct(
    VehicleMarkRepository $makeRepository, 
    VehicleModelRepository $modelRepository, 
    NotAvailableDateRepository $notAvailableDateRepository, 
    FeatureRepository $featuresRepository, 
    PickupDropOffLocationRepository $pickupDropOffLocationRepository, 
    CarListingControllerHelper $carListingControllerHelper, 
    PropertyMapper $propertyMapper, 
    VehicleColorRepository $vehicleColorRepository, 
    VehicleTypeRepository $vehicleTypeRepository, 
    ReviewRepository $reviewRepository, 
    RentalConditionsRepository $rentalConditionsRepository, 
    ConversationControllerHelper $conversationControllerHelper
    )
    {
        $this->makeRepository = $makeRepository;
        $this->modelRepository = $modelRepository;
        $this->featuresRepository = $featuresRepository;
        $this->notAvailableDateRepository = $notAvailableDateRepository;
        $this->pickupDropOffLocationRepository = $pickupDropOffLocationRepository;
        $this->carListingControllerHelper = $carListingControllerHelper;
        $this->propertyMapper = $propertyMapper;
        $this->vehicleColorRepository = $vehicleColorRepository;
        $this->vehicleTypeRepository = $vehicleTypeRepository;
        $this->reviewRepository = $reviewRepository;
        $this->rentalConditionsRepository = $rentalConditionsRepository;
        $this->conversationControllerHelper = $conversationControllerHelper;
        $this->fuelTypes = [
        'Petrol' => 'Petrol', 
        'Gas' => 'Gas', 
        'Electric' => 'Electric'
        ];
        $this->transmission = [
        'Manual' => 'Manual', 
        'Automatic' => 'Automatic'
        ];
        $this->maximumNuberOfAdditionalPickupDropoffDates = 9;
    }

    /**
     * @param \Jaapp\JaappRentals\Domain\Repository\CarListingRepository $carListingRepository
     */
    public function injectCarListingRepository(\Jaapp\JaappRentals\Domain\Repository\CarListingRepository $carListingRepository)
    {
        $this->carListingRepository = $carListingRepository;
    }

    /**
     * action dashboard
     *
     * @return void
     */
    public function dashboardAction()
    {
        $loggedInUser = $GLOBALS['TSFE']->fe_user->user['uid'];
        $this->view->assign('vehicleListingCount', $this->carListingRepository->countByOwner($loggedInUser));
    }

    /**
     * action viewVehicleListing data
     *
     * @param CarListing $carListing
     * @param string $templateName
     * @TYPO3\CMS\Extbase\Annotation\IgnoreValidation("carListing")
     * @return void
     */
    public function viewVehicleListingDataAction(CarListing $carListing, string $templateName)
    {
        $this->view->assign('carListing', $carListing);
        $this->view->assign('templateName', $templateName);
        if ($templateName == 'ViewNotAvailableDatesAndLocation') {
            $this->view->assign('formatedNotAvailableDates', $this->getFormatedSavedNotAvailableDates($carListing, true));
        }
    }

    /**
     * action vehicleInfo
     *
     * @param CarListing $carListing
     * @TYPO3\CMS\Extbase\Annotation\IgnoreValidation("carListing")
     * @return void
     */
    public function vehicleInfoAction(CarListing $carListing)
    {
        $this->view->assign('carListing', $carListing);
        $this->view->assign('fuelTypes', $this->fuelTypes);
        $this->view->assign('transmission', $this->transmission);
        $this->view->assign('make', $this->makeRepository->findAll());
        $this->view->assign('models', $this->getVehicleMakeModels($carListing->getMake()));
        $this->view->assign('years', $this->generateYears());
    }

    /**
     * action featuresAndDescription
     *
     * @param CarListing $carListing
     * @TYPO3\CMS\Extbase\Annotation\IgnoreValidation("carListing")
     * @return void
     */
    public function featuresAndDescriptionAction(CarListing $carListing)
    {
        $this->view->assign('carListing', $carListing);
        $this->view->assign('features', $this->featuresRepository->findAll());
    }

    /**
     * action pictures
     *
     * @param CarListing $carListing
     * @TYPO3\CMS\Extbase\Annotation\IgnoreValidation("carListing")
     * @return void
     */
    public function picturesAction(CarListing $carListing)
    {
        $this->view->assign('carListing', $carListing);
        $this->view->assign('preloadedPictures', $this->getVehiclePictures($carListing));
    }

    /**
     * action notAvailableDatesAndLocation
     *
     * @param CarListing $carListing
     * @TYPO3\CMS\Extbase\Annotation\IgnoreValidation("carListing")
     * @return void
     */
    public function notAvailableDatesAndLocationAction(CarListing $carListing)
    {
        $this->view->assign('carListing', $carListing);
        $this->view->assign('notAvailableDates', $this->getSavedNotAvailableDatesAsString($carListing));
        $this->view->assign('formatedNotAvailableDates', $this->getFormatedSavedNotAvailableDates($carListing, true));
        $this->view->assign('locationsAndPrices', $carListing->getAdditionalPickupDropoffLocations());
    }

    /**
     * Get Models of a vehicle make
     *
     * @param string $vehicleMakeName
     */
    private function getVehicleMakeModels(string $vehicleMakeName)
    {
        $vehicleMake = $this->makeRepository->findOneByName($vehicleMakeName);
        return $vehicleMake->getModels();
    }
    private function generateYears()
    {
        $years = [];
        for ($i = date("Y"); $i > 1990; $i--) {
            $years[$i] = $i;
        }
        return $years;
    }

    /**
     * Get already saved NotAvailableDates for a vehicle listing as an array
     *
     * @param CarListing $carListing
     */
    private function getSavedNotAvailableDatesAsArray(CarListing $carListing)
    {
        $savedNotAvailableDates = [];
        foreach ($carListing->getNotAvailableDates() as $dateRecord) {
            array_push($savedNotAvailableDates, $dateRecord->getDate());
        }
        return $savedNotAvailableDates;
    }

    /**
     * Get already saved NotAvailableDates for a vehicle listing as a string
     *
     * @param CarListing $carListing
     */
    private function getSavedNotAvailableDatesAsString(CarListing $carListing)
    {
        $savedNotAvailableDates = '';
        foreach ($carListing->getNotAvailableDates() as $dateRecord) {
            $savedNotAvailableDates .= $dateRecord->getDate() . ',';
        }
        return trim($savedNotAvailableDates, ",");
    }

    /**
     * Get saved notAvailableDates as string each formated in the format eg 'Mon, 02 Jan 2020'
     *
     * @param CarListing $carListing
     * @param bool $returnArray
     */
    private function getFormatedSavedNotAvailableDates(CarListing $carListing, $returnArray = false)
    {
        if ($returnArray) {
            $savedFormatedNotAvailableDates = [];
            foreach ($carListing->getNotAvailableDates() as $dateRecord) {
                $date = \DateTime::createFromFormat('Y-m-d', $dateRecord->getDate());
                array_push($savedFormatedNotAvailableDates, $date->format('D. d M Y'));
            }
            $dates = $savedFormatedNotAvailableDates;
        } else {
            $savedFormatedNotAvailableDates = '';
            foreach ($carListing->getNotAvailableDates() as $dateRecord) {
                $date = \DateTime::createFromFormat('Y-m-d', $dateRecord->getDate());
                $savedFormatedNotAvailableDates .= $date->format('D. d M Y') . ', ';
            }
            $dates = trim($savedFormatedNotAvailableDates, ", ");
        }
        return $dates;
    }

    /**
     * @param CarListing $carListing
     */
    private function getVehiclePictures(CarListing $carListing)
    {
        $counter = 0;
        $picturePublicUrls = [];
        foreach ($carListing->getPictures() as $picture) {
            $picturePublicUrls[] = [
            'id' => $counter, 
            'src' => '/' . $picture->getOriginalResource()->getPublicUrl(), 
            'fileUid' => $picture->getOriginalResource()->getOriginalFile()->getUid(), 
            'deleted' => 0, 
            'fileReferenceUid' => $picture->getUid(), 
            'sortIndex' => $counter
            ];
            $counter++;
        }
        return json_encode($picturePublicUrls);
    }

    /**
     * Update Pictures for a Vehicle listing
     *
     * @param CarListing $carListing
     * @param array $uploadedImagesData
     */
    private function updatePictures(CarListing $carListing, array $uploadedImagesData)
    {
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable('sys_file_reference');
        $resourceFactory = GeneralUtility::makeInstance(\TYPO3\CMS\Core\Resource\ResourceFactory::class);
        $storage = $resourceFactory->getDefaultStorage();
        $preloadedImages = json_decode($this->request->getArgument('preloadedPictures'));
        $numberOfAlreadyUploadeImages = count($preloadedImages);
        $fileName = $resourceFactory->getFileObject($preloadedImages[0]->fileUid)->getName();
        $fileIdentifier = $resourceFactory->getFileObject($preloadedImages[0]->fileUid)->getIdentifier();
        $folderIdentifier = str_replace('/' . $fileName, '', $fileIdentifier);

        // Delete already uploaded images which has been deleted in the frontend
        foreach ($preloadedImages as $image) {
            if ($image->deleted == 1) {
                $file = $resourceFactory->getFileObject($image->fileUid);
                $file->getStorage()->deleteFile($file);
                $numberOfAlreadyUploadeImages--;
            } else {
                $connection->update(
                'sys_file_reference', 
                ['sorting_foreign' => (int) $image->sortIndex], 
                ['uid' => (int) $image->fileReferenceUid]
                );
            }
        }

        // Check if file uploaded
        if (!$uploadedImagesData["error"][0] == 4) {

            // Insert new pictures
            $counterForArrayIndex = 0;
            foreach ($uploadedImagesData['tmp_name'] as $temporaryLocation) {
                if ($numberOfAlreadyUploadeImages == 11) {
                    break;
                } else {
                    $fileObject = $storage->addFile(
                    $temporaryLocation, 
                    $storage->getFolder($folderIdentifier), 
                    $uploadedImagesData['name'][$counterForArrayIndex]
                    );
                    $connection->insert(
                    'sys_file_reference', 
                    [
                    'table_local' => 'sys_file', 
                    'uid_local' => (int) $fileObject->getUid(), 
                    'tablenames' => 'tx_jaapprentals_domain_model_carlisting', 
                    'uid_foreign' => (int) $carListing->getUid(), 
                    'fieldname' => 'pictures', 
                    'sorting_foreign' => (int) ($numberOfAlreadyUploadeImages + 1), 
                    'pid' => (int) $carListing->getPid()
                    ]
                    );
                    $numberOfAlreadyUploadeImages++;
                    $counterForArrayIndex++;
                }
            }
        }
    }

    /**
     * action searchForm
     *
     * @param ListingDemand $demand
     * @TYPO3\CMS\Extbase\Annotation\IgnoreValidation("demand")
     * @return void
     */
    public function searchFormAction(ListingDemand $demand = null)
    {
        $this->view->assign('demand', $demand);
    }

    /**
     * action searchResults
     *
     * @param ListingDemand $demand
     * @return void
     */
    public function searchResultsAction(ListingDemand $demand = null)
    {
        if ($demand == null) {
            $this->redirectToUri('/');
        }
        session_start();
        if ($demand->getLocation() && $demand->getPickupDate() && $demand->getReturnDate()) {
            $GLOBALS['TSFE']->fe_user->setKey("ses", "locationEmpty", false);
            $GLOBALS['TSFE']->fe_user->setKey("ses", "pickupDateEmpty", false);
            $GLOBALS['TSFE']->fe_user->setKey("ses", "returnDateEmpty", false);

            // Set demand pickup and dropoff data to the session
            $_SESSION['pickupDate'] = $demand->getPickupDate();
            $_SESSION['pickupTime'] = $demand->getPickupTime();
            $_SESSION['dropoffDate'] = $demand->getReturnDate();
            $_SESSION['dropoffTime'] = $demand->getDropoffTime();
            $results = $this->carListingRepository->getDemandedCarListings($demand, [], $this->getNumberOfItemsPerPage());
            $this->view->assign('listings', $results['listings']);
            $this->view->assign('count', $results['count']);
            $this->view->assign('itemsPerPage', $this->getNumberOfItemsPerPage());
            $this->view->assign('features', $this->featuresRepository->findAll());
            $this->view->assign('makes', $this->makeRepository->findAll());
            $this->view->assign('transmissions', $this->transmission);
            $this->view->assign('fuelTypes', $this->fuelTypes);
            $this->view->assign('vehicleTypes', $this->vehicleTypeRepository->findAll());
            $this->view->assign('colors', $this->vehicleColorRepository->findAll());
            $this->view->assign('demand', $demand);
            $this->setSessionData('counter', $results['count']);
        } else {
            $this->carListingControllerHelper->setDisplayOfSearchFormValidationErrors($demand);
            $this->redirectToURI("/");
        }
    }

    /**
     * action ajaxListingsSearchResult
     *
     * @param ListingDemand $demand
     * @return void
     */
    public function ajaxListingsSearchResultAction()
    {
        $demand = $this->carListingControllerHelper->buildDemandObject($this->request);
        if (!empty($_GET['features'])) {
            $features = array_map('intval', $_GET['features']);
        } else {
            $features = [];
        }
        if ($demand->getLocation() && $demand->getPickupDate() && $demand->getReturnDate()) {
            $results = $this->carListingRepository->getDemandedCarListings(
            $demand, 
            $features, 
            $this->getNumberOfItemsPerPage(), 
            $_GET
            );
            $this->view->assign('listings', $results['listings']);
            $this->view->assign('count', $results['count']);
            $this->view->assign('itemsPerPage', $this->getNumberOfItemsPerPage());
            $this->view->assign('demand', $demand);
        }
    }

    /**
     * action infiniteScrollItems
     *
     * @return void
     */
    public function infiniteScrollItemsAction()
    {
        $demand = $this->carListingControllerHelper->buildDemandObject($this->request);
        if ($_GET['features']) {
            $features = array_map('intval', $_GET['features']);
        } else {
            $features = [];
        }
        if ($demand->getLocation() && $demand->getPickupDate() && $demand->getReturnDate()) {
            $results = $this->carListingRepository->getDemandedCarListings(
            $demand, 
            $features, 
            $this->getNumberOfItemsPerPage(), 
            $_GET, 
            (int) $_POST['offset']
            );
            $this->view->assign('listings', $results['listings']);
            $this->view->assign('count', $results['count']);
            $this->view->assign('demand', $demand);
        }
    }

    /**
     * action checkListingAvailability
     *
     * @return void
     */
    public function checkListingAvailabilityAction()
    {
        session_start();
        $listingId = (int) $_POST['listingId'];
        $pickupDate = $_POST['pickupDate'];
        $dropoffDate = $_POST['dropoffDate'];
        $_SESSION['pickupDate'] = $pickupDate;
        $_SESSION['pickupTime'] = $_POST['pickupTime'];
        $_SESSION['dropoffDate'] = $dropoffDate;
        $_SESSION['dropoffTime'] = $_POST['dropoffTime'];
        $availability = $this->carListingRepository->checkListingAvailability($listingId, $pickupDate, $dropoffDate);
        $pickupDropoffDatesAndTime = [
        'pickupDate' => $_SESSION['pickupDate'], 
        'pickupTime' => $_SESSION['pickupTime'], 
        'dropoffDate' => $_SESSION['dropoffDate'], 
        'dropoffTime' => $_SESSION['dropoffTime']
        ];
        $numberOfDays = $this->carListingControllerHelper->getNumberOfDays($pickupDropoffDatesAndTime);
        $totalAmount = (int) $_POST['price'] * $numberOfDays;
        $result = json_encode(
        [
        'availability' => $availability, 
        'numberOfDays' => $numberOfDays, 
        'total' => $totalAmount
        ]
        );
        echo $result;
        exit;
    }

    /**
     * Sets a session data
     *
     * @param string $sessionKey
     * @param $sessionValue
     */
    private function setSessionData(string $sessionKey, $sessionValue)
    {
        $GLOBALS["TSFE"]->fe_user->setKey('ses', $sessionKey, $sessionValue);
        $GLOBALS['TSFE']->fe_user->storeSessionData();
    }

    /**
     * action show
     *
     * @param \Jaapp\JaappRentals\Domain\Model\CarListing $carListing
     * @return string|object|null|void
     */
    public function showAction(\Jaapp\JaappRentals\Domain\Model\CarListing $carListing = null)
    {
        if ($carListing == null) {
            $this->redirectToUri('/');
        }
        session_start();
        $titleProvider = GeneralUtility::makeInstance(ListingDetailViewProvider::class);
        $listingTitle = $carListing->getMake() . ' ' . $carListing->getModel() . ' ' . $carListing->getYear();
        $titleProvider->setTitle($listingTitle);
        $pickupDropoffDatesAndTime = [
        'pickupDate' => $_SESSION['pickupDate'] ?: date('m/d/Y', strtotime('+2 days')), 
        'pickupTime' => $_SESSION['pickupTime'] ?: '9:00', 
        'dropoffDate' => $_SESSION['dropoffDate'] ?: date('m/d/Y', strtotime('+4 days')), 
        'dropoffTime' => $_SESSION['dropoffTime'] ?: '9:00'
        ];
        $_SESSION['listingId'] = $carListing->getUid();
        $listingAvailability = $this->carListingRepository->checkListingAvailability(
        $carListing->getUid(), 
        $pickupDropoffDatesAndTime['pickupDate'], 
        $pickupDropoffDatesAndTime['dropoffDate']
        );
        $listingAvailability = $listingAvailability == 'available';
        $numberOfDays = $this->carListingControllerHelper->getNumberOfDays($pickupDropoffDatesAndTime);
        $price = $carListing->getPricePerDay();
        $this->view->assign('listing', $carListing);
        $this->view->assign(
        'conversationData', 
        $this->conversationControllerHelper->getConversationData($carListing)
        );
        $this->view->assign('listingAvailability', $listingAvailability);
        $this->view->assign('numberOfDays', $numberOfDays);
        $this->view->assign('totalAmount', $price * $numberOfDays);
        $this->view->assign('pickupDropoffDatesAndTime', $pickupDropoffDatesAndTime);
        $this->view->assign('totalReviews', $this->reviewRepository->getListingReviews($carListing, 0, true));
        $this->view->assign('averageRating', $this->reviewRepository->getReviewsAverageRating($carListing));
        $this->view->assign('totalHostReviews', $this->reviewRepository->getOwnerReviewsCount($carListing->getOwner()));
        $this->view->assign('rentalConditions', $this->rentalConditionsRepository->findAll());

        //Data for Load more reviews button
        $this->view->assign('itemsPerPage', $this->numberOfItemsPerPage);

        //        $this->view->assign('reviews', $this->reviewRepository->getListingReviews($carListing, 0, false, $this->getNumberOfItemsPerPage()));
        $this->view->assign('reviews', $this->reviewRepository->getListingReviews($carListing, 0, false));
    }

    /**
     * action list
     *
     * @return string|object|null|void
     */
    public function listAction()
    {
        $loggedInUser = $GLOBALS['TSFE']->fe_user->user['uid'];
        $this->view->assign('vehicleListingCount', $this->carListingRepository->countByOwner($loggedInUser));
        $carListings = $this->carListingRepository->findByOwner($loggedInUser);

        // Pagination
        $itemsPerPage = 6;
        $maximumLinks = 4;
        $currentPage = $this->request->hasArgument('currentPage') ? (int) $this->request->getArgument('currentPage') : 1;
        $paginator = new \TYPO3\CMS\Extbase\Pagination\QueryResultPaginator($carListings, $currentPage, $itemsPerPage);
        $pagination = new \GeorgRinger\NumberedPagination\NumberedPagination($paginator, $maximumLinks);
        $this->view->assign(
        'pagination', 
        [
        'paginator' => $paginator, 
        'pagination' => $pagination
        ]
        );
        $this->view->assign('listings', $carListings);
    }

    /**
     * action updateListingStatus
     *
     * @return string|object|null|void
     */
    public function ajaxUpdateListingStatusAction()
    {
        echo 'Hello there';
        die;
    }
}
