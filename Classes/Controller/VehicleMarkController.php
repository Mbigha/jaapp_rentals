<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Controller;

use TYPO3\CMS\Core\Utility\GeneralUtility;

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
 * VehicleMarkController
 */
class VehicleMarkController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
{

    /**
     * vehicleMarkRepository
     *
     * @var \Jaapp\JaappRentals\Domain\Repository\VehicleMarkRepository
     */
    protected $vehicleMarkRepository = null;

    /**
     * @param \Jaapp\JaappRentals\Domain\Repository\VehicleMarkRepository $vehicleMarkRepository
     */
    public function injectVehicleMarkRepository(\Jaapp\JaappRentals\Domain\Repository\VehicleMarkRepository $vehicleMarkRepository)
    {
        $this->vehicleMarkRepository = $vehicleMarkRepository;
    }

    /**
     * action ajaxVehicleMakeModels
     *
     * @return void
     */
    public function ajaxVehicleMakeModelsAction()
    {
        $markId = (int) GeneralUtility::_GP('markId');
        $vehicleMark = $this->vehicleMarkRepository->findByUid($markId);
        $this->view->assign('models', $vehicleMark->getModels());
    }
}
