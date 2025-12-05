<?php
namespace Jaapp\JaappRentals\Helpers;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class LoginControllerHelper
{
    private $table = 'pages';

    public function getPageIdFromSlug(string $returnUrl) {
        $resultRow = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($this->table)
            ->select(
                ['uid'],
                $this->table,
                ['slug' => $returnUrl]
            )
            ->fetch();

        return $resultRow['uid'];
    }

    // Get specific page information from the page id
    public function getPageInfoFromId(int $pageId, string $field)
    {
        $resultRow = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($this->table)
            ->select(
                [$field],
                $this->table,
                ['uid' => $pageId]
            )
            ->fetch();

        return $resultRow[$field];
    }
}
