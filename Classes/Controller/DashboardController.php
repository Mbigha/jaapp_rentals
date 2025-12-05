<?php

namespace Jaapp\JaappRentals\Controller;

use Jaapp\JaappRentals\Domain\Model\CarListing;
use Jaapp\JaappRentals\Domain\Repository\CarListingRepository;
use Jaapp\JaappRentals\Domain\Repository\FeatureRepository;
use Jaapp\JaappRentals\Domain\Repository\RentalConditionsRepository;
use Jaapp\JaappRentals\Domain\Repository\ReviewRepository;
use Jaapp\JaappRentals\Domain\Repository\VehicleColorRepository;
use Jaapp\JaappRentals\Helpers\CarListingControllerHelper;
use Jaapp\JaappRentals\Helpers\DashboardControllerHelper;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

class DashboardController extends ActionController
{
    protected $carListingRepository = null;
    protected $persistenceManager = null;
    protected $carListingControllerHelper = null;
    protected $dashboardControllerHelper = null;
    protected $colorRepository = null;
    protected $featuresRepository = null;
    protected $rentalRulesRepository = null;
    protected $reviewRepository = null;
    protected $fuelTypes = null;
    protected $transmission = null;

    public function __construct(
        CarListingRepository $carListingRepository,
        PersistenceManager $persistenceManager,
        CarListingControllerHelper $carListingControllerHelper,
        VehicleColorRepository $colorRepository,
        FeatureRepository $featureRepository,
        DashboardControllerHelper $dashboardControllerHelper,
        RentalConditionsRepository $rentalConditionsRepository,
        ReviewRepository $reviewRepository
    )
    {
        $this->carListingRepository = $carListingRepository;
        $this->persistenceManager = $persistenceManager;
        $this->carListingControllerHelper = $carListingControllerHelper;
        $this->dashboardControllerHelper = $dashboardControllerHelper;
        $this->colorRepository = $colorRepository;
        $this->featuresRepository = $featureRepository;
        $this->rentalRulesRepository = $rentalConditionsRepository;
        $this->reviewRepository = $reviewRepository;

        $this->fuelTypes = explode(',', $this->settings['fuelTypes']);
        $this->transmission = [
            'Manual' => 'Manual',
            'Automatic' => 'Automatic'
        ];
    }

    protected function getNumberOfItemsPerPage()
    {
        return (int) $this->settings['listingsPerPageDesktop'];
    }

    public function ajaxUpdateListingStatusAction() {
        $listingId = (int) $_POST['listingId'];
        $action = $_POST['action'];
        $listing = $this->carListingRepository->findByUid($listingId);
        $listingFullName = $this->carListingControllerHelper->getListingFullName($listing);
        $pausedText = LocalizationUtility::translate('paused', 'JaappSitePackage');
        $unpausedText = LocalizationUtility::translate('unpaused', 'JaappSitePackage');
        $message = '';
        if ($action == 'pause') {
            $listing->setStatus(0);
            $message = LocalizationUtility::translate(
                'listingPauseStatus',
                'JaappSitePackage',
                [$listingFullName, $pausedText]
            );
        } else {
            $listing->setStatus(1);
            $message = LocalizationUtility::translate(
                'listingPauseStatus',
                'JaappSitePackage',
                [$listingFullName, $unpausedText]
            );
        }
        $this->carListingRepository->update($listing);
        $this->persistenceManager->persistAll();

        echo json_encode(['message' => $message]);
        die();
    }

    public function listingDetailAction(CarListing $listing) {
        $this->view->assign('listing', $listing);
        $this->view->assign('totalReviews', $this->reviewRepository->getListingReviews($listing, 0, true));
        $this->view->assign('averageRating', $this->reviewRepository->getReviewsAverageRating($listing));

        //Data for Load more reviews button
        $this->view->assign('itemsPerPage', $this->getNumberOfItemsPerPage());
        $this->view->assign('reviews', $this->reviewRepository->getListingReviews($listing, 0, false, $this->getNumberOfItemsPerPage()));
    }

