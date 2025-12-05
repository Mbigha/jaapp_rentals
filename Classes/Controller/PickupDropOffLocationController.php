<?php
declare(strict_types=1);

namespace Jaapp\JaappRentals\Controller;

use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;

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
 * PickupDropOffLocationController
 */
class PickupDropOffLocationController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
{

    /**
     * pickupDropOffLocationRepository
     * 
     * @var \Jaapp\JaappRentals\Domain\Repository\PickupDropOffLocationRepository
     */
    protected $pickupDropOffLocationRepository = null;

    /**
     * persitenceManager
     * 
     * @var PersistenceManager
     */
    protected $persistenceManager = null;

    /**
     * @param PersistenceManager $persistenceManager
     */
    public function injectPersistenceManager(PersistenceManager $persistenceManager)
    {
        $this->persistenceManager = $persistenceManager;
    }

    /**
     * @param \Jaapp\JaappRentals\Domain\Repository\PickupDropOffLocationRepository $pickupDropOffLocationRepository
     */
    public function injectPickupDropOffLocationRepository(\Jaapp\JaappRentals\Domain\Repository\PickupDropOffLocationRepository $pickupDropOffLocationRepository)
    {
        $this->pickupDropOffLocationRepository = $pickupDropOffLocationRepository;
    }

    /**
     * action delete
     * 
     * @param \Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation $pickupDropOffLocation
     * @return void
     */
    public function deleteAction(\Jaapp\JaappRentals\Domain\Model\PickupDropOffLocation $pickupDropOffLocation)
    {
        $this->pickupDropOffLocationRepository->remove($pickupDropOffLocation);
        $this->persistenceManager->persistAll();
        echo 1;
        exit;
    }

    /**
     * action list
     * 
     * @return void
     */
    public function listAction()
    {
        $pickupDropOffLocations = $this->pickupDropOffLocationRepository->findAll();
        $this->view->assign('pickupDropOffLocations', $pickupDropOffLocations);
    }
}
