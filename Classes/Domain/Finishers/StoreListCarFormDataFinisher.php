<?php
namespace Jaapp\JaappRentals\Domain\Finishers;

use Jaapp\JaappRentals\Domain\Repository\CarListingRepository;
use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;
use TYPO3\CMS\Form\Domain\Finishers\AbstractFinisher;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Extbase\Domain\Repository\FrontendUserGroupRepository;
use Jaapp\JaappRentals\Domain\Model\CarListing;
use Jaapp\JaappRentals\Domain\Repository\FeatureRepository;
use Jaapp\JaappRentals\Domain\Repository\VehicleColorRepository;
use Jaapp\JaappRentals\Domain\Repository\VehicleTypeRepository;
use Jaapp\JaappRentals\Domain\Repository\VehicleMarkRepository;
use Jaapp\JaappRentals\Domain\Repository\RentalConditionsRepository;
use Jaapp\JaappRentals\Helpers\Utility;

class StoreListCarFormDataFinisher extends AbstractFinisher
{
    protected $persistenceManager;
    protected $carListingRepository;
    protected $featureRepository;
    protected $ownerRepository;
    protected $frontendUserGroupRepository;
    protected $vehicleColorRepository;
    protected $vehicleTypeRepository;
    protected $vehicleMarkRepository;
    protected $rentalConditionsRepository;
    protected $extTyposcriptSettings;

    public function __construct(
        string $finisherIdentifier = '',
        PersistenceManager $persistenceManager,
        CarListingRepository $carListingRepository,
        FeatureRepository $featureRepository,
        OwnerRepository $ownerRepository,
        FrontendUserGroupRepository $frontendUserGroupRepository,
        VehicleColorRepository $vehicleColorRepository,
        VehicleTypeRepository $vehicleTypeRepository,
        RentalConditionsRepository $rentalConditionsRepository,
        VehicleMarkRepository $vehicleMarkRepository
    )
    {
        $this->persistenceManager = $persistenceManager;
        $this->carListingRepository = $carListingRepository;
        $this->featureRepository = $featureRepository;
        $this->ownerRepository = $ownerRepository;
        $this->frontendUserGroupRepository = $frontendUserGroupRepository;
        $this->vehicleColorRepository = $vehicleColorRepository;
        $this->vehicleTypeRepository = $vehicleTypeRepository;
        $this->vehicleMarkRepository = $vehicleMarkRepository;
        $this->rentalConditionsRepository = $rentalConditionsRepository;

        $settings = GeneralUtility::makeInstance(Utility::class)->getTypoScriptSettings();
        $this->extTyposcriptSettings = $settings['plugin.']['tx_jaapprentals.'];
        parent::__construct($finisherIdentifier);
    }

    /**
     * Executes this finisher
     * @see AbstractFinisher::execute()
     */
    protected function executeInternal()
    {
        $formData = $this->finisherContext->getFormValues();
        $featureRepository = $this->featureRepository;
        $ownerRepository = $this->ownerRepository;
        $frontendUserGroupRepository = $this->frontendUserGroupRepository;

        $carListingObject = $this->carListingRepository->findByUid( $this->initiallyCreatedCarListRecord($formData) );
        $carListingObject = $this->addCarListingFeatures($formData['car-features'], $carListingObject, $featureRepository);
        $carListingObject = $this->addRentalConditions($formData['rental-conditions'], $carListingObject, $this->rentalConditionsRepository);
        $this->addCarListingPictures($formData, $carListingObject);
        $this->addCarListingColor($formData, $carListingObject);
        $carListingObject->setType($this->vehicleTypeRepository->findByUid( (int)$formData['vehicle-type'] ));

        $hostUserGroupId = $this->extTyposcriptSettings['settings.']['hostUsergroupId'];
        $carOwnerObject = $ownerRepository->findByUid($GLOBALS['TSFE']->fe_user->user['uid']);
        $carOwnerObject->addUsergroup( $frontendUserGroupRepository->findByUid($hostUserGroupId) );
        $carOwnerObject->addCarListing($carListingObject);

        $this->carListingRepository->update($carListingObject);
        $ownerRepository->update($carOwnerObject);
        $this->persistenceManager->persistAll();
    }