    public function listingEditAction(CarListing $listing) {
        $this->view->assign('listing', $listing);
        $this->view->assign('fuelTypes', explode(',', $this->settings['fuelTypes']));
        $this->view->assignMultiple([
            'colors' => $this->colorRepository->findAll(),
            'features' => $this->featuresRepository->findAll(),
            'listingFeatureIds' => $this->getArrayOfIdsOfListingFeatures($listing),
            'rentalRules' => $this->rentalRulesRepository->findAll(),
            'listingRulesIds' => $this->getArrayOfIdsOfListingRentalRules($listing),
            'driverIncludedFeature' => $this->featuresRepository->findByUid(16),
            'preloadedPictures' => $this->dashboardControllerHelper->getVehiclePictures($listing)
        ]);
    }

    private function getArrayOfIdsOfListingFeatures(CarListing $listing) {
        $idArray = [];
        foreach ($listing->getFeatures() as $feature) {
            $idArray[] = $feature->getUid();
        }
        return $idArray;
    }

    private function getArrayOfIdsOfListingRentalRules(CarListing $listing) {
        $idArray = [];
        foreach ($listing->getRentalConditions() as $condition) {
            $idArray[] = $condition->getUid();
        }
        return $idArray;
    }

    public function deleteOrDeactivateAction(CarListing $listing) {
        $type = $_GET['type'];
        $message = '';
        $listingFullName = $this->carListingControllerHelper->getListingFullName($listing);
        if ($type == 'delete') {
            $this->carListingRepository->remove($listing);
            $message = LocalizationUtility::translate(
                'listingDeleteSuccessful',
                'JaappSitePackage',
                [$listingFullName]
            );
        } else {
            $listing->setStatus(0);
            $this->carListingRepository->update($listing);
            $message = LocalizationUtility::translate(
                'listingDeactivatedSuccessful',
                'JaappSitePackage',
                [$listingFullName]
            );
        }
        $this->addFlashMessage($message);
        $uri = $this->uriBuilder->setTargetPageUid($this->settings['dashboardHomePage'])->build();
        $this->redirectToUri($uri);
    }

    public function ajaxUpdateListingAction()
    {
        $listing = $this->carListingRepository->findByUid($_POST['listingId']);
        if ($_POST['tab'] == 'vehicleInfo') {
            if ($_POST['location'] != '') {
                $listing->setAddress($_POST['location']);
            }
            if ($_POST['longitude'] != '') {
                $listing->setLongitude($_POST['longitude']);
            }
            if ($_POST['latitude'] != '') {
                $listing->setLattitude($_POST['latitude']);
            }
            if ($_POST['pricePerDay'] != '') {
                $listing->setPricePerDay((int) str_replace(',', '', $_POST['pricePerDay']));
            }
            if ($_POST['fuelType'] != '') {
                $listing->setFuelType($_POST['fuelType']);
            }
            if ($_POST['transmission'] != '') {
                $listing->setTransmission($_POST['transmission']);
            }
            if ($_POST['numberOfSeats'] != '') {
                $listing->setNumberOfSeats((int) $_POST['numberOfSeats']);
            }
            if ($_POST['color'] != '') {
                $color = $this->colorRepository->findByUid($_POST['color']);
                $listing->setColor($color);
            }

            $listing->setCarDescription($_POST['textarea']);
            if (!empty($_POST['features'])) {
                $listing->setFeatures(new ObjectStorage());
                foreach ($_POST['features'] as $feature) {
                    $listing->addFeature($this->featuresRepository->findByUid($feature));
                }
            }
        }

        if ($_POST['tab'] == 'rules') {
            $listing->setInstantBooking($_POST['instantBook']);
            if (!empty($_POST['rentalConditions'])) {
                $listing->setRentalConditions(new ObjectStorage());
                foreach ($_POST['rentalConditions'] as $condition) {
                    $listing->addRentalCondition($this->rentalRulesRepository->findByUid($condition));
                }
            }
            $listing->setAdditionalRentalRules($_POST['textarea']);
        }

        if ($_POST['tab'] == 'images') {
            $uploadedImages = $_FILES['pictures'] ?? [];
            $this->dashboardControllerHelper->updatePictures(
                $listing, $uploadedImages, $_POST['preloadedPictures'], $_POST['newlyuploadedPicturesSortData']
            );
        }

        $this->carListingRepository->update($listing);
        $this->persistenceManager->persistAll();

        echo json_encode(['message' => 'Success']);
        die();
    }
}
