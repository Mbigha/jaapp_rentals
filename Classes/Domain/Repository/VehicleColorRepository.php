<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Repository;

use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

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
 * The repository for VehicleColors
 */
class VehicleColorRepository extends \TYPO3\CMS\Extbase\Persistence\Repository
{

    /**
     * @param \stdClass $colorsData
     * @param $storagePageId
     */
    public function insertColors(\stdClass $colorsData, $storagePageId)
    {
        $insertData = [];
        foreach ($colorsData as $colorCode => $colorName) {
            $rowData = [
            (int) $storagePageId, 
            (string) $colorName, 
            (string) $colorCode
            ];
            $insertData[] = $rowData;
        }
        $table = 'tx_jaapprentals_domain_model_vehiclecolor';
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable($table);
        $connection->truncate($table);
        $connection->bulkInsert(
        $table, 
        $insertData, 
        [
        'pid', 
        'name', 
        'code'
        ], 
        [
        Connection::PARAM_INT, 
        Connection::PARAM_STR
        ]
        );
    }
}
