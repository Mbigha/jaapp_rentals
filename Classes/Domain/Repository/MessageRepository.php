<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Repository;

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
 * The repository for Messages
 */
class MessageRepository extends \TYPO3\CMS\Extbase\Persistence\Repository
{
    private $table = 'tx_jaapprentals_domain_model_message';

    /**
     * @param int $loggedInUserId
     */
    public function countUnreadMessages(int $loggedInUserId)
    {
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable($this->table);
        $rowCount = $connection->count(
        'uid', 
        $this->table, 
        [
        'reciever' => $loggedInUserId, 
        'unread' => 1
        ]
        );
        return $rowCount;
    }

    // Sets unread messages in a conversation as read.
    /**
     * @param int $conversationId
     */
    public function markUnreadMessagesAsRead(int $conversationId)
    {
        GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable($this->table)->update(
        $this->table, 
        ['unread' => 0], 
        [
        'conversation' => $conversationId, 
        'unread' => 1
        ]
        );
    }
}
