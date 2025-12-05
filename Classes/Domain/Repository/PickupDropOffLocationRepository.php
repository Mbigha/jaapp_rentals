<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Repository;

use Jaapp\JaappRentals\Domain\Model\CarListing;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\Connection;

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
 * The repository for PickupDropOffLocations
 */
class PickupDropOffLocationRepository extends \TYPO3\CMS\Extbase\Persistence\Repository
{

    /**
     * @param CarListing $carListing
     * @param array $locationAndPrice
     */
    public function createCarListingPickupDropOffLocation(CarListing $carListing, array $locationAndPrice)
    {
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable('tx_jaapprentals_domain_model_pickupdropofflocation')->insert(
        'tx_jaapprentals_domain_model_pickupdropofflocation', 
        [
        'pid' => (int) 12, 
        'address' => (string) $locationAndPrice['location'], 
        'price' => (string) $locationAndPrice['price'], 
        'carlisting' => (int) $carListing->getUid()
        ], 
        [
        Connection::PARAM_INT, 
        Connection::PARAM_STR, 
        Connection::PARAM_STR, 
        Connection::PARAM_INT
        ]
        );
    }
}