    protected function initiallyCreatedCarListRecord(array $formData) {
        $tableConnection = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable('tx_jaapprentals_domain_model_carlisting');

        $tableConnection->insert(
                'tx_jaapprentals_domain_model_carlisting',
                [
                    'address' => $formData['car-location'],
                    'longitude' => $formData['longitude'],
                    'lattitude' => $formData['latitude'],
                    'price_per_day' => (int) str_replace(',', '', $formData['price-per-day']),
                    'year' => $formData['vehicle-year'],
                    'make' => $formData['vehicle-mark'],
                    'model' => $formData['vehicle-model'],
                    'fuel_type' => $formData['fuel-type'],
                    'transmission' => $formData['transmission'],
                    'car_description' => $formData['car-description'],
                    'additional_rental_rules' => $formData['additional-rental-rules'],
                    'number_of_seats' => (int) $formData['number-of-seats'],
                    'instant_booking' => $formData['instant-booking'],
                    'status' => 1,
                    'pid' => $this->extTyposcriptSettings['persistence.']['storagePid'],
                ]
            );
        return (int)$tableConnection->lastInsertId('tx_jaapprentals_domain_model_carlisting');
    }

    protected function addCarListingFeatures(array $features, CarListing $carListing, FeatureRepository $featureRepository)
    {
        foreach ($features as $feature){
            $carListing->addFeature($featureRepository->findByUid( (int)$feature ));
        }
        return $carListing;
    }

    protected function addRentalConditions(array $items, CarListing $carListing, RentalConditionsRepository $rentalConditionRepository)
    {
        foreach ($items as $item){
            $carListing->addRentalCondition($rentalConditionRepository->findByUid( (int)$item ));
        }
        return $carListing;
    }

    private function addCarListingColor(array $formData, CarListing $carListing)
    {
        if ($formData['color'] == 'other') {
            $tableName = 'tx_jaapprentals_domain_model_vehiclecolor';
            $connection = GeneralUtility::makeInstance(ConnectionPool::class)
                ->getConnectionForTable($tableName);
            $connection->insert(
                $tableName,
                [
                    'name' => $formData['other-color'],
                    'pid' => (int)$carListing->getPid(),
                ]
            );
            $newColorUid = (int)$connection->lastInsertId($tableName);
            $carListing->setColor($this->vehicleColorRepository->findByUid($newColorUid));
        } else {
            $carListing->setColor($this->vehicleColorRepository->findByUid((int)$formData['color']));
        }
    }

    protected function addCarListingPictures(array $formData, CarListing $carListing)
    {
        $loggedInUserData = $GLOBALS['TSFE']->fe_user->user;
        $resourceFactory = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\TYPO3\CMS\Core\Resource\ResourceFactory::class);
        $storage = $resourceFactory->getDefaultStorage();

        $markName = $this->prepareString($formData['vehicle-mark']);
        $picturesSortData = json_decode($formData['pictures-sort-data']);
        $carListingFolderIdentifier = $formData['vehicle-year'].'-' . $markName . '-'.$this->prepareString($formData['vehicle-model']);
        $carListingFolderIdentifier = strtolower($carListingFolderIdentifier);
        $userFolderIdentifier = strtolower($loggedInUserData['verified_first_name'] . '-' . $loggedInUserData['verified_last_name']);
        $fullFolderIdentifier = 'user_upload' . '/' . $userFolderIdentifier . '/' . $carListingFolderIdentifier;
        $fullFolderIdentifier = str_replace(' ', '-', $fullFolderIdentifier);
        if (!$storage->hasFolder($fullFolderIdentifier)){
            $storage->createFolder($fullFolderIdentifier);
        }


        $connection = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable('sys_file_reference');
        $count = 0;
        foreach ($formData['vehicle-pictures'] as $picture){
            if ($count <= 9) {
                $fileObject = $storage->addFile(
                    $picture['tmp_name'],
                    $storage->getFolder($fullFolderIdentifier),
                    $picture['name']
                );
                $connection->insert(
                    'sys_file_reference',
                    [
                        'table_local' => 'sys_file',
                        'uid_local' => (int)$fileObject->getUid(),
                        'tablenames' => 'tx_jaapprentals_domain_model_carlisting',
                        'uid_foreign' => (int)$carListing->getUid(),
                        'sorting_foreign' => $this->getImageSortIndex($picture['name'], $picturesSortData),
                        'fieldname' => 'pictures',
                        'pid' => (int)$carListing->getPid(),
                    ]
                );
                $count++;
            }
        }
    }

    private function getImageSortIndex(string $name, $uploadedImagesSortData) {
        foreach ($uploadedImagesSortData as $data) {
            if ($data->name == $name) {
                return $data->sortIndex;
            }
        }
    }

    // Replaces spaces in string with '-' and make string lowercase
    private function prepareString(string $string) {
        return strtolower(str_replace(' ', '-', $string));
    }
}
