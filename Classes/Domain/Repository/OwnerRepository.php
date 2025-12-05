<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Repository;

use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Generic\Typo3QuerySettings;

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
 * The repository for Owners
 */
class OwnerRepository extends \TYPO3\CMS\Extbase\Persistence\Repository
{
    private $table = 'fe_users';

    /**
     * @var Typo3QuerySettings
     */
    protected $querySettings = null;

    /**
     * @param Typo3QuerySettings $typo3QuerySettings
     */
    public function injectTypo3QuerySettings(Typo3QuerySettings $typo3QuerySettings)
    {
        $this->querySettings = $typo3QuerySettings;
    }

    /**
     * Disable respecting of a storage pid within queries globally.
     */
    public function initializeObject()
    {
        $this->querySettings->setRespectStoragePage(false);
        $this->setDefaultQuerySettings($this->querySettings);
    }

    /**
     * @param int $userId
     */
    public function userIsVerified(int $userId)
    {
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable($this->table);
        $rowCount = $connection->count(
        'uid',
        $this->table,
        [
        'account_verification_status' => 'verified',
        'uid' => $userId
        ]
        );
        return $rowCount;
    }

    /**
     * @param $uidLocal
     * @param $uidForeign
     * @param $fieldName
     * @param $tableName
     * @param $pId
     */
    public function insertFileReference($uidLocal, $uidForeign, $fieldName, $tableName, $pId)
    {
        $table = 'sys_file_reference';
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable($table);
        $connection->insert(
        $table,
        [
        'table_local' => 'sys_file',
        'uid_local' => (int) $uidLocal,
        'tablenames' => $tableName,
        'uid_foreign' => (int) $uidForeign,
        'fieldname' => $fieldName,
        'pid' => (int) $pId
        ]
        );
    }
    public function findByAdminCreatedUsers()
    {
        $query = $this->createQuery();
        $query->matching($query->equals('adminCreatedUser', 1));
        return $query->execute();
    }

    /**
     * @param int $userId
     */
    public function addUserImage(int $userId)
    {
        $resourceFactory = GeneralUtility::makeInstance(\TYPO3\CMS\Core\Resource\ResourceFactory::class);
        $placeholderProfilePic = $resourceFactory->getFileObjectFromCombinedIdentifier('/typo3conf/ext/jaapp_rentals/Resources/Public/Icons/Web/user-profile-com.svg');
        GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable('sys_file_reference')->insert(
        'sys_file_reference',
        [
        'tablenames' => 'fe_users',
        'uid_foreign' => $userId,
        'uid_local' => $placeholderProfilePic->getUid(),
        'fieldname' => 'image',
        'pid' => 14,
        'table_local' => 'sys_file'
        ]
        );
    }
}
